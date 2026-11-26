<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $manager = auth()->user();

        // Properties managed by this manager
        $properties = $manager->managedProperties();

        // Maintenance requests belonging to these properties
        $requests = MaintenanceRequest::whereHas('property', function ($query) use ($manager) {
            $query->where('manager_id', $manager->id);
        });

        // Requesters assigned to this manager's properties
        $requesters = User::where('role', 'requester')
            ->whereHas('properties', function ($query) use ($manager) {
                $query->where('properties.manager_id', $manager->id);
            });

        return view('manager.dashboard', [
            'totalProperties' => $properties->count(),

            'totalRequesters' => $requesters->distinct()->count('users.id'),

            'totalRequests' => (clone $requests)->count(),

            'openRequests' => (clone $requests)
                ->where('status', 'open')
                ->count(),

            'inProgressRequests' => (clone $requests)
                ->where('status', 'in_progress')
                ->count(),

            'resolvedRequests' => (clone $requests)
                ->where('status', 'resolved')
                ->count(),

            'recentRequests' => (clone $requests)
                ->with(['property', 'requester'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
