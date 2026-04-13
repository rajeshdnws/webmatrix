<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    /**
     * Display a listing of admin users.
     */
    public function index(): View
    {
        $admins = User::paginate(10);

        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin user.
     */
    public function create(): View
    {
        return view('admin.admins.create');
    }

    /**
     * Store a newly created admin user.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin_users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.admins.index')->with('status', 'Admin user created successfully!');
    }

    /**
     * Show the form for editing the specified admin user.
     */
    public function edit(User $admin): View
    {
        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * Update the specified admin user.
     */
    public function update(Request $request, User $admin): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin_users,email,' . $admin->id],
        ]);

        $admin->update($request->only(['name', 'email']));

        return redirect()->route('admin.admins.index')->with('status', 'Admin user updated successfully!');
    }

    /**
     * Remove the specified admin user.
     */
    public function destroy(User $admin): RedirectResponse
    {
        // Prevent deleting self
        if ($admin->id === auth('admin')->id()) {
            return redirect()->route('admin.admins.index')->with('error', 'You cannot delete your own account!');
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')->with('status', 'Admin user deleted successfully!');
    }
}
