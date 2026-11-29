<?php
namespace App\Http\Controllers\Requester;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use App\Models\RequestUpdate;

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

    public function rejectResolution(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        abort_unless(
            $maintenanceRequest->requester_id === auth()->id(),
            403
        );

        if ($maintenanceRequest->status !== 'resolved') {
            return redirect()
                ->route('requester.requests.index')
                ->with('error', 'Only resolved requests can be rejected.');
        }

        $validated = $request->validate([
            'resolution_feedback' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $maintenanceRequest->update([
            'status' => 'in_progress',
            'resolution_rejected_at' => now(),
            'resolution_feedback' => $validated['resolution_feedback'],
        ]);

        RequestUpdate::record(
            $maintenanceRequest,
            'resolution_rejected',
            $validated['resolution_feedback']
        );

        return redirect()
            ->route('requester.requests.index')
            ->with('success', 'Your feedback has been submitted. The maintenance request has returned to In Progress.');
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

        RequestUpdate::record(
            $maintenanceRequest,
            'confirmed',
            'Requester confirmed that the maintenance issue has been resolved.'
        );

        return redirect()
            ->route('requester.requests.index')
            ->with('success', 'Thank you! Your maintenance request has been confirmed and closed.');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        // Ensure the requester can only view their own request.
        abort_unless(
            $maintenanceRequest->requester_id === auth()->id(),
            404
        );

        // Load property information and activity history.
        $maintenanceRequest->load([
            'property',
            'updates.user',
        ]);

        return view(
            'requester.maintenance-requests.show',
            compact('maintenanceRequest')
        );
    }
}
