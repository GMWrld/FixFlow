<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = auth()->user()
            ->managedProperties()
            ->latest()
            ->get();

        return view('manager.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('manager.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        auth()->user()->managedProperties()->create($validated);

        return redirect()
            ->route('manager.properties.index')
            ->with('success', 'Property added successfully.');
    }

    public function edit(Property $property)
    {
        abort_unless(
            $property->manager_id === auth()->id(),
            403
        );

        return view('manager.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        abort_unless(
            $property->manager_id === auth()->id(),
            403
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $property->update($validated);

        return redirect()
            ->route('manager.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        // Ensure the property belongs to the logged-in manager.
        abort_unless(
            $property->manager_id === auth()->id(),
            403
        );

        // Prevent deletion if the property has maintenance requests.
        if ($property->maintenanceRequests()->exists()) {
            return redirect()
                ->route('manager.properties.index')
                ->with('error', 'This property cannot be deleted because it has associated maintenance requests.');
        }

        $property->delete();

        return redirect()
            ->route('manager.properties.index')
            ->with('success', 'Property deleted successfully.');
    }
}