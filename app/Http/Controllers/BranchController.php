<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->get();
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:branches,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះសាខា!',
            'name.unique' => 'ឈ្មោះសាខានេះមានរួចហើយ!',
        ]);

        Branch::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('branches.index')->with('success', 'បង្កើតសាខាថ្មីជោគជ័យ!');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('branches', 'name')->ignore($branch->id)],
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះសាខា!',
            'name.unique' => 'ឈ្មោះសាខានេះមានរួចហើយ!',
        ]);

        $branch->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('branches.index')->with('success', 'កែប្រែសាខាជោគជ័យ!');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'លុបសាខាជោគជ័យ!');
    }
}