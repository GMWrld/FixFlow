<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RequesterController extends Controller
{
    // Display requesters assigned to the manager's properties.
    public function index()
    {
        $manager = auth()->user();

        $requesters = User::where('role', 'requester')
            ->whereHas('properties', function ($query) use ($manager) {
                $query->where('properties.manager_id', $manager->id);
            })
            ->with(['properties' => function ($query) use ($manager) {
                $query->where('properties.manager_id', $manager->id);
            }])
            ->distinct()
            ->latest()
            ->get();

        $properties = $manager->managedProperties()
            ->latest()
            ->get();

        return view('manager.requesters.index', compact(
            'requesters',
            'properties'
        ));
    }

    // Display the requester assignment form.
    public function create()
    {
        $requesters = User::where('role', 'requester')
            ->orderBy('name')
            ->get();

        $properties = auth()->user()
            ->managedProperties()
            ->orderBy('name')
            ->get();

        return view('manager.requesters.assign', compact(
            'requesters',
            'properties'
        ));
    }

    // Assign a requester to a property.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_id' => ['required', 'exists:users,id'],
            'property_id' => ['required', 'exists:properties,id'],
        ]);

        $manager = auth()->user();

        $requester = User::where('role', 'requester')
            ->findOrFail($validated['requester_id']);

        $property = $manager->managedProperties()
            ->findOrFail($validated['property_id']);

        if ($property->requesters()->where(
            'users.id',
            $requester->id
        )->exists()) {
            return redirect()
                ->route('manager.requesters.index')
                ->with('error', 'This requester is already assigned to this property.');
        }

        $property->requesters()->attach($requester->id);

        return redirect()
            ->route('manager.requesters.index')
            ->with('success', 'Requester assigned successfully.');
    }

    // Remove a requester from a manager owned property.
    public function destroy(User $requester, \App\Models\Property $property)
    {
        $manager = auth()->user();

        // Ensure the requester is actually a requester.
        abort_unless($requester->role === 'requester', 404);

        // Ensure the property belongs to the logged-in manager.
        abort_unless(
            $property->manager_id === $manager->id,
            403
        );

        // Ensure the requester is assigned to this property.
        abort_unless(
            $property->requesters()
                ->where('users.id', $requester->id)
                ->exists(),
            404
        );

        // Remove only the property assignment.
        $property->requesters()->detach($requester->id);

        return redirect()
            ->route('manager.requesters.index')
            ->with('success', 'Requester assignment removed successfully.');
    }
}