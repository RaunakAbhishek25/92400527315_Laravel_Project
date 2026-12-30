@extends('layouts.app')

@section('title', 'Booking #BK-' . $booking->id)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Booking #BK-{{ $booking->id }}</h3>
        <p class="text-muted mb-0">Submitted on {{ $booking->created_at->format('M d, Y h:i A') }}</p>
    </div>
    <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Back to My Bookings
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 18px;">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0">Selected Services</h5>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Service</th>
                            <th class="text-end pe-4">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($booking->services as $service)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $service->name }}</td>
                                <td class="text-end pe-4">
                                    @if($service->pivot && $service->pivot->is_price_on_inspection)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Price on Inspection</span>
                                    @elseif($service->pivot && !is_null($service->pivot->price))
                                        &#8377;{{ number_format((float) $service->pivot->price, 2) }}
                                    @else
                                        <span class="text-muted">Inspection</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="ps-4">{{ $booking->service_name }}</td>
                                <td class="text-end pe-4">
                                    {{ !is_null($booking->total_amount) ? '₹' . number_format((float) $booking->total_amount, 2) : 'Inspection' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 18px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Appointment Summary</h5>
                <div class="mb-2">
                    <small class="text-muted d-block mb-1">Status</small>
                    <span class="badge rounded-pill px-3 py-1 {{ $booking->status_pill_class }}">{{ $booking->status_label }}</span>
                </div>
                <div class="mb-2"><small class="text-muted d-block">Garden Size</small><strong>{{ $booking->formatted_garden_size }}</strong></div>
                <div class="mb-2"><small class="text-muted d-block">Preferred Date</small><strong>{{ optional($booking->preferred_date)->format('M d, Y') }}</strong></div>
                <div class="mb-2"><small class="text-muted d-block">Address</small><span>{{ $booking->address }}</span></div>
                @if($booking->special_instructions)
                    <div class="mb-2"><small class="text-muted d-block">Special Instructions</small><span>{{ $booking->special_instructions }}</span></div>
                @endif
                @if($booking->admin_notes)
                    <div class="mb-2"><small class="text-muted d-block">Update from GardenCare</small><span class="text-success fw-medium">{{ $booking->admin_notes }}</span></div>
                @endif
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Total Amount</span>
                    <span class="fs-5 fw-bold text-success">
                        {{ $booking->formatted_total_amount }}
                    </span>
                </div>

                @if($booking->hasCancellationRequest())
                    <div class="alert alert-warning border-0 small rounded-3 mb-0">
                        <div class="fw-bold mb-1"><i class="bi bi-hourglass-split me-1"></i> Cancellation Requested</div>
                        <div>Submitted: {{ $booking->cancellation_requested_at->format('M d, Y h:i A') }}</div>
                        @if($booking->cancellation_reason)
                            <div class="mt-1"><strong>Reason:</strong> {{ $booking->cancellation_reason }}</div>
                        @endif
                    </div>
                @elseif($booking->canRequestCancellation())
                    <hr>
                    <h6 class="fw-bold text-danger small mb-2">Need to Cancel?</h6>
                    <form action="{{ route('customer.bookings.cancelRequest', $booking) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <textarea name="cancellation_reason" rows="2" class="form-control form-control-sm @error('cancellation_reason') is-invalid @enderror" minlength="5" maxlength="500" placeholder="Reason for cancellation request..." required></textarea>
                            @error('cancellation_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                            <i class="bi bi-x-circle me-1"></i> Request Cancellation
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
