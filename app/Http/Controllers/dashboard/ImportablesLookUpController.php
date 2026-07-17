<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ImportablesLookUpController extends Controller
{
    public function index(Request $request)
    {
        $hasSearch = $request->filled('item_code') || $request->filled('commodity_code');

        if ($hasSearch) {

            $query = DB::connection('sqlsrv_da')
                ->table('tblLI_Item as i')
                ->leftJoin('tblIndentors as ind', 'ind.TIN', '=', 'i.ImporterTIN')
                ->select('i.*', 'ind.IndCode as hasIndentor');

            $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where('agency1', 'BAI')
                        ->where('division', 'AFSD')
                        ->whereIn('Status', ['A', 'E']);
                })
                ->orWhere(function ($sub) {
                    $sub->where('agency1', 'BAI')
                        ->where('division', 'NVQS')
                        ->whereIn('Status', ['A', 'E', 'N']);
                })
                ->orWhere(function ($sub) {
                    $sub->where('agency1', 'BPI')
                        ->whereIn('Status', ['A', 'E', 'N']);
                })
                ->orWhere(function ($sub) {
                    $sub->where('agency1', 'BFAR')
                        ->whereIn('Status', ['A', 'E', 'N']);
                });
            });

            if ($request->filled('item_code')) {
                $query->where('ItemCode', 'LIKE', '%' . $request->item_code . '%');
            }

            if ($request->filled('commodity_code')) {
                $query->where('commodityCode', 'LIKE', '%' . $request->commodity_code . '%');
            }

            $data = $query->paginate(15)->appends(request()->query());

        } else {
            $data = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
        }

        $logs = ActivityLog::where('table_name', 'tblLI_Item')
        ->when($request->filled('log_field') && $request->filled('log_keyword'), function ($q) use ($request) {
            if ($request->log_field === 'record_id') {
                // search both record_id and original_record_id together
                $q->where(function ($sub) use ($request) {
                    $sub->where('record_id', 'like', '%' . $request->log_keyword . '%')
                        ->orWhere('original_record_id', 'like', '%' . $request->log_keyword . '%');
                });
            } else {
                $q->where($request->log_field, 'like', '%' . $request->log_keyword . '%');
            }
        })
        ->latest()
        ->paginate(10, ['*'], 'logs_page')
        ->appends([
            'tab'         => 'logs',
            'log_field'   => $request->log_field,
            'log_keyword' => $request->log_keyword,
        ]);

        return view('dashboard.importablesLookUp', compact('data', 'logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commodityDesc'          => 'required|string',
            'HSCode'                 => 'required|string|max:8',
        ], [
            'commodityDesc.required' => 'Commodity Description is required.',
            'HSCode.required'        => 'HS Code is required.',
            'HSCode.max'             => 'HSCode must not exceed 8 characters.',
        ]);

        try {

            return DB::connection('sqlsrv_da')->transaction(function () use ($request) {

                $validity   = $request->validity   ? Carbon::parse($request->validity)->format('Y-m-d H:i:s')   : null;
                $validity2  = $request->validity2  ? Carbon::parse($request->validity2)->format('Y-m-d H:i:s')  : null;
                $submitted  = $request->Submitted  ? Carbon::parse($request->Submitted)->format('Y-m-d H:i:s')  : null;
                $approved   = $request->Approved   ? Carbon::parse($request->Approved)->format('Y-m-d H:i:s')   : null;
                $rejected   = $request->Rejected   ? Carbon::parse($request->Rejected)->format('Y-m-d H:i:s')   : null;
                $dumy       = $request->dumy && $request->dumy !== '' ? $request->dumy : null;

                $oldrecord = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ItemCode', $request->originalItemCode)
                    ->first();

                // To replace the \u{00A0} fetched from MSSQL during logging of activity 
                if ($oldrecord) {
                    foreach ((array) $oldrecord as $key => $value) {
                        if (is_string($value)) {
                            $oldrecord->$key = str_replace("\u{00A0}", ' ', trim($value));
                        }
                    }
                }

                DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->insert([
                        'ImpCode'               => $request->ImpCode,
                        'SupCode'               => $request->SupCode,
                        'ItemCode'              => $request->ItemCode,
                        'GoodDesc1'             => $request->GoodDesc1,
                        'HSCode'                => $request->HSCode,
                        'HSCode_Tar'            => $request->HSCode_Tar,
                        'GTIN'                  => $request->GTIN,
                        'ImporterTIN'           => $request->ImporterTIN,
                        'Status'                => $request->Status,
                        'commodityCode'         => $request->commodityCode,
                        'commodityDesc'         => $request->commodityDesc,
                        'ScientificName'        => $request->ScientificName,
                        'Tolerance'             => $request->Tolerance,
                        'preAlertDesc'          => $request->preAlertDesc,
                        'LookUpCode'            => $request->LookUpCode,
                        'dumy'                  => $dumy,
                        'AdditionalDesc'        => $request->AdditionalDesc,
                        'agency1'               => $request->agency1,
                        'division'              => $request->division,
                        'agency3'               => $request->agency3,
                        'validity'              => $validity,  
                        'Indcode'               => $request->Indcode,
                        'Exporter'              => $request->Exporter,
                        'CO'                    => $request->CO,
                        'PSource'               => $request->PSource,
                        'Manufacturer'          => $request->Manufacturer,
                        'LTORegNo'              => $request->LTORegNo,
                        'validity2'             => $validity2, 
                        'BpiClassification_Id'  => $request->BpiClassification_Id,
                        'tblImporters_GuidComb' => $request->tblImporters_GuidComb,
                        'isUpdate'              => $request->isUpdate,
                        'UploadedBy'            => auth()->user()->email,
                        'Submitted'             => $submitted,
                        'SubmittedBy'           => $request->SubmittedBy,
                        'Approved'              => $approved,
                        'ApprovedBy'            => $request->ApprovedBy,
                        'Rejected'              => $rejected,
                        'RejectedBy'            => $request->RejectedBy,
                        'RejectReason'          => $request->RejectReason,
                    ]);

                $fieldsToTrack = ['commodityDesc', 'HSCode'];

                $oldValues = [];
                $newValues = [];

                foreach ($fieldsToTrack as $field) {
                    $oldVal = $oldrecord->$field ?? null;
                    $newVal = $request->$field ?? null;

                    if ((string)$oldVal !== (string)$newVal) { 
                        $oldValues[$field] = $oldVal;
                        $newValues[$field] = $newVal;
                    }
                }

                if (!empty($newValues)) {
                    log_audit(
                        'Created', 
                        'tblLI_Item', 
                        $request->originalItemCode, 
                        $request->ItemCode, 
                        $oldValues, 
                        $newValues
                    );
                }
                
                return redirect()->route('dashboard.importables');
            });

        } catch (\Exception $e) {

            $errorMessage = $e->getMessage();
            
            Session::flash('toast', [
                'type' => 'error', 
                'message' => $errorMessage
            ]);
            
            return redirect()->route('dashboard.importables');
        }
    }

    public function update(Request $request, $impcode, $itemcode)
    {
        $request->validate([
            'commodityCode'  => 'nullable|string',
            'commodityDesc'  => 'nullable|string',
            'HSCode'         => 'nullable|string|max:8',
            'Status'         => 'nullable|string',
            'ScientificName' => 'nullable|string',
            'division'       => 'nullable|string',
            'agency3'        => 'nullable|string',
            'validity'       => 'nullable|date',
            'Exporter'       => 'nullable|string',
            'CO'             => 'nullable|string',
            'PSource'        => 'nullable|string',
            'Manufacturer'   => 'nullable|string',
            'LTORegNo'       => 'nullable|string',
            'validity2'      => 'nullable|date',
        ]);

        try {
            return DB::connection('sqlsrv_da')->transaction(function () use ($request, $impcode, $itemcode) {

                $oldrecord = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->first();

                if (!$oldrecord) {
                    throw new \Exception('Record not found.');
                }

                $agency   = trim($oldrecord->agency1);
                $division = trim($oldrecord->division ?? '');

                $isBaiAFSD = $agency === 'BAI' && $division === 'AFSD';
                $isBaiNVQS = $agency === 'BAI' && $division === 'NVQS';
                $isBPI     = $agency === 'BPI';
                $isBFAR    = $agency === 'BFAR';

                $validity  = $request->validity  ? Carbon::parse($request->validity)->format('Y-m-d H:i:s')  : null;
                $validity2 = $request->validity2 ? Carbon::parse($request->validity2)->format('Y-m-d H:i:s') : null;

                $updateData = [];

                // BAI-AFSD: Status (only if currently 'E'), agency3, validity, validity2
                if ($isBaiAFSD) {
                    if ($oldrecord->Status === 'E' && $request->has('Status')) {
                        $updateData['Status'] = $request->Status;
                    }
                    if ($request->has('agency3'))  $updateData['agency3']   = $request->agency3;
                    if ($request->has('validity'))  $updateData['validity']  = $validity;
                    if ($request->has('validity2')) $updateData['validity2'] = $validity2;
                }

                // BAI-NVQS: commodityDesc, HSCode, agency3, Exporter, CO, Manufacturer, LTORegNo
                if ($isBaiNVQS) {
                    if ($request->has('commodityDesc')) $updateData['commodityDesc'] = $request->commodityDesc;
                    if ($request->has('HSCode'))        $updateData['HSCode']        = $request->HSCode;
                    if ($request->has('agency3'))       $updateData['agency3']       = $request->agency3;
                    if ($request->has('Exporter'))      $updateData['Exporter']      = $request->Exporter;
                    if ($request->has('CO'))            $updateData['CO']            = $request->CO;
                    if ($request->has('Manufacturer'))  $updateData['Manufacturer']  = $request->Manufacturer;
                    if ($request->has('LTORegNo'))      $updateData['LTORegNo']      = $request->LTORegNo;
                }

                // BPI: commodityCode, commodityDesc, HSCode, ScientificName, division, Exporter, CO, PSource
                if ($isBPI) {
                    if ($request->has('commodityCode'))  $updateData['commodityCode']  = $request->commodityCode;
                    if ($request->has('commodityDesc'))  $updateData['commodityDesc']  = $request->commodityDesc;
                    if ($request->has('HSCode'))         $updateData['HSCode']         = $request->HSCode;
                    if ($request->has('ScientificName')) $updateData['ScientificName'] = $request->ScientificName;
                    if ($request->has('division'))       $updateData['division']       = $request->division;
                    if ($request->has('Exporter'))       $updateData['Exporter']       = $request->Exporter;
                    if ($request->has('CO'))             $updateData['CO']             = $request->CO;
                    if ($request->has('PSource'))        $updateData['PSource']        = $request->PSource;
                }

                // BFAR: commodityDesc, HSCode, ScientificName, division, Exporter, CO
                if ($isBFAR) {
                    if ($request->has('commodityDesc'))  $updateData['commodityDesc']  = $request->commodityDesc;
                    if ($request->has('HSCode'))         $updateData['HSCode']         = $request->HSCode;
                    if ($request->has('ScientificName')) $updateData['ScientificName'] = $request->ScientificName;
                    if ($request->has('division'))       $updateData['division']       = $request->division;
                    if ($request->has('Exporter'))       $updateData['Exporter']       = $request->Exporter;
                    if ($request->has('CO'))             $updateData['CO']             = $request->CO;
                }

                if (empty($updateData)) {
                    throw new \Exception('No editable fields submitted.');
                }

                DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->update($updateData);

                $oldValues = [];
                $newValues = [];

                foreach ($updateData as $field => $newVal) {
                    $oldVal = str_replace("\u{00A0}", ' ', trim($oldrecord->$field ?? '')) ?: null;

                    if (in_array($field, ['validity', 'validity2'])) {
                        $oldNorm = $oldVal ? Carbon::parse($oldVal)->format('Y-m-d') : null;
                        $newNorm = $newVal ? Carbon::parse($newVal)->format('Y-m-d') : null;

                        if ($oldNorm !== $newNorm) {
                            $oldValues[$field] = $oldVal;
                            $newValues[$field] = $newVal;
                        }
                        continue;
                    }

                    $newVal = $newVal ?: null;
                    if ((string) $oldVal !== (string) $newVal) {
                        $oldValues[$field] = $oldVal;
                        $newValues[$field] = $newVal;
                    }
                }

                if (!empty($newValues)) {
                    log_audit(
                        'Updated',
                        'tblLI_Item',
                        $itemcode,
                        $itemcode,
                        $oldValues,
                        $newValues
                    );
                }

                return redirect()->route('dashboard.importables');
            });

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $impcode, $itemcode)
    {
        try {

            $original = DB::connection('sqlsrv_da')
                ->table('tblLI_Item')
                ->where('ImpCode', $impcode)
                ->where('ItemCode', $itemcode)
                ->first();

            $oldValues = (array) $original;

            $deleted = DB::connection('sqlsrv_da')
                ->table('tblLI_Item')
                ->where('ImpCode', $impcode)
                ->where('ItemCode', $itemcode)
                ->delete();

            if ($deleted) {

                log_audit(
                    'Delete',
                    'tblLI_Item',
                    $itemcode,
                    null,
                    $oldValues,
                    null
                );

                Session::flash('toast', [
                    'type' => 'success',
                    'message' => 'Item deleted successfully!'
                ]);
            }

            return redirect()->route('dashboard.importables');

        } catch (\Exception $e) {
            return redirect()->back()->with(
                'error',
                'Failed to delete item: ' . $e->getMessage()
            );
        }
    }

    public function generateItemCode(Request $request)
    {
        $agency1 = $request->agency1;
        $impCode = $request->impCode;

        $date = Carbon::now()->format('mdY');
        $prefix = "DA{$agency1}{$impCode}-{$date}-";

        return DB::connection('sqlsrv_da')->transaction(function () use ($prefix) {

            $latest = DB::connection('sqlsrv_da')
                ->table('tblLI_Item')
                ->where('ItemCode', 'like', $prefix . '%')
                ->orderByDesc('ItemCode')
                ->lockForUpdate()
                ->first();

            $next = 1;

            if ($latest) {
                $lastSeries = (int) substr($latest->ItemCode, -4);
                $next = $lastSeries + 1;
            }

            $newCode = $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);

            return response()->json([
                'itemCode' => $newCode
            ]);
        });
    }

    public function indentorLookup(Request $request)
    {
        $request->validate([
            'tin' => 'required|string',
        ]);

        $indentor = DB::connection('sqlsrv_da')
            ->table('tblIndentors')
            ->where('TIN', $request->tin)
            ->first();

        if (!$indentor) {
            return response()->json([
                'indCode' => null,
                'message' => 'No Indentor record found for TIN: ' . $request->tin,
            ], 404);
        }

        return response()->json([
            'indCode' => $indentor->IndCode,
        ]);
    }

    public function replicate(Request $request, $impcode, $itemcode)
    {
        $request->validate([
            'LTORegNo' => 'nullable|string',
        ]);

         $alreadyReplicated = ActivityLog::where('table_name', 'tblLI_Item')
        ->where('action', 'Replicate')
        ->where('original_record_id', $itemcode)
        ->exists();

        if ($alreadyReplicated) {
            return response()->json(['message' => 'This item has already been replicated.'], 422);
        }

        try {
            return DB::connection('sqlsrv_da')->transaction(function () use ($request, $impcode, $itemcode) {

                $original = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->selectRaw("
                        ImpCode,
                        SupCode,
                        ItemCode,
                        GoodDesc1,
                        HSCode,
                        HSCode_Tar,
                        GTIN,
                        ImporterTIN,
                        Status,
                        Submitted,
                        SubmittedBy,
                        Approved,
                        ApprovedBy,
                        Rejected,
                        RejectedBy,
                        RejectReason,
                        commodityCode,
                        commodityDesc,
                        ScientificName,
                        Tolerance,
                        preAlertDesc,
                        LookUpCode,
                        CONVERT(varchar(36), dumy) AS dumy,
                        AdditionalDesc,
                        agency1,
                        division,
                        agency3,
                        validity,
                        Indcode,
                        Exporter,
                        CO,
                        PSource,
                        Manufacturer,
                        LTORegNo,
                        validity2,
                        BpiClassification_Id,
                        CONVERT(varchar(36), GuidComb) AS GuidComb,
                        CONVERT(varchar(36), tblImporters_GuidComb) AS tblImporters_GuidComb,
                        isUpdate,
                        UploadedBy,
                        isHidden
                    ")
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->first();

                if (!$original) {
                    throw new \Exception('Original item not found.');
                }

                $indentor = DB::connection('sqlsrv_da')
                    ->table('tblIndentors')
                    ->where('TIN', $original->ImporterTIN)
                    ->first();

                if (!$indentor) {
                    throw new \Exception('No Indentor record found for TIN: ' . $original->ImporterTIN);
                }

                $newImpCode = $indentor->IndCode;

                $date        = Carbon::now()->format('mdY');
                $prefix      = "DA{$original->agency1}{$newImpCode}-{$date}-";

                $latest = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ItemCode', 'like', $prefix . '%')
                    ->orderByDesc('ItemCode')
                    ->lockForUpdate()
                    ->first();

                $next        = $latest ? ((int) substr($latest->ItemCode, -4)) + 1 : 1;
                $newItemCode = $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);

                DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->insert([
                        'ImpCode'               => $newImpCode,
                        'SupCode'               => $original->SupCode,
                        'ItemCode'              => $newItemCode,
                        'GoodDesc1'             => $original->GoodDesc1,
                        'HSCode'                => $original->HSCode,
                        'HSCode_Tar'            => $original->HSCode_Tar,
                        'GTIN'                  => $original->GTIN,
                        'ImporterTIN'           => $original->ImporterTIN,
                        'Status'                => $original->Status,
                        'commodityCode'         => $original->commodityCode,
                        'commodityDesc'         => $original->commodityDesc,
                        'ScientificName'        => $original->ScientificName,
                        'Tolerance'             => $original->Tolerance,
                        'preAlertDesc'          => $original->preAlertDesc,
                        'LookUpCode'            => $original->LookUpCode,
                        'dumy'                  => $original->dumy,
                        'AdditionalDesc'        => $original->AdditionalDesc,
                        'agency1'               => $original->agency1,
                        'division'              => $original->division,
                        'agency3'               => $original->agency3,
                        'validity'              => $original->validity,
                        'Indcode'               => $original->Indcode,
                        'Exporter'              => $original->Exporter,
                        'CO'                    => $original->CO,
                        'PSource'               => $original->PSource,
                        'Manufacturer'          => $original->Manufacturer,
                        'LTORegNo'              => $request->LTORegNo ?? $original->LTORegNo,
                        'validity2'             => $original->validity2,
                        'BpiClassification_Id'  => $original->BpiClassification_Id,
                        'tblImporters_GuidComb' => $original->tblImporters_GuidComb,
                        'isUpdate'              => $original->isUpdate,
                        'UploadedBy'            => $original->UploadedBy,
                        'Submitted'             => $original->Submitted,
                        'SubmittedBy'           => $original->SubmittedBy,
                        'Approved'              => $original->Approved,
                        'ApprovedBy'            => $original->ApprovedBy,
                        'Rejected'              => $original->Rejected,
                        'RejectedBy'            => $original->RejectedBy,
                        'RejectReason'          => $original->RejectReason,
                    ]);

                $fieldsToTrack = ['ImpCode', 'ItemCode', 'LTORegNo'];
                $oldValues = [];
                $newValues = [];

                $newData = [
                    'ImpCode'  => $newImpCode,
                    'ItemCode' => $newItemCode,
                    'LTORegNo' => $request->LTORegNo ?? $original->LTORegNo,
                ];

                foreach ($fieldsToTrack as $field) {

                    $oldVal = $original->$field ?? null;
                    $newVal = $newData[$field] ?? null;

                    if ((string) $oldVal !== (string) $newVal) {
                        $oldValues[$field] = $oldVal;
                        $newValues[$field] = $newVal;
                    }
                }

                log_audit(
                    'Replicate',
                    'tblLI_Item',
                    $itemcode,
                    $newItemCode,
                    $oldValues,
                    $newValues
                );

                return response()->json(['success' => true]);
            });

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function hide(Request $request, $impcode, $itemcode)
    {
        try {
            return DB::connection('sqlsrv_da')->transaction(function () use ($impcode, $itemcode) {

                $original = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->first();

                if (!$original) {
                    throw new \Exception('Record not found.');
                }

                DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->update(['isHidden' => 1]);

                log_audit(
                    'Hidden',
                    'tblLI_Item',
                    $itemcode,
                    $itemcode,
                    ['isHidden' => $original->isHidden],
                    ['isHidden' => 1]
                );

                return response()->json(['success' => true]);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    public function unhide(Request $request, $impcode, $itemcode)
    {
        try {
            return DB::connection('sqlsrv_da')->transaction(function () use ($impcode, $itemcode) {

                $original = DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->first();

                if (!$original) {
                    throw new \Exception('Record not found.');
                }

                DB::connection('sqlsrv_da')
                    ->table('tblLI_Item')
                    ->where('ImpCode', $impcode)
                    ->where('ItemCode', $itemcode)
                    ->update(['isHidden' => 0]);

                log_audit(
                    'Hidden',
                    'tblLI_Item',
                    $itemcode,
                    $itemcode,
                    ['isHidden' => $original->isHidden],
                    ['isHidden' => 0]
                );

                return response()->json(['success' => true]);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
