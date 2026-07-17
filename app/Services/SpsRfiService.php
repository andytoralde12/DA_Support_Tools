<?php

namespace App\Services;

use App\Models\SpsRfiChange;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SpsRfiService
{
    public function search(string $spsNo, ?string $actionType): array
    {
        $query = SpsRfiChange::select(
            'tblIPApl_Master.IPNo',
            'tblIPApl_Master.Status',
            'tblIPApl_Master.CSW',
            'tblIPApl_Master.Tport',
            'tblIPApl_Master.FDest',
            'tblIPApl_Master.MDec',
            'tblImporters.CompanyName',
            'tblIPApl_Master.CPCOTaggedBy',
            'tblIPApl_Master.CPCOTaggedDate',
            'tblcontRFI.PRStat AS RFIStatus',
            'tblcontRFI.ICNum'
        )
            ->leftJoin('tblImporters', 'tblIPApl_Master.ImpCode', '=', 'tblImporters.ImpCode')
            ->leftJoin('tblcontRFI', 'tblIPApl_Master.IPNo', '=', 'tblcontRFI.IPNo');

        match ($actionType) {
            'rfi'       => $query->where('tblcontRFI.ICNum', $spsNo),
            'view_logs' => $query->where(fn ($q) => $q->where('tblIPApl_Master.IPNo', $spsNo)
                                                       ->orWhere('tblcontRFI.ICNum', $spsNo)),
            default     => $query->where('tblIPApl_Master.IPNo', $spsNo)
                                 ->whereIn('tblIPApl_Master.Status', ['A', 'U']),
        };

        $data = $query->first();

        if (! $data) {
            return [];
        }

        $spsNoResolved = (string) $data->IPNo;
        $icNum         = (string) ($data->ICNum ?? $spsNoResolved);

        return [
            'data'          => $data->toArray(),
            'csws'          => $this->getCsws((string) $data->MDec),
            'NewPort'       => $this->getPorts(),
            'cswLogs'       => $this->getCswLogs($spsNoResolved),
            'portLogs'      => $this->getPortLogs($spsNoResolved),
            'reopeningLogs' => $this->getReopeningLogs($spsNoResolved),
            'rfiLogs'       => $this->getRfiLogs($icNum),
        ];
    }

    public function getRecentLogs(): array
    {
        return [
            'recentCswLogs'       => $this->getCswLogs(null, 10),
            'recentPortLogs'      => $this->getPortLogs(null, 10),
            'recentReopeningLogs' => $this->getReopeningLogs(null, 10),
            'recentRfiLogs'       => $this->getRfiLogs(null, 10),
        ];
    }

    public function updateDestination(SpsRfiChange $record, array $data): void
    {
        $oldCsw  = (string) $record->CSW;
        $spsNo   = (string) $data['SPSNo'];
        $newCsw  = (string) $data['new_csw'];
        $editor  = (string) ($data['editor'] ?? Auth::user()->name);

        if ($oldCsw === $newCsw) {
            throw new \InvalidArgumentException('The New CSW cannot be the same as the Current CSW.');
        }

        DB::transaction(function () use ($record, $spsNo, $newCsw, $oldCsw, $editor, $data) {
            $record->update(['CSW' => $newCsw]);

            DB::connection('sqlsrv_insipda')
                ->table('tblIPApl_Master')
                ->where('IPNo', $spsNo)
                ->update(['CSW' => $newCsw]);

            DB::connection('sqlsrv_da')
                ->table('tblCSWLogs')
                ->insert([
                    'SPSNo'       => $spsNo,
                    'Requestor'   => (string) $data['requestor'],
                    'RequestDate' => (string) $data['requested_date'],
                    'EditBy'      => $editor,
                    'EditDate'    => now(),
                    'OldCSW'      => $oldCsw,
                    'NewCSW'      => $newCsw,
                ]);

            log_audit('Update Final Destination', 'tblIPApl_Master', $spsNo, $spsNo,
                ['CSW' => $oldCsw], ['CSW' => $newCsw]);
        });
    }

    public function updatePort(SpsRfiChange $record, array $data): void
    {
        $oldPort = (string) $record->Tport;
        $spsNo   = (string) $data['SPSNo'];
        $newPort = (string) $data['new_port'];
        $editor  = (string) ($data['editor'] ?? Auth::user()->name);

        DB::transaction(function () use ($record, $spsNo, $newPort, $oldPort, $editor, $data) {
            $record->update(['Tport' => $newPort]);

            DB::connection('sqlsrv_insipda')
                ->table('tblIPApl_Master')
                ->where('IPNo', $spsNo)
                ->update(['Tport' => $newPort]);

            DB::connection('sqlsrv_da')
                ->table('tblPortEntryLogs')
                ->insert([
                    'SPSNo'       => $spsNo,
                    'Requestor'   => (string) $data['requestor'],
                    'RequestDate' => (string) $data['requested_date'],
                    'EditBy'      => $editor,
                    'EditDate'    => now(),
                    'FromPort'    => $oldPort,
                    'ToPort'      => $newPort,
                ]);

            log_audit('Update Port', 'tblIPApl_Master', $spsNo, $spsNo,
                ['Tport' => $oldPort], ['Tport' => $newPort]);
        });
    }

    public function updateReopening(SpsRfiChange $record, array $data): void
    {
        $oldStatus   = (string) $record->Status;
        $oldCPCOBy   = $record->CPCOTaggedBy;
        $oldCPCODate = $record->CPCOTaggedDate;
        $spsNo       = (string) $data['SPSNo'];
        $newStatus   = (string) $data['new_status'];
        $editor      = (string) ($data['editor'] ?? Auth::user()->name);

        DB::transaction(function () use ($record, $spsNo, $newStatus, $oldStatus, $oldCPCOBy, $oldCPCODate, $editor, $data) {
            $record->update([
                'Status'         => $newStatus,
                'CPCOTaggedBy'   => null,
                'CPCOTaggedDate' => null,
            ]);

            DB::connection('sqlsrv_insipda')
                ->table('tblIPApl_Master')
                ->where('IPNo', $spsNo)
                ->update(['Status' => $newStatus]);

            DB::connection('sqlsrv_da')
                ->table('tblSpsReopeningLogs')
                ->insert([
                    'Ipno'        => $spsNo,
                    'Requestor'   => (string) $data['requestor'],
                    'RequestDate' => (string) $data['requested_date'],
                    'EditBy'      => $editor,
                    'EditDate'    => now(),
                    'FromStatus'  => $oldStatus,
                    'ToStatus'    => $newStatus,
                ]);

            log_audit('SPS Reopening', 'tblIPApl_Master', $spsNo, $spsNo,
                ['Status' => $oldStatus, 'CPCOTaggedBy' => $oldCPCOBy, 'CPCOTaggedDate' => $oldCPCODate],
                ['Status' => $newStatus, 'CPCOTaggedBy' => null, 'CPCOTaggedDate' => null]);
        });
    }

    public function updateRfi(SpsRfiChange $record, array $data): void
    {
        $spsNo  = (string) $data['SPSNo'];
        $icNum  = (string) ($data['ICNum'] ?? $spsNo);
        $editor = (string) ($data['editor'] ?? Auth::user()->name);

        $rfiRecords   = DB::connection('sqlsrv_da')->table('tblcontRFI')->where('ICNum', $icNum)->get();
        $oldRfiStatus = $rfiRecords->first()?->Status ?? null;
        $firstRfi     = $rfiRecords->first();

        DB::transaction(function () use ($spsNo, $icNum, $editor, $data, $firstRfi, $oldRfiStatus) {
            if ($firstRfi) {
                DB::connection('sqlsrv_da')
                    ->table('tblcontRFILogs')
                    ->insert([
                        'ICNum'       => (string) $firstRfi->ICNum,
                        'Requestor'   => (string) $data['requestor'],
                        'RequestDate' => (string) $data['requested_date'],
                        'EditBy'      => $editor,
                        'EditDate'    => now(),
                        'OldStat'     => $firstRfi->Status,
                        'OldPrdate'   => $firstRfi->PRDate,
                        'OldPrstat'   => $firstRfi->PRStat,
                    ]);
            }

            DB::connection('sqlsrv_da')
                ->table('tblIPApl_Master')
                ->where('IPNo', $spsNo)
                ->update(['Status' => 'RF', 'CPCOTagged' => null, 'CPCOTaggedBy' => null, 'CPCOTaggedDate' => null]);

            DB::connection('sqlsrv_da')
                ->table('tblIPAPL_detail_inspector')
                ->where('ICNum', $icNum)
                ->update(['Status' => 'A']);

            DB::connection('sqlsrv_insipda')
                ->table('tblIPApl_Master')
                ->where('IPNo', $spsNo)
                ->update(['Status' => 'FI', 'CPCOTagged' => null, 'CPCOTaggedBy' => null, 'CPCOTaggedDate' => null]);

            DB::connection('sqlsrv_da')
                ->table('tblcontRFI')
                ->where('ICNum', $icNum)
                ->update(['Status' => null, 'PRDate' => null, 'PRStat' => 'FI', 'InspectedBy' => null]);

            log_audit('RFI Untagging', 'tblcontRFI', $spsNo, $spsNo,
                ['Status' => $oldRfiStatus], ['Status' => null]);
        });
    }

    private function getCswLogs(?string $spsNo, int $limit = 0)
    {
        $query = DB::connection('sqlsrv_da')->table('tblCSWLogs')->orderBy('EditDate', 'desc');
        if ($spsNo) $query->where('SPSNo', $spsNo);
        if ($limit) $query->limit($limit);
        return $query->get();
    }

    private function getPortLogs(?string $spsNo, int $limit = 0)
    {
        $query = DB::connection('sqlsrv_da')->table('tblPortEntryLogs')->orderBy('EditDate', 'desc');
        if ($spsNo) $query->where('SPSNo', $spsNo);
        if ($limit) $query->limit($limit);
        return $query->get();
    }

    private function getReopeningLogs(?string $spsNo, int $limit = 0)
    {
        $query = DB::connection('sqlsrv_da')->table('tblSpsReopeningLogs')->orderBy('EditDate', 'desc');
        if ($spsNo) $query->where('Ipno', $spsNo);
        if ($limit) $query->limit($limit);
        return $query->get();
    }

    private function getRfiLogs(?string $icNum, int $limit = 0)
    {
        $query = DB::connection('sqlsrv_da')->table('tblcontRFILogs')->orderBy('EditDate', 'desc');
        if ($icNum) $query->where('ICNum', $icNum);
        if ($limit) $query->limit($limit);
        return $query->get();
    }

    private function getCsws(string $agency)
    {
        return DB::connection('sqlsrv_da')
            ->table('tblCSW')
            ->select('AccrdNo')
            ->where('agency', $agency)
            ->whereYear('validity', now()->year)
            ->distinct()
            ->orderBy('AccrdNo')
            ->get();
    }

    private function getPorts()
    {
        return DB::connection('sqlsrv_da')
            ->table('GBCUOTAB')
            ->select('cuo_cod')
            ->distinct()
            ->orderBy('cuo_cod')
            ->get();
    }
}
