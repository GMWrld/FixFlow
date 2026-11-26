<?php
namespace App\Http\Controllers\Requester;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $requester = auth()->user();

        $requests = $requester->maintenanceRequests()
            ->with('property')
            ->latest()
            ->get();

        $totalRequests = $requests->count();

        $openRequests = $requests->where('status', 'open')->count();

        $resolvedRequests = $requests->where('status', 'resolved')->count();

        return view('requester.dashboard', compact(
            'requests',
            'totalRequests',
            'openRequests',
            'resolvedRequests'
        ));
    }
}