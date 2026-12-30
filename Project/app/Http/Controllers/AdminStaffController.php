<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminStaffController extends Controller
{
    /**
     * Display all staff / gardener accounts and task assignment stats.
     */
    public function index(): View
    {
        $staffMembers = User::where('role', User::ROLE_STAFF)
            ->withCount('assignedMaintenances')
            ->withCount(['assignedMaintenances as pending_tasks_count' => function ($query) {
                $query->whereIn('status', ['Pending', 'In Progress']);
            }])
            ->latest()
            ->paginate(10);

        $totalStaff = User::where('role', User::ROLE_STAFF)->count();
        $totalAssignedTasks = Maintenance::whereNotNull('assigned_to')->count();
        $activeAssignedTasks = Maintenance::whereNotNull('assigned_to')
            ->whereIn('status', ['Pending', 'In Progress'])
            ->count();

        return view('admin.staff.index', compact(
            'staffMembers',
            'totalStaff',
            'totalAssignedTasks',
            'activeAssignedTasks'
        ));
    }

    /**
     * Create a new Staff / Gardener account from the Admin Panel.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ]);

        $staff = new User();
        $staff->name = trim($validated['name']);
        $staff->email = Str::lower(trim($validated['email']));
        $staff->password = Hash::make($validated['password']);
        // Force staff role explicitly rather than accepting role from client input
        $staff->role = User::ROLE_STAFF;
        $staff->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Staff account created for {$staff->name}. They can now log in at /login.");
    }

    /**
     * Remove a Staff / Gardener account safely (maintenances.assigned_to cascades to null).
     */
    public function destroy(User $staff): RedirectResponse
    {
        abort_unless($staff->isStaff(), 403, 'Only staff accounts can be removed from this section.');

        $staffName = $staff->name;
        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Staff account '{$staffName}' removed. Any linked tasks were preserved and set to unassigned.");
    }
}
