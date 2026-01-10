<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        // Get all users (both Admin and regular Users) with their roles
        $adminUsers = Admin::with('roles')->latest()->get();
        $regularUsers = User::with('roles')->latest()->get();
        
        // Merge both collections
        $users = $adminUsers->merge($regularUsers);
        
        $roles = Role::whereIn('guard_name', ['admin', 'web'])
            ->orderBy('name')
            ->get();

        return view('backend.users.index', [
            'users' => $users,
            'roles' => $roles,
            'editUser' => null  // No user is being edited initially
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        // Try to find the user in Admin model first
        $user = Admin::with('roles')->find($id);
        
        // If not found in Admin, try in User model
        if (!$user) {
            $user = User::with('roles')->findOrFail($id);
        }
        
        $roles = Role::whereIn('guard_name', ['admin', 'web'])
            ->orderBy('name')
            ->get();
            
        // Get all users for the index
        $adminUsers = Admin::with('roles')->latest()->get();
        $regularUsers = User::with('roles')->latest()->get();
        $allUsers = $adminUsers->merge($regularUsers);
            
        // Return the index view with the user data for the modal
        return view('backend.users.index', [
            'users' => $allUsers,
            'roles' => $roles,
            'editUser' => $user  // Pass the user being edited to the view
        ]);
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = Admin::with('roles')->findOrFail($id);
        return response()->json(['user' => $user]);
    }

    /**
     * Store a newly created user in storage (from modal).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'roles' => ['required', 'array', 'min:1'],
            'is_active' => ['nullable']
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        // Convert role IDs to role names
        $roleNames = [];
        foreach ($validated['roles'] as $roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $roleNames[] = $role->name;
            }
        }

        if (empty($roleNames)) {
            return redirect()->back()
                ->with('error', 'No valid roles selected.')
                ->withInput();
        }

        $admin->syncRoles($roleNames);

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user created successfully.');
    }

    /**
     * Update the specified user in storage (from modal).
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('admins')->ignore($admin->id)
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'roles' => ['required', 'array', 'min:1'],
            'is_active' => ['nullable']
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->is_active = $request->has('is_active') ? true : false;

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        // Convert role IDs to role names
        $roleNames = [];
        foreach ($validated['roles'] as $roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $roleNames[] = $role->name;
            }
        }

        if (empty($roleNames)) {
            return redirect()->back()
                ->with('error', 'No valid roles selected.')
                ->withInput();
        }

        $admin->syncRoles($roleNames);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage (from modal).
     */
    public function destroy($id)
    {
        // Try to find the user in Admin model first
        $user = Admin::find($id);
        
        // If not found in Admin, try in User model
        if (!$user) {
            $user = User::findOrFail($id);
        }

        // Prevent deleting the currently logged-in admin
        if ($user instanceof Admin && $user->id === auth('admin')->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
