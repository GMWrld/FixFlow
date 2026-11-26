<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $manager = auth()->user();

        $maintenanceRequests = MaintenanceRequest::whereHas('property', function ($query) use ($manager) {
            $query->where('manager_id', $manager->id);
        })
            ->with(['property', 'requester'])
            ->latest()
            ->get();

        return view('manager.maintenance-requests.index', compact(
            'maintenanceRequests'
        ));
    }


    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $manager = auth()->user();

        abort_unless(
            $maintenanceRequest->property->manager_id === $manager->id,
            403
        );

        $maintenanceRequest->load(['property', 'requester']);

        return view('manager.maintenance-requests.show', compact(
            'maintenanceRequest'
        ));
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
        }

        return redirect()
            ->route('manager.maintenance-requests.show', $maintenanceRequest->id)
            ->with('success', 'Maintenance request acknowledged successfully.');
    }

}
