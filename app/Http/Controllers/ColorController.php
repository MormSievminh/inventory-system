<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::latest()->get();
        return view('colors.index', compact('colors'));
    }

    public function create()
    {
        return view('colors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:colors,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះពណ៌!',
            'name.unique' => 'ឈ្មោះពណ៌នេះមានរួចហើយ!',
        ]);

        Color::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('colors.index')->with('success', 'បង្កើតពណ៌ថ្មីជោគជ័យ!');
    }

    public function edit(Color $color)
    {
        return view('colors.edit', compact('color'));
    }

    public function update(Request $request, Color $color)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('colors', 'name')->ignore($color->id)],
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះពណ៌!',
            'name.unique' => 'ឈ្មោះពណ៌នេះមានរួចហើយ!',
        ]);

        $color->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('colors.index')->with('success', 'កែប្រែពណ៌ជោគជ័យ!');
    }

    public function destroy(Color $color)
    {
        $color->delete();
        return redirect()->route('colors.index')->with('success', 'លុបពណ៌ជោគជ័យ!');
    }
}