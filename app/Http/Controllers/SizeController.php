<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SizeController extends Controller
{
    public function index()
    {
        $sizes = Size::latest()->get();
        return view('sizes.index', compact('sizes'));
    }

    public function create()
    {
        return view('sizes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:sizes,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលទំហំ (Size)!',
            'name.unique' => 'ទំហំ (Size) នេះមានរួចហើយ!',
        ]);

        Size::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('sizes.index')->with('success', 'បង្កើត Size ថ្មីជោគជ័យ!');
    }

    public function edit(Size $size)
    {
        return view('sizes.edit', compact('size'));
    }

    public function update(Request $request, Size $size)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('sizes', 'name')->ignore($size->id)],
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលទំហំ (Size)!',
            'name.unique' => 'ទំហំ (Size) នេះមានរួចហើយ!',
        ]);

        $size->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('sizes.index')->with('success', 'កែប្រែ Size ជោគជ័យ!');
    }

    public function destroy(Size $size)
    {
        $size->delete();
        return redirect()->route('sizes.index')->with('success', 'លុប Size ជោគជ័យ!');
    }
}