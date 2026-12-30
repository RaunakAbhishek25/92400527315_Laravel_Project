@extends('layouts.app')

@section('title', 'Customer Profile')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">My Customer Profile</h3>
        <p class="text-muted mb-0">Update your personal contact information and manage your account password.</p>
    </div>
    <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
    </a>
</div>

<div class="row g-4">
    <!-- Personal Information Form -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 18px;">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-gear text-success me-2"></i>Profile Information</h5>
                <small class="text-muted">Saved details are automatically pre-filled on your new service bookings.</small>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="profileName">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="profileName" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="profileEmail">Email Address</label>
                        <input type="email" id="profileEmail" value="{{ $user->email }}" class="form-control bg-light" readonly disabled>
                        <small class="text-muted">Registered account email (used for login and password recovery).</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="profilePhone">Phone / WhatsApp Number</label>
                        <input type="tel" id="profilePhone" name="phone" value="{{ old('phone', $user->phone) }}"
                               placeholder="e.g. +91 98765 43210"
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold" for="profileAddress">Default Garden Address</label>
                        <textarea id="profileAddress" name="address" rows="3"
                                  placeholder="Enter your garden or property address"
                                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-saas-green px-4">
                        <i class="bi bi-check2-circle me-1"></i> Save Profile Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Form -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 18px;">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock text-success me-2"></i>Change Password</h5>
                <small class="text-muted">Use at least 8 characters with uppercase, lowercase, and a number.</small>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('customer.profile.password') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="currentPassword">Current Password <span class="text-danger">*</span></label>
                        <input type="password" id="currentPassword" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               autocomplete="current-password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="newPassword">New Password <span class="text-danger">*</span></label>
                        <input type="password" id="newPassword" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="new-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold" for="confirmPassword">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" id="confirmPassword" name="password_confirmation"
                               class="form-control" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-outline-success w-100 fw-semibold">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
