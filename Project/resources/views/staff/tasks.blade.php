@extends('layouts.app')

@section('title', 'Assigned Maintenance Tasks')

@section('content')
<div class="mb-4">
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 18px; background: linear-gradient(135deg, #103220 0%, #1d4e34 100%); color: #fff;">
        <div class="card-body p-4">
            <span class="badge bg-success-subtle text-success mb-2 px-3 py-1 rounded-pill">Staff / Gardener Portal</span>
            <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Assigned Maintenance Tasks</h2>
            <p class="mb-0 opacity-75">Hello {{ $user->name }} — manage and update only the garden maintenance tasks assigned to you.</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-3 border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Assigned Tasks</div>
                <div class="fs-3 fw-bold">{{ $counts['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Pending</div>
                <div class="fs-3 fw-bold text-warning-emphasis">{{ $counts['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body">
                <div class="text-muted small fw-semibold">In Progress</div>
                <div class="fs-3 fw-bold text-info-emphasis">{{ $counts['in_progress'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Completed</div>
                <div class="fs-3 fw-bold text-success">{{ $counts['completed'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 18px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">My Task Schedule</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('staff.tasks.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill">All</a>
            @foreach(['Pending', 'In Progress', 'Completed'] as $st)
                <a href="{{ route('staff.tasks.index', ['status' => $st]) }}" class="btn btn-sm {{ request('status') === $st ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill">{{ $st }}</a>
            @endforeach
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Task</th>
                    <th>Garden</th>
                    <th>Category</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Update Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">
                                {{ $task->title }}
                                @if($task->booking_id)
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1" style="font-size: 0.7rem;">#BK-{{ $task->booking_id }}</span>
                                @endif
                            </div>
                            @if($task->notes)
                                <small class="text-muted">{{ $task->notes }}</small>
                            @endif
                        </td>
                        <td>{{ $task->garden->name ?? 'N/A' }}</td>
                        <td>{{ $task->category }}</td>
                        <td>{{ optional($task->due_date)->format('M d, Y') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $task->priority }}</span></td>
                        <td><span class="badge bg-success-subtle text-success">{{ $task->status }}</span></td>
                        <td class="text-end pe-4">
                            <form action="{{ route('staff.tasks.updateStatus', $task) }}" method="POST" class="d-inline-flex gap-2 align-items-center">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                    @foreach(['Pending', 'In Progress', 'Completed'] as $statusOpt)
                                        <option value="{{ $statusOpt }}" {{ $task->status === $statusOpt ? 'selected' : '' }}>{{ $statusOpt }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No maintenance tasks are currently assigned to your account.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tasks->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
