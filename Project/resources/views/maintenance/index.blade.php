@extends('layouts.app')

@section('title', 'Maintenance Schedule – GardenCare')

@section('content')
<!-- Page Header -->
<div class="card-saas p-0 mb-4">
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 36px; height: 36px; font-size: 1rem; background-color: #2e7d4c;">
                <i class="bi bi-wrench-adjustable text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Garden Maintenance Schedule</h5>
                <small class="text-muted">Schedule, track, and monitor botanical care operations across all properties</small>
            </div>
        </div>
        <button type="button" class="btn btn-saas-green" data-bs-toggle="modal" data-bs-target="#newMaintenanceModal">
            <i class="bi bi-plus-lg"></i> Schedule Task
        </button>
    </div>
</div>

<!-- Maintenance Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-wrench-orange">
                <i class="bi bi-card-checklist"></i>
            </div>
            <div>
                <div class="stat-clean-label">Total Schedules</div>
                <div class="stat-clean-number">{{ $totalCount ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-leaf-green">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-clean-label">Pending Review</div>
                <div class="stat-clean-number">{{ $pendingCount ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-plant-blue">
                <i class="bi bi-gear-wide-connected"></i>
            </div>
            <div>
                <div class="stat-clean-label">In Progress</div>
                <div class="stat-clean-number">{{ $inProgressCount ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-check-purple">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-clean-label">Completed Tasks</div>
                <div class="stat-clean-number">{{ $completedCount ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Tasks Table -->
<div class="card-saas p-0 overflow-hidden">
    <div class="p-3 px-4 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-list-task text-success"></i> Active Care &amp; Maintenance Logs
        </div>
        <div>
            <span class="badge bg-white text-dark border px-3 py-2">
                <i class="bi bi-database me-1 text-primary"></i> Linked to {{ $gardens->count() }} Registered {{ Str::plural('Garden', $gardens->count()) }}
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-saas align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 45px;" class="ps-4">#</th>
                    <th>Maintenance Task</th>
                    <th>Target Garden</th>
                    <th>Assigned Staff</th>
                    <th>Category</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $index => $task)
                    <tr>
                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">
                                {{ $task->title }}
                                @if($task->booking_id)
                                    <a href="{{ route('bookings.show', $task->booking_id) }}" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none ms-1" style="font-size: 0.7rem;">#BK-{{ $task->booking_id }}</a>
                                @endif
                            </div>
                            @if($task->notes)
                                <small class="text-muted">{{ Str::limit($task->notes, 60) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold" style="color: var(--primary-green);">
                                {{ $task->garden->name ?? 'Garden Property' }}
                            </span>
                        </td>
                        <td>
                            @if($task->assignedStaff)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $task->assignedStaff->name }}</span>
                            @else
                                <span class="text-muted small">Unassigned</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $task->category }}</span>
                        </td>
                        <td class="text-secondary">
                            {{ $task->due_date ? $task->due_date->format('M d, Y') : 'Ongoing' }}
                        </td>
                        <td>
                            <span class="badge {{ $task->priority_badge_class }}">{{ $task->priority }}</span>
                        </td>
                        <td>
                            @if($task->status === 'Completed')
                                <span class="status-pill-active">Completed</span>
                            @elseif($task->status === 'In Progress')
                                <span class="status-pill-active" style="color: #0284c7;">In Progress</span>
                            @else
                                <span class="status-pill-inactive">Pending</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center">
                                @if($task->status !== 'Completed')
                                    <form action="{{ route('maintenance.updateStatus', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Completed">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('maintenance.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this maintenance schedule?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Schedule">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-5 text-center text-muted">
                            <i class="bi bi-calendar-check fs-1 text-muted opacity-50 mb-2"></i>
                            <h6 class="fw-bold text-dark mt-2">No Maintenance Schedules Logged</h6>
                            <p class="small text-muted mb-3">Keep your gardens healthy by scheduling pruning, watering, or fertilizer checks.</p>
                            <button type="button" class="btn btn-saas-green btn-sm" data-bs-toggle="modal" data-bs-target="#newMaintenanceModal">
                                <i class="bi bi-plus-lg"></i> Schedule First Task
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tasks->count() > 0)
        <div class="p-3 px-4 border-top text-muted small d-flex justify-content-between align-items-center">
            <span>Showing {{ $tasks->count() }} active maintenance records</span>
            <span>All tasks stored in MySQL database</span>
        </div>
    @endif
</div>

<!-- Modal: Schedule New Task -->
<div class="modal fade" id="newMaintenanceModal" tabindex="-1" aria-labelledby="taskModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <form action="{{ route('maintenance.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" id="taskModalTitle">
                        <i class="bi bi-calendar-plus text-success me-1"></i> Schedule Maintenance Task
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Task Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="e.g. Drip Irrigation &amp; Sprinkler Check" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Target Garden <span class="text-danger">*</span></label>
                        <select name="garden_id" class="form-select @error('garden_id') is-invalid @enderror" required>
                            <option value="">-- Select Target Garden --</option>
                            @foreach($gardens as $g)
                                <option value="{{ $g->id }}" {{ old('garden_id') == $g->id ? 'selected' : '' }}>{{ $g->name }} ({{ $g->location }})</option>
                            @endforeach
                        </select>
                        @error('garden_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assign Staff / Gardener</label>
                        <select name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                            <option value="">-- Unassigned --</option>
                            @foreach(($staffUsers ?? collect()) as $staff)
                                <option value="{{ $staff->id }}" {{ old('assigned_to') == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ $staff->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(($staffUsers ?? collect())->isEmpty())
                            <small class="text-muted d-block mt-1">
                                No staff members yet. <a href="{{ route('admin.staff.index') }}" class="text-success fw-semibold">Add Staff</a>
                            </small>
                        @endif
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="Watering" {{ old('category') == 'Watering' ? 'selected' : '' }}>Watering</option>
                                <option value="Pruning" {{ old('category') == 'Pruning' ? 'selected' : '' }}>Pruning</option>
                                <option value="Fertilizing" {{ old('category') == 'Fertilizing' ? 'selected' : '' }}>Fertilizing</option>
                                <option value="Lawn Care" {{ old('category') == 'Lawn Care' ? 'selected' : '' }}>Lawn Care</option>
                                <option value="Cleaning" {{ old('category') == 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
                                <option value="Soil Care" {{ old('category') == 'Soil Care' ? 'selected' : '' }}>Soil Care</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Priority <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                                <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Medium" {{ old('priority', 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Due Date</label>
                            <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}">
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Initial Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="Pending" {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Notes / Instructions</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" placeholder="Detail any equipment, chemicals, or specific flower beds...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-saas-green px-4">
                        Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var modalEl = document.getElementById('newMaintenanceModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            var myModal = new bootstrap.Modal(modalEl);
            myModal.show();
        }
    });
</script>
@endif
@endsection
