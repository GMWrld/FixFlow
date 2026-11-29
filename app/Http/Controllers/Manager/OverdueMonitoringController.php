<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Services\MaintenanceRequestSlaService;

class OverdueMonitoringController extends Controller
{
    public function index(MaintenanceRequestSlaService $slaService)
    {
        $manager = auth()->user();

        // Retrieve only requests belonging to this manager's properties.
        $maintenanceRequests = MaintenanceRequest::whereHas(
            'property',
            function ($query) use ($manager) {
                $query->where('manager_id', $manager->id);
            }
        )
        ->whereNull('first_response_at')
        ->where('status', '!=', 'closed')
        ->with(['property', 'requester'])
        ->latest()
        ->get();

        // Identify requests that have exceeded their response SLA.
        $overdueRequests = $maintenanceRequests
            ->filter(function ($request) use ($slaService) {
                return $slaService->isResponseOverdue($request);
            })
            ->values();

        // Calculate the number of overdue requests by priority.
        $overdueByPriority = [
            'urgent' => $overdueRequests->where('priority', 'urgent')->count(),
            'high' => $overdueRequests->where('priority', 'high')->count(),
            'medium' => $overdueRequests->where('priority', 'medium')->count(),
            'low' => $overdueRequests->where('priority', 'low')->count(),
        ];

        return view('manager.overdue-monitoring.index', compact(
            'overdueRequests',
            'overdueByPriority'
        ));
    }
}
