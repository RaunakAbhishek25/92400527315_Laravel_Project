@extends('layouts.app')

@section('title', 'Booking #BK-' . $booking->id . ' Details – GardenCare')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card-saas p-0 mb-4">
    <div class="card-saas-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 38px; height: 38px; font-size: 1.1rem; background-color: #276943;">
                <i class="bi bi-calendar2-check text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-dark">Booking Reference #BK-{{ $booking->id }}</h5>
                <small class="text-muted">Submitted {{ $booking->created_at ? $booking->created_at->format('M d, Y h:i A') : 'N/A' }}</small>
            </div>
        </div>
        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to All Bookings
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-saas p-4 h-100">
            <h6 class="fw-bold text-dark mb-3">
                <i class="bi bi-person-circle text-success me-1"></i> Customer &amp; Property Details
            </h6>
            <table class="table table-sm table-borderless small mb-3">
                <tr>
                    <td class="text-muted" style="width: 140px;">Customer Name:</td>
                    <td class="fw-bold text-dark">{{ $booking->customer_name }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Phone Number:</td>
                    <td class="fw-bold font-monospace">{{ $booking->phone_number }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Property Address:</td>
                    <td class="text-dark">{{ $booking->address }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Garden Size:</td>
                    <td class="fw-bold text-success">{{ $booking->formatted_garden_size }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Preferred Date:</td>
                    <td class="fw-bold text-dark">{{ $booking->preferred_date ? $booking->preferred_date->format('M d, Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Status:</td>
                    <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">{{ $booking->status_label }}</span></td>
                </tr>
            </table>

            <div class="p-3 bg-light rounded-3 border mb-3">
                <strong class="d-block small text-dark mb-1">Special Instructions</strong>
                <p class="small text-muted mb-0">{{ $booking->special_instructions ?: 'None provided.' }}</p>
            </div>

            @if($booking->hasCancellationRequest())
                <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="small text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Customer Requested Cancellation</strong>
                    </div>
                    <p class="small text-dark mb-2">{{ $booking->cancellation_reason }}</p>
                    <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="Cancelled">
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-check2 me-1"></i> Approve Cancellation
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-saas p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-list-check text-success me-1"></i> Selected Services &amp; Quotation
                </h6>
                @if($booking->isPendingInspection())
                    <span class="badge bg-warning text-dark">Awaiting Inspection Quote</span>
                @elseif($booking->quotation_status === \App\Models\Booking::QUOTE_QUOTED)
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Custom Quote Confirmed</span>
                @endif
            </div>

            <form action="{{ route('bookings.updateQuotation', $booking) }}" method="POST" class="d-flex flex-column flex-grow-1">
                @csrf
                @method('PATCH')

                <div class="border rounded-3 overflow-hidden mb-4">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Service Name</th>
                                <th class="text-end pe-3" style="width: 175px;">Quoted Price (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($booking->services->isNotEmpty())
                                @foreach($booking->services as $svc)
                                    @php
                                        $isInspection = $svc->pivot && $svc->pivot->is_price_on_inspection;
                                        $pivotPrice = $svc->pivot ? (float) $svc->pivot->price : (float) $svc->price;
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-medium text-dark">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i> {{ $svc->name }}
                                            @if($isInspection)
                                                <span class="badge bg-warning bg-opacity-25 text-dark ms-1" style="font-size: 0.7rem;">On Inspection</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light text-muted">₹</span>
                                                <input type="number" step="0.01" min="0"
                                                       name="service_prices[{{ $svc->id }}]"
                                                       value="{{ $isInspection ? '' : $pivotPrice }}"
                                                       placeholder="Quote ₹"
                                                       class="form-control text-end fw-semibold js-show-svc-price">
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="ps-3 fw-medium text-dark">{{ $booking->service_name }}</td>
                                    <td class="text-end pe-3 fw-semibold">{{ $booking->formatted_total_amount }}</td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th class="ps-3">
                                    Total Booking Amount
                                    @if($booking->isPendingInspection())
                                        <small class="d-block fw-normal text-muted">Price on Inspection</small>
                                    @endif
                                </th>
                                <th class="text-end pe-3">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white fw-bold text-success">₹</span>
                                        <input type="number" step="0.01" min="0" name="total_amount" id="showTotalAmountInput"
                                               value="{{ $booking->isPendingInspection() ? '' : $booking->calculated_total_amount }}"
                                               placeholder="Enter quote"
                                               class="form-control text-end fw-bold text-success">
                                    </div>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-3 bg-light border rounded-3 mt-auto">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-pencil-square text-primary me-1"></i> Confirm Quotation &amp; Manage Booking Status
                    </h6>
                    <div class="row g-2">
                        <div class="col-sm-5">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Accepted" {{ $booking->status === 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="in_progress" {{ in_array($booking->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']) ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $booking->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Cancelled" {{ $booking->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="Rejected" {{ $booking->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label small fw-semibold">Admin Notes</label>
                            <input type="text" name="admin_notes" class="form-control form-control-sm" value="{{ $booking->admin_notes }}" placeholder="Internal notes or quotation details...">
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-saas-green btn-sm w-100">
                                <i class="bi bi-check2-circle me-1"></i> Confirm Quote &amp; Save Booking
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.js-show-svc-price').forEach(inp => {
        inp.addEventListener('input', function () {
            let sum = 0;
            let anyFilled = false;
            document.querySelectorAll('.js-show-svc-price').forEach(el => {
                if (el.value !== '') {
                    anyFilled = true;
                    sum += parseFloat(el.value || '0');
                }
            });
            if (anyFilled) {
                document.getElementById('showTotalAmountInput').value = Math.round(sum * 100) / 100;
            }
        });
    });
</script>

<!-- Schedule & Assign Maintenance Task to Staff -->
<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="card-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-calendar2-plus text-success me-1"></i> Schedule &amp; Assign Task to Staff
                    </h6>
                    <small class="text-muted">Create a Maintenance Task from this booking so your assigned Staff sees it.</small>
                </div>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-people me-1"></i> Manage Staff
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(($staffUsers ?? collect())->isEmpty())
                <div class="alert alert-warning border-0 small rounded-3">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    No Staff / Gardener accounts exist yet.
                    <a href="{{ route('admin.staff.index') }}" class="fw-bold text-dark text-decoration-underline ms-1">Add a Staff Member first</a>.
                </div>
            @endif

            <form action="{{ route('bookings.scheduleTask', $booking) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Task Title <span class="text-danger">*</span></label>
                    <input type="text" name="title"
                           value="{{ old('title', '#BK-' . $booking->id . ': ' . $booking->service_summary) }}"
                           class="form-control form-control-sm @error('title') is-invalid @enderror"
                           required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Target Garden <span class="text-danger">*</span></label>
                        <select name="garden_id" class="form-select form-select-sm @error('garden_id') is-invalid @enderror" required>
                            <option value="">-- Select Garden --</option>
                            @foreach(($gardens ?? collect()) as $g)
                                <option value="{{ $g->id }}" {{ old('garden_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->name }} ({{ $g->location }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Assign Staff / Gardener <span class="text-danger">*</span></label>
                        <select name="assigned_to" class="form-select form-select-sm @error('assigned_to') is-invalid @enderror" required>
                            <option value="">-- Select Staff Member --</option>
                            @foreach(($staffUsers ?? collect()) as $staff)
                                <option value="{{ $staff->id }}" {{ old('assigned_to') == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ $staff->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="Watering" {{ stripos($booking->service_summary, 'Watering') !== false ? 'selected' : '' }}>Watering</option>
                            <option value="Pruning" {{ stripos($booking->service_summary, 'Pruning') !== false ? 'selected' : '' }}>Pruning</option>
                            <option value="Fertilizing" {{ stripos($booking->service_summary, 'Plant') !== false || stripos($booking->service_summary, 'Seasonal') !== false ? 'selected' : '' }}>Fertilizing</option>
                            <option value="Lawn Care" {{ stripos($booking->service_summary, 'Lawn') !== false ? 'selected' : '' }}>Lawn Care</option>
                            <option value="Cleaning" {{ stripos($booking->service_summary, 'Cleaning') !== false ? 'selected' : '' }}>Cleaning</option>
                            <option value="Soil Care">Soil Care</option>
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Due Date</label>
                        <input type="date" name="due_date"
                               value="{{ old('due_date', optional($booking->preferred_date)->format('Y-m-d')) }}"
                               class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold">Priority <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select form-select-sm" required>
                            <option value="High">High</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Booking Status After Assignment</label>
                    <select name="update_booking_status" class="form-select form-select-sm">
                        <option value="in_progress" selected>Mark Booking as In Progress</option>
                        <option value="Accepted">Mark Booking as Accepted</option>
                        <option value="keep">Keep Current Status ({{ $booking->status_label }})</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Work Notes &amp; Customer Location</label>
                    <textarea name="notes" rows="2" class="form-control form-control-sm">{{ old('notes', "Booking #BK-{$booking->id} | Customer: {$booking->customer_name} ({$booking->phone_number}) | Address: {$booking->address}" . ($booking->special_instructions ? " | Notes: {$booking->special_instructions}" : '')) }}</textarea>
                </div>

                <button type="submit" class="btn btn-saas-green btn-sm w-100" {{ ($staffUsers ?? collect())->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi bi-send-check me-1"></i> Schedule &amp; Assign Task to Staff
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-saas p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-list-task text-success me-1"></i> Scheduled Staff Tasks ({{ $booking->maintenances->count() }})
                </h6>
                <a href="{{ route('maintenance.index') }}" class="small text-success fw-semibold text-decoration-none">
                    View Maintenance Log <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($booking->maintenances->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-calendar2-x fs-1 opacity-50 d-block mb-2"></i>
                    <p class="small mb-0">No staff tasks have been scheduled from this booking yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Task / Garden</th>
                                <th>Assigned Staff</th>
                                <th>Due</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->maintenances as $task)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark small">{{ $task->title }}</div>
                                        <small class="text-muted">{{ $task->garden->name ?? 'Garden' }}</small>
                                    </td>
                                    <td>
                                        @if($task->assignedStaff)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $task->assignedStaff->name }}</span>
                                        @else
                                            <span class="text-muted small">Unassigned</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ optional($task->due_date)->format('M d') ?? 'TBD' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $task->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
