<?php
namespace App\Http\Controllers\Requester;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class MyMaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $requester = auth()->user();

        $query = MaintenanceRequest::where(
            'requester_id',
            $requester->id
        )->with('property');

        // Search by request title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $maintenanceRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('requester.maintenance-requests.index', compact(
            'maintenanceRequests'
        ));
    }
}
