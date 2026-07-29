<?php

namespace App\Http\Controllers;

use App\Models\BaseUnit;
use App\Models\Unit; // 1. Import Model Unit
use Illuminate\Http\Request;

class BaseUnitController extends Controller
{
    public function index()
    {
        // 2. ប្រើជាមួយ relationship 'unit' ដើម្បីបង្ហាញឈ្មោះ Unit លើ Table
        $baseUnits = BaseUnit::with('unit')->latest()->get();
        return view('base_units.index', compact('baseUnits'));
    }

    public function create()
    {
        // 3. ទាញយក Units ទាំងអស់ដែល active យកទៅបង្ហាញក្នុង Dropdown
        $units = Unit::where('active', 1)->get();
        return view('base_units.create', compact('units'));
    }

    public function store(Request $request)
    {
        // 4. បន្ថែម validation សម្រាប់ unit_id
        $request->validate([
            'unit_id'     => 'required|exists:units,id',
            'name'        => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        // 5. បញ្ជូល unit_id ទៅក្នុង Database
        BaseUnit::create([
            'unit_id'     => $request->unit_id,
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('base_units.index')->with('success', 'Base Unit created successfully.');
    }

    public function edit(BaseUnit $baseUnit)
    {
        $units = Unit::where('active', 1)->get();
        return view('base_units.edit', compact('baseUnit', 'units'));
    }

    public function update(Request $request, BaseUnit $baseUnit)
    {
        $request->validate([
            'unit_id'     => 'required|exists:units,id',
            'name'        => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $baseUnit->update([
            'unit_id'     => $request->unit_id,
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('base_units.index')->with('success', 'Base Unit updated successfully.');
    }

    public function destroy(BaseUnit $baseUnit)
    {
        $baseUnit->delete();
        return redirect()->route('base_units.index')->with('success', 'Base Unit deleted successfully.');
    }
}