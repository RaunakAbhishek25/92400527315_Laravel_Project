@extends('layouts.app')

@section('title', 'Customer Portal')

@section('content')
<div class="mb-4">
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 18px; background: linear-gradient(135deg, #103220 0%, #1d4e34 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-success-subtle text-success mb-2 px-3 py-1 rounded-pill">Customer Portal</span>
                <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Welcome, {{ $user->name }}</h2>
                <p class="mb-0 opacity-75">View your garden service bookings, check quotation updates, and schedule new visits.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('services.show', 'plant-care') }}" class="btn btn-light text-success fw-semibold px-3 rounded-3">
                    <i class="bi bi-calendar-plus me-1"></i> Book Service
                </a>
                <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-light fw-semibold px-3 rounded-3">
                    My Bookings
                </a>
                <a href="{{ route('customer.history') }}" class="btn btn-outline-light fw-semibold px-3 rounded-3">
                    Booking History
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Booking Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Bookings</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total'] }}</div>
                </div>
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-calendar-check fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Pending Review</div>
                    <div class="fs-3 fw-bold text-warning-emphasis mt-1">{{ $stats['pending'] }}</div>
                </div>
                <div class="rounded-circle bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-hourglass-split fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Active / Accepted</div>
                    <div class="fs-3 fw-bold text-info-emphasis mt-1">{{ $stats['active'] }}</div>
                </div>
                <div class="rounded-circle bg-info-subtle text-info-emphasis d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-gear-wide-connected fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Completed</div>
                    <div class="fs-3 fw-bold text-success mt-1">{{ $stats['completed'] }}</div>
                </div>
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Customer Bookings -->
<div class="card border-0 shadow-sm" style="border-radius: 18px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-bold mb-0 text-dark">Your Recent Bookings</h5>
            <small class="text-muted">Only bookings linked to your account are visible here.</small>
        </div>
        <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-outline-success rounded-3">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Ref #</th>
                    <th>Services</th>
                    <th>Garden Size</th>
                    <th>Preferred Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $booking)
                    <tr>
                        <td class="ps-4 fw-semibold">#BK-{{ $booking->id }}</td>
                        <td>{{ $booking->service_summary }}</td>
                        <td>{{ $booking->formatted_garden_size }}</td>
                        <td>{{ optional($booking->preferred_date)->format('M d, Y') }}</td>
                        <td>
                            @if($booking->isPendingInspection())
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Inspection Quote</span>
                            @else
                                {{ $booking->formatted_total_amount }}
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 {{ $booking->status_pill_class }}">
                                {{ $booking->status_label }}
                            </span>
                            @if($booking->hasCancellationRequest())
                                <small class="text-danger d-block fw-semibold mt-1" style="font-size: 0.7rem;">Cancel Requested</small>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-sm btn-outline-success rounded-3">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            You have not submitted any bookings while signed in yet.
                            <a href="{{ route('services.show', 'plant-care') }}" class="text-success fw-semibold ms-1">Book your first service</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
