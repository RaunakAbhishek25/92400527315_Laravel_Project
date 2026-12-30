<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    /**
     * Display maintenance tasks assigned strictly to the logged-in staff member.
     */
    public function tasks(Request $request)
    {
        $user = Auth::user();
        $query = Maintenance::with('garden')
            ->where('assigned_to', $user->id)
            ->orderByRaw("CASE status WHEN 'Pending' THEN 1 WHEN 'In Progress' THEN 2 WHEN 'Completed' THEN 3 ELSE 4 END")
            ->orderBy('due_date');

        if ($request->filled('status') && in_array($request->status, ['Pending', 'In Progress', 'Completed'], true)) {
            $query->where('status', $request->status);
        }

        $tasks = $query->paginate(10)->withQueryString();

        $counts = [
            'total' => Maintenance::where('assigned_to', $user->id)->count(),
            'pending' => Maintenance::where('assigned_to', $user->id)->where('status', 'Pending')->count(),
            'in_progress' => Maintenance::where('assigned_to', $user->id)->where('status', 'In Progress')->count(),
            'completed' => Maintenance::where('assigned_to', $user->id)->where('status', 'Completed')->count(),
        ];

        return view('staff.tasks', compact('user', 'tasks', 'counts'));
    }

    /**
     * Update the status of a maintenance task assigned to the authenticated staff member.
     */
    public function updateTaskStatus(Request $request, Maintenance $maintenance)
    {
        $this->authorize('update', $maintenance);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,In Progress,Completed'],
        ]);

        $maintenance->update(['status' => $validated['status']]);

        return back()->with('success', 'Task status updated successfully.');
    }
}
