<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Property;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('property')->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $properties = Property::all();
        return view('tenants.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:tenants',
            'phone' => 'required',
            'property_id' => 'nullable|exists:properties,id',
            'move_in_date' => 'nullable|date'
        ]);

        Tenant::create($request->all());
        return redirect()->route('tenants.index')->with('success', 'Tenant added successfully.');
    }

    public function edit(Tenant $tenant)
    {
        $properties = Property::all();
        return view('tenants.edit', compact('tenant', 'properties'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:tenants,email,' . $tenant->id,
            'phone' => 'required',
            'property_id' => 'nullable|exists:properties,id',
            'move_in_date' => 'nullable|date'
        ]);

        $tenant->update($request->all());
        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('tenants.index')->with('success', 'Tenant deleted.');
    }
}
