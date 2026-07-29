<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $rows = Role::latest()->get(); 
        return view('roles.index', compact('rows'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះ Role!',
            'name.unique'   => 'ឈ្មោះ Role នេះមានរួចហើយ! សូមប្រើឈ្មោះផ្សេង។',
        ]);

        Role::create([
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->active,
        ]);

        return redirect()->route('roles.index')->with('success', 'បង្កើត Role ថ្មីបានជោគជ័យ!');
    }

    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id), 
            ],
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'ឈ្មោះ Role នេះមានរួចហើយ! សូមបញ្ចូលឈ្មោះផ្សេង។',
            'name.required' => 'សូមបញ្ចូលឈ្មោះ Role!',
        ]);

        $role->update([
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->active,
        ]);

        return redirect()->route('roles.index')->with('success', 'កែប្រែ Role ជោគជ័យ!');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'លុបជោគជ័យ!');
    }
}