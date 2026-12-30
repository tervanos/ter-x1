<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::with(['role', 'facility'])->orderBy('name')->get();
        $roles = Role::withCount('users')->orderBy('id')->get();
        $facilities = Facility::orderBy('name')->get();

        return view('dashboard.users.index', compact('users', 'roles', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'role_id' => ['required', 'exists:roles,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'job_title' => $data['job_title'] ?? null,
            'role_id' => $data['role_id'],
            'facility_id' => $data['facility_id'] ?? null,
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        AuditLogger::log('user.created', 'User', $user->id, "Created user account {$user->email}.");

        return back()->with('success', "User {$user->name} created.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->id === $request->user()->id && ! $data['is_active']) {
            return back()->with('error', 'You cannot deactivate your own active session account.');
        }

        $user->update($data);
        AuditLogger::log('user.updated', 'User', $user->id, "Updated role/access settings for {$user->email}.");

        return back()->with('success', "Updated access settings for {$user->name}.");
    }
}
