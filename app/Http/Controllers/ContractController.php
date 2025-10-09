<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Tenant;
use App\Models\Property;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with(['tenant', 'property'])->get();
        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        $tenants = Tenant::all();
        $properties = Property::all();
        return view('contracts.create', compact('tenants', 'properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'rent' => 'required|numeric',
            'deposit' => 'nullable|numeric',
        ]);

        Contract::create($request->all());
        return redirect()->route('contracts.index')->with('success', 'Contract created successfully.');
    }

    public function edit(Contract $contract)
    {
        $tenants = Tenant::all();
        $properties = Property::all();
        return view('contracts.edit', compact('contract', 'tenants', 'properties'));
    }

    public function update(Request $request, Contract $contract)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'rent' => 'required|numeric',
            'deposit' => 'nullable|numeric',
        ]);

        $contract->update($request->all());
        return redirect()->route('contracts.index')->with('success', 'Contract updated successfully.');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'Contract deleted.');
    }
}
