<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::latest()->get();
        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:units,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះខ្នាត (Unit)!',
            'name.unique' => 'ឈ្មោះខ្នាតនេះមានរួចហើយ!',
        ]);

        Unit::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('units.index')->with('success', 'បង្កើត Unit ថ្មីជោគជ័យ!');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('units', 'name')->ignore($unit->id)],
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះខ្នាត (Unit)!',
            'name.unique' => 'ឈ្មោះខ្នាតនេះមានរួចហើយ!',
        ]);

        $unit->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('units.index')->with('success', 'កែប្រែ Unit ជោគជ័យ!');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('units.index')->with('success', 'លុប Unit ជោគជ័យ!');
    }
}