<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchSpsRfiRequest;
use App\Http\Requests\UpdateSpsRfiRequest;
use App\Models\SpsRfiChange;
use App\Services\SpsRfiService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SPSRFIController extends Controller
{
    public function __construct(private readonly SpsRfiService $service) {}

    public function index(): View
    {
        $logs = $this->service->getRecentLogs();

        return view('dashboard.spsRfiUpdates', [
            'recentCswLogs'       => $logs['recentCswLogs'],
            'recentPortLogs'      => $logs['recentPortLogs'],
            'recentReopeningLogs' => $logs['recentReopeningLogs'],
            'recentRfiLogs'       => $logs['recentRfiLogs'],
        ]);
    }

    public function search(SearchSpsRfiRequest $request): JsonResponse
    {
        try {
            $result = $this->service->search(
                (string) $request->validated('SPSNo'),
                $request->validated('actionType')
            );

            if (empty($result)) {
                return response()->json(['error' => 'Record not found.'], 404);
            }

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch SPS data. ' . $e->getMessage()], 500);
        }
    }

    public function update(UpdateSpsRfiRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $record = SpsRfiChange::where('IPNo', (string) $validated['SPSNo'])->first();

            if (! $record) {
                return response()->json(['error' => 'Record not found for update.'], 404);
            }

            match ($validated['action_type']) {
                'destination' => $this->service->updateDestination($record, $validated),
                'port'        => $this->service->updatePort($record, $validated),
                'reopening'   => $this->service->updateReopening($record, $validated),
                'rfi'         => $this->service->updateRfi($record, $validated),
            };

            return response()->json(['success' => 'SPS/RFI shipment updated successfully.']);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            \Log::error('SPS RFI Update Failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update SPS/RFI. ' . $e->getMessage()], 500);
        }
    }
}
