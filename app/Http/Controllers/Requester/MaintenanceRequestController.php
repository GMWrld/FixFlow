<?php
namespace App\Http\Controllers\Requester;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use App\Models\RequestUpdate;

class MaintenanceRequestController extends Controller
{
    // Display the maintenance request submission form.
    public function create()
    {
        $properties = auth()->user()
            ->properties()
            ->orderBy('name')
            ->get();

        return view(
            'requester.maintenance-requests.create',
            compact('properties')
        );
    }

    // Store a new maintenance request.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:urgent,high,medium,low'],
        ]);

        // Ensure the requester is assigned to the selected property.
        $property = auth()->user()
            ->properties()
            ->where('properties.id', $validated['property_id'])
            ->firstOrFail();

        // Create the maintenance request.
        $maintenanceRequest = MaintenanceRequest::create([
            'property_id' => $property->id,
            'requester_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        // Record the initial submission activity.
        RequestUpdate::record(
            $maintenanceRequest,
            'submitted',
            'Requester submitted a new maintenance request.'
        );

        return redirect()
            ->route('requester.dashboard')
            ->with('success', 'Maintenance request submitted successfully.');
    }
}