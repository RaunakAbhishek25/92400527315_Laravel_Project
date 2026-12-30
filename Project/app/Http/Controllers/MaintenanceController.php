<?php

namespace App\Http\Controllers;

use App\Models\Garden;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of all maintenance schedules and tasks.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Maintenance::class);

        $gardens = Garden::all();
        $staffUsers = User::where('role', User::ROLE_STAFF)->orderBy('name')->get();
        $tasks = Maintenance::with(['garden', 'assignedStaff'])->latest()->get();

        $totalCount = $tasks->count();
        $pendingCount = $tasks->where('status', 'Pending')->count();
        $inProgressCount = $tasks->where('status', 'In Progress')->count();
        $completedCount = $tasks->where('status', 'Completed')->count();

        return view('maintenance.index', compact(
            'gardens',
            'staffUsers',
            'tasks',
            'totalCount',
            'pendingCount',
            'inProgressCount',
            'completedCount'
        ));
    }

    /**
     * Store a newly created maintenance schedule in MySQL.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Maintenance::class);

        $validated = $request->validate([
            'garden_id' => ['required', 'integer', 'exists:gardens,id'],
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_STAFF),
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:High,Medium,Low'],
            'status' => ['required', 'in:Pending,In Progress,Completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Maintenance::create($validated);

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance task "' . $validated['title'] . '" was scheduled successfully!');
    }

    /**
     * Update task status with strict validation and authorization.
     */
    public function updateStatus(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $this->authorize('update', $maintenance);

        $validated = $request->validate([
            'status' => ['required', 'in:Pending,In Progress,Completed'],
        ]);

        $maintenance->update(['status' => $validated['status']]);

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Task "' . $maintenance->title . '" marked as ' . $validated['status'] . '!');
    }

    /**
     * Remove the specified maintenance schedule from MySQL.
     */
    public function destroy(Maintenance $maintenance): RedirectResponse
    {
        $this->authorize('delete', $maintenance);

        $taskTitle = $maintenance->title;
        $maintenance->delete();

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance schedule "' . $taskTitle . '" was removed.');
    }
}
