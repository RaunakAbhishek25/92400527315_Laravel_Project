@extends('layouts.app')

@section('title', 'Staff & Gardeners')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Staff &amp; Gardeners</h3>
        <p class="text-muted mb-0">Create field staff accounts and assign them to garden maintenance tasks.</p>
    </div>
    <button type="button" class="btn btn-saas-green px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#newStaffModal">
        <i class="bi bi-person-plus-fill me-1"></i> Add Staff Member
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Summary Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Staff</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $totalStaff }}</div>
                </div>
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-people-fill fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Assigned Tasks (All)</div>
                    <div class="fs-3 fw-bold text-primary mt-1">{{ $totalAssignedTasks }}</div>
                </div>
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-list-check fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Active Assigned Tasks</div>
                    <div class="fs-3 fw-bold text-warning-emphasis mt-1">{{ $activeAssignedTasks }}</div>
                </div>
                <div class="rounded-circle bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-clock-history fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Staff Table Card -->
<div class="card border-0 shadow-sm" style="border-radius: 18px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-bold mb-0 text-dark">Registered Field Staff / Gardeners</h5>
            <small class="text-muted">Staff log in via the standard /login portal and only see tasks assigned to them.</small>
        </div>
        <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-outline-success rounded-3">
            <i class="bi bi-wrench-adjustable me-1"></i> Assign Tasks
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Staff Name</th>
                    <th>Email Address</th>
                    <th>Assigned Tasks</th>
                    <th>Active Tasks</th>
                    <th>Joined</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffMembers as $index => $staff)
                    <tr>
                        <td class="ps-4 text-muted">{{ $staffMembers->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                                    {{ strtoupper(substr($staff->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $staff->name }}</div>
                                    <span class="badge bg-success-subtle text-success" style="font-size: 0.7rem;">Staff / Gardener</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $staff->email }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $staff->assigned_maintenances_count }} Total</span>
                        </td>
                        <td>
                            @if($staff->pending_tasks_count > 0)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $staff->pending_tasks_count }} Pending / Active</span>
                            @else
                                <span class="text-muted small">0 Active</span>
                            @endif
                        </td>
                        <td class="text-secondary small">{{ optional($staff->created_at)->format('M d, Y') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove staff member {{ $staff->name }}? Existing tasks will remain unassigned.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Staff">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center text-muted">
                            <i class="bi bi-people fs-1 opacity-50 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark">No Staff Accounts Yet</h6>
                            <p class="small mb-3">Add your first gardener or field technician so you can assign maintenance tasks.</p>
                            <button type="button" class="btn btn-saas-green btn-sm" data-bs-toggle="modal" data-bs-target="#newStaffModal">
                                <i class="bi bi-person-plus me-1"></i> Add First Staff Member
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($staffMembers->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $staffMembers->links() }}
        </div>
    @endif
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="newStaffModal" tabindex="-1" aria-labelledby="newStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="newStaffModalLabel">
                    <i class="bi bi-person-plus-fill text-success me-2"></i> Add Staff / Gardener
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.staff.store') }}" method="POST">
                @csrf
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Ramesh Kumar" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="e.g. ramesh.staff@gardencare.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 chars (upper, lower, number)" autocomplete="new-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-saas-green px-4">
                        <i class="bi bi-check2-circle me-1"></i> Create Staff Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
