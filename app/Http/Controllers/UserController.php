<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        // ទាញយក Users ជាមួយ Relationship Role (Eager Loading)
        $users = User::with('role')->latest()->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('active', 1)->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id'     => 'nullable|exists:roles,id',
            'name'        => 'required|string|max:50',
            'email'       => 'required|email|max:50|unique:users,email',
            'phone'       => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 'public');
        }

        User::create([
            'role_id'     => $request->role_id,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'image'       => $imagePath,
            'description' => $request->description,
            'active'      => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::where('active', 1)->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role_id'     => 'nullable|exists:roles,id',
            'name'        => 'required|string|max:50',
            'email'       => ['required', 'email', 'max:50', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'       => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = $user->image;
        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $imagePath = $request->file('image')->store('users', 'public');
        }

        $user->update([
            'role_id'     => $request->role_id,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'image'       => $imagePath,
            'description' => $request->description,
            'active'      => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}