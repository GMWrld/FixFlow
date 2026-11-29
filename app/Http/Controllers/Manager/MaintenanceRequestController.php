<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\RequestUpdate;

class MaintenanceRequestController extends Controller
{
    
    public function index(\App\Services\MaintenanceRequestSlaService $slaService)
    {
        $manager = auth()->user();

        $maintenanceRequests = MaintenanceRequest::whereHas(
            'property',
            function ($query) use ($manager) {
                $query->where('manager_id', $manager->id);
            }
        )
        ->with(['property', 'requester'])
        ->latest()
        ->get();

        // Attach first-response SLA information to each request.
        foreach ($maintenanceRequests as $request) {
            $isOverdue = $slaService->isResponseOverdue($request);

            $request->setAttribute('response_overdue', $isOverdue);

            $overdueMinutes = 0;

            if ($isOverdue) {
                $deadline = $slaService->getResponseDeadline($request);
                $overdueMinutes = (int) $deadline->diffInMinutes(now());
            }

            $request->setAttribute(
                'response_overdue_minutes',
                $overdueMinutes
            );
        }

        return view(
            'manager.maintenance-requests.index',
            compact('maintenanceRequests')
        );
    }



    
    public function show(
        MaintenanceRequest $maintenanceRequest,
        \App\Services\MaintenanceRequestSlaService $slaService
    ) {
        $manager = auth()->user();

        abort_unless(
            $maintenanceRequest->property->manager_id === $manager->id,
            403
        );

        $maintenanceRequest->load([
            'property',
            'requester',
            'updates.user',
        ]);

        // Calculate first-response SLA information.
        $responseDeadline = $slaService->getResponseDeadline($maintenanceRequest);

        $responseOverdue = $slaService->isResponseOverdue($maintenanceRequest);

        $overdueMinutes = 0;

        if ($responseOverdue) {
            $overdueMinutes = (int) $responseDeadline->diffInMinutes(now());
        }

        $remainingResponseHours = $slaService->getRemainingResponseHours(
            $maintenanceRequest
        );

        return view(
            'manager.maintenance-requests.show',
            compact(
                'maintenanceRequest',
                'responseDeadline',
                'responseOverdue',
                'overdueMinutes',
                'remainingResponseHours'
            )
        );
    }



    public function acknowledge(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->property->manager_id === auth()->id(),
            403
        );

        if (!$maintenanceRequest->first_response_at) {
            $maintenanceRequest->update([
                'first_response_at' => now(),
            ]);

            RequestUpdate::record(
                $maintenanceRequest,
                'acknowledged',
                'Manager acknowledged the maintenance request.'
            );
        }

        return redirect()
            ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
            ->with('success', 'Maintenance request acknowledged successfully.');
    }

    public function startWork(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->property->manager_id === auth()->id(),
            403
        );

        if (
            $maintenanceRequest->status !== 'open' ||
            !$maintenanceRequest->first_response_at
        ) {
            return redirect()
                ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
                ->with('error', 'This request must be acknowledged before work can start.');
        }

        $maintenanceRequest->update([
            'status' => 'in_progress',
        ]);

        RequestUpdate::record(
            $maintenanceRequest,
            'work_started',
            'Manager started working on the maintenance request.'
        );

        return redirect()
            ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
            ->with('success', 'Work has started on this maintenance request.');
    }


    public function resolve(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->property->manager_id === auth()->id(),
            403
        );

        if ($maintenanceRequest->status !== 'in_progress') {
            return redirect()
                ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
                ->with('error', 'Only requests currently in progress can be resolved.');
        }

        $maintenanceRequest->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        RequestUpdate::record(
            $maintenanceRequest,
            'resolved',
            'Manager marked the maintenance request as resolved.'
        );

        return redirect()
            ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
            ->with('success', 'Maintenance request successfully resolved.');
    }

    public function confirmResolution(MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->requester_id === auth()->id(),
            403
        );

        if ($maintenanceRequest->status !== 'resolved') {
            return redirect()
                ->route('requester.requests.index')
                ->with('error', 'Only resolved requests can be confirmed.');
        }

        $maintenanceRequest->update([
            'status' => 'closed',
            'requester_confirmed_at' => now(),
            'closed_at' => now(),
        ]);

        return redirect()
            ->route('requester.requests.index')
            ->with('success', 'Thank you! Your maintenance request has been confirmed and closed.');
    }

}
