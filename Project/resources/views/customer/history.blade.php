@extends('layouts.app')

@section('title', 'Booking History')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Booking History</h3>
        <p class="text-muted mb-0">Archive of your completed, cancelled, and rejected service bookings.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-success rounded-3 px-3">
            <i class="bi bi-calendar-check me-1"></i> Active Bookings
        </a>
        <a href="{{ route('services.show', 'plant-care') }}" class="btn btn-success rounded-3 px-3">
            <i class="bi bi-calendar-plus me-1"></i> Book Again
        </a>
    </div>
</div>

<!-- History Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Completed Visits</div>
                    <div class="fs-3 fw-bold text-success mt-1">{{ $summary['completed'] }}</div>
                </div>
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-check2-circle fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Cancelled / Rejected</div>
                    <div class="fs-3 fw-bold text-danger mt-1">{{ $summary['cancelled'] }}</div>
                </div>
                <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-x-circle fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Completed Spend</div>
                    <div class="fs-3 fw-bold text-dark mt-1">&#8377;{{ number_format($summary['total_spent'], 2) }}</div>
                </div>
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                    <i class="bi bi-currency-rupee fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
    <div class="card-body py-2 px-3 d-flex flex-wrap gap-2">
        <a href="{{ route('customer.history') }}" class="btn btn-sm {{ !request('status') ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3">All History</a>
        @foreach(['Completed', 'Cancelled', 'Rejected'] as $pastStatus)
            <a href="{{ route('customer.history', ['status' => $pastStatus]) }}" class="btn btn-sm {{ request('status') === $pastStatus ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3">
                {{ $pastStatus }}
            </a>
        @endforeach
    </div>
</div>

<!-- History Table -->
<div class="card border-0 shadow-sm" style="border-radius: 18px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Ref #</th>
                    <th>Services</th>
                    <th>Garden Size</th>
                    <th>Service Date</th>
                    <th>Final Amount</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historyBookings as $booking)
                    <tr>
                        <td class="ps-4 fw-semibold">#BK-{{ $booking->id }}</td>
                        <td>{{ $booking->service_summary }}</td>
                        <td>{{ $booking->formatted_garden_size }}</td>
                        <td>{{ optional($booking->preferred_date)->format('M d, Y') }}</td>
                        <td>{{ $booking->formatted_total_amount }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 {{ $booking->status_pill_class }}">
                                {{ $booking->status_label }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('customer.bookings.show', $booking) }}" class="btn btn-sm btn-outline-success rounded-3">View Summary</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 opacity-50 d-block mb-2"></i>
                            No completed, cancelled, or rejected bookings in your history yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($historyBookings->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $historyBookings->links() }}
        </div>
    @endif
</div>
@endsection
