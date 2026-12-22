<?php $__env->startSection('title', 'Customer Bookings – GardenCare'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .badge-booking-pending {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-accepted {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-inprogress,
    .badge-booking-pickedup {
        background-color: #ede9fe;
        color: #6d28d9;
        border: 1px solid #ddd6fe;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-completed {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-rejected {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .status-tab-pill {
        padding: 0.45rem 0.95rem;
        border-radius: 24px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        color: #4b6354;
        background-color: #ffffff;
        border: 1px solid #e3ece6;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .status-tab-pill:hover {
        background-color: #f0f7f2;
        color: var(--forest-primary);
    }
    .status-tab-pill.active {
        background-color: #276943;
        color: #ffffff;
        border-color: #276943;
    }
    .status-tab-pill.active .badge-count {
        background-color: rgba(255,255,255,0.25);
        color: #ffffff;
    }
    .badge-count {
        background-color: #f1f5f3;
        color: #276943;
        padding: 0.15rem 0.45rem;
        border-radius: 12px;
        font-size: 0.72rem;
    }

    /* Equal-sized 6-Card Stat Grid for Bookings (Identical Dimensions & Proportions) */
    .bookings-stat-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 0.85rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 1399.98px) {
        .bookings-stat-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.85rem;
        }
    }

    @media (max-width: 767.98px) {
        .bookings-stat-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .bookings-stat-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
    }

    .booking-stat-card {
        background: #ffffff;
        border: 1px solid #e3ebe5;
        border-radius: 14px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        height: 100%;
        min-height: 86px;
        box-sizing: border-box;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .booking-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .booking-stat-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        min-height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.25rem;
    }

    .booking-stat-info {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .booking-stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #4b6152;
        margin-bottom: 0.15rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }

    .booking-stat-number {
        font-size: 1.6rem;
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.3px;
    }

    .icon-danger-red {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .text-purple-custom {
        color: #7c3aed;
    }
</style>

<!-- Flash Messages -->
<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="fw-medium"><?php echo e(session('success')); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div class="fw-medium"><?php echo e(session('error')); ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Page Header Card -->
<div class="card-saas p-0 mb-4">
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 38px; height: 38px; font-size: 1.1rem; background-color: #276943;">
                <i class="bi bi-calendar2-check text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-dark">Customer Service Bookings</h5>
                <small class="text-muted">Review, verify, and track inbound maintenance requests submitted by clients</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?php echo e(route('pricing.index')); ?>" class="btn btn-sm btn-saas-green">
                <i class="bi bi-currency-rupee me-1"></i> Manage Service Pricing
            </a>
            <a href="<?php echo e(route('home')); ?>#services" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="bi bi-eye"></i> View Public Booking Form
            </a>
        </div>
    </div>
</div>

<!-- Stat Metric Cards (Identical Dimensions, Proportions & Equal Size) -->
<div class="bookings-stat-grid mb-4">
    <!-- 1. Total Requests -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-plant-blue">
            <i class="bi bi-inbox-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Total Requests">Total Requests</div>
            <div class="booking-stat-number text-dark"><?php echo e($counts['all'] ?? 0); ?></div>
        </div>
    </div>

    <!-- 2. Pending -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-wrench-orange">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Pending">Pending</div>
            <div class="booking-stat-number text-warning"><?php echo e($counts['pending'] ?? 0); ?></div>
        </div>
    </div>

    <!-- 3. Accepted -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-plant-blue">
            <i class="bi bi-hand-thumbs-up-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Accepted">Accepted</div>
            <div class="booking-stat-number text-primary"><?php echo e($counts['accepted'] ?? 0); ?></div>
        </div>
    </div>

    <!-- 4. In Progress -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-check-purple">
            <i class="bi bi-arrow-repeat"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="In Progress">In Progress</div>
            <div class="booking-stat-number text-purple-custom"><?php echo e($counts['in_progress'] ?? 0); ?></div>
        </div>
    </div>

    <!-- 5. Completed -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-leaf-green">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Completed">Completed</div>
            <div class="booking-stat-number text-success"><?php echo e($counts['completed'] ?? 0); ?></div>
        </div>
    </div>

    <!-- 6. Rejected -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-danger-red">
            <i class="bi bi-x-circle-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Rejected">Rejected</div>
            <div class="booking-stat-number text-danger"><?php echo e($counts['rejected'] ?? 0); ?></div>
        </div>
    </div>
</div>

<!-- Search & Status Filter Bar -->
<div class="card-saas p-3 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <!-- Status Filter Pills -->
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'all']))); ?>" 
               class="status-tab-pill <?php echo e(empty($status) || $status === 'all' ? 'active' : ''); ?>">
                <span>All</span>
                <span class="badge-count"><?php echo e($counts['all']); ?></span>
            </a>
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Pending']))); ?>" 
               class="status-tab-pill <?php echo e($status === 'Pending' ? 'active' : ''); ?>">
                <span>Pending</span>
                <span class="badge-count"><?php echo e($counts['pending']); ?></span>
            </a>
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Accepted']))); ?>" 
               class="status-tab-pill <?php echo e($status === 'Accepted' ? 'active' : ''); ?>">
                <span>Accepted</span>
                <span class="badge-count"><?php echo e($counts['accepted']); ?></span>
            </a>
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'in_progress']))); ?>" 
               class="status-tab-pill <?php echo e(in_array($status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']) ? 'active' : ''); ?>">
                <span>In Progress</span>
                <span class="badge-count"><?php echo e($counts['in_progress'] ?? 0); ?></span>
            </a>
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Completed']))); ?>" 
               class="status-tab-pill <?php echo e($status === 'Completed' ? 'active' : ''); ?>">
                <span>Completed</span>
                <span class="badge-count"><?php echo e($counts['completed']); ?></span>
            </a>
            <a href="<?php echo e(route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Rejected']))); ?>" 
               class="status-tab-pill <?php echo e($status === 'Rejected' ? 'active' : ''); ?>">
                <span>Rejected</span>
                <span class="badge-count"><?php echo e($counts['rejected']); ?></span>
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="<?php echo e(route('bookings.index')); ?>" class="d-flex align-items-center gap-2">
            <?php if(!empty($status) && $status !== 'all'): ?>
                <input type="hidden" name="status" value="<?php echo e($status); ?>">
            <?php endif; ?>
            <div class="input-group input-group-sm" style="min-width: 260px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search customer, phone, service..." value="<?php echo e($search); ?>">
                <?php if($search): ?>
                    <a href="<?php echo e(route('bookings.index', request()->except('search', 'page'))); ?>" class="btn btn-outline-secondary" title="Clear Search">
                        <i class="bi bi-x"></i>
                    </a>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-sm btn-saas-green px-3">Search</button>
        </form>
    </div>
</div>

<!-- Bookings Table Card -->
<div class="card-saas p-0 overflow-hidden">
    <div class="p-3 px-4 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-table text-success"></i> Customer Service Bookings Log
        </div>
        <div>
            <span class="badge bg-white text-dark border px-3 py-2 small">
                <i class="bi bi-database me-1 text-primary"></i> Stored in MySQL (<?php echo e($bookings->total()); ?> Total)
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-saas align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;" class="ps-4">Ref #</th>
                    <th>Customer Name</th>
                    <th>Phone / Contact</th>
                    <th>Selected Services</th>
                    <th>Total Amount</th>
                    <th>Preferred Date</th>
                    <th>Garden Size</th>
                    <th>Status</th>
                    <th style="width: 155px;">Update Status</th>
                    <th class="text-center" style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">
                            #BK-<?php echo e($booking->id); ?>

                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?php echo e($booking->customer_name); ?></div>
                            <small class="text-muted d-block text-truncate" style="max-width: 220px;" title="<?php echo e($booking->address); ?>">
                                <i class="bi bi-geo-alt text-danger me-1"></i><?php echo e($booking->address); ?>

                            </small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="fw-medium text-dark font-monospace small"><?php echo e($booking->phone_number); ?></span>
                            </div>
                            <div class="d-flex gap-2 mt-1">
                                <a href="tel:<?php echo e($booking->phone_number); ?>" class="text-decoration-none small text-primary" title="Call">
                                    <i class="bi bi-telephone me-1"></i>Call
                                </a>
                                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $booking->phone_number)); ?>?text=<?php echo e(urlencode('Hello ' . $booking->customer_name . ', regarding your GardenCare booking #' . $booking->id . ' for ' . $booking->service_summary . ' (' . $booking->formatted_total_amount . ')')); ?>" 
                                   target="_blank" class="text-decoration-none small text-success" title="Chat on WhatsApp">
                                    <i class="bi bi-whatsapp me-1"></i>WhatsApp
                                </a>
                            </div>
                        </td>
                        <td>
                            <?php if($booking->services->isNotEmpty()): ?>
                                <div class="d-flex flex-wrap gap-1" style="max-width: 260px;">
                                    <?php $__currentLoopData = $booking->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1" style="font-size: 0.74rem; font-weight: 600;">
                                            <?php echo e($svc->name); ?>

                                            <?php if($svc->pivot && $svc->pivot->is_price_on_inspection): ?>
                                                <span class="text-warning-emphasis ms-1">(On Inspection)</span>
                                            <?php else: ?>
                                                <span class="text-dark ms-1"><?php echo e(\App\Models\Service::formatInr((float) ($svc->pivot->price ?? $svc->price))); ?></span>
                                            <?php endif; ?>
                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <?php if($booking->services->count() > 1): ?>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                        <i class="bi bi-layers me-1 text-success"></i><?php echo e($booking->services->count()); ?> services bundled
                                    </small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                    <?php echo e($booking->service_name); ?>

                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($booking->isPendingInspection()): ?>
                                <span class="badge bg-warning bg-opacity-25 text-dark border border-warning border-opacity-50 px-2 py-1" style="font-size: 0.76rem;">
                                    <i class="bi bi-clipboard-check me-1"></i>Price on Inspection
                                </span>
                            <?php else: ?>
                                <span class="fw-bold text-dark" style="font-size: 0.92rem;"><?php echo e($booking->formatted_total_amount); ?></span>
                                <?php if($booking->quotation_status === \App\Models\Booking::QUOTE_QUOTED): ?>
                                    <small class="d-block text-success fw-semibold" style="font-size: 0.7rem;">
                                        <i class="bi bi-patch-check-fill"></i> Custom Quote
                                    </small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">
                                <i class="bi bi-calendar3 me-1 text-muted small"></i>
                                <?php echo e($booking->preferred_date ? $booking->preferred_date->format('M d, Y') : 'N/A'); ?>

                            </div>
                            <small class="text-muted"><?php echo e($booking->created_at ? $booking->created_at->diffForHumans() : ''); ?></small>
                        </td>
                        <td>
                            <span class="small text-muted"><?php echo e($booking->formatted_garden_size); ?></span>
                        </td>
                        <td>
                            <span class="<?php echo e($booking->status_badge_class); ?>">
                                <?php if($booking->status === 'Pending'): ?>
                                    <i class="bi bi-hourglass-split"></i>
                                <?php elseif($booking->status === 'Accepted'): ?>
                                    <i class="bi bi-check"></i>
                                <?php elseif(in_array($booking->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up'])): ?>
                                    <i class="bi bi-arrow-repeat"></i>
                                <?php elseif($booking->status === 'Completed'): ?>
                                    <i class="bi bi-check2-circle"></i>
                                <?php elseif($booking->status === 'Cancelled' || $booking->status === 'Rejected'): ?>
                                    <i class="bi bi-x-circle"></i>
                                <?php endif; ?>
                                <?php echo e($booking->status_label); ?>

                            </span>
                            <?php if($booking->hasCancellationRequest()): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-block mt-1" style="font-size: 0.7rem;" title="<?php echo e($booking->cancellation_reason); ?>">
                                    <i class="bi bi-exclamation-circle me-1"></i>Cancel Requested
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Quick Status Update Form -->
                            <form action="<?php echo e(route('bookings.updateStatus', $booking)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size: 0.78rem;">
                                    <option value="Pending" <?php echo e($booking->status === 'Pending' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="Accepted" <?php echo e($booking->status === 'Accepted' ? 'selected' : ''); ?>>Accepted</option>
                                    <option value="in_progress" <?php echo e(in_array($booking->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']) ? 'selected' : ''); ?>>In Progress</option>
                                    <option value="Completed" <?php echo e($booking->status === 'Completed' ? 'selected' : ''); ?>>Completed</option>
                                    <option value="Cancelled" <?php echo e($booking->status === 'Cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                                    <option value="Rejected" <?php echo e($booking->status === 'Rejected' ? 'selected' : ''); ?>>Rejected</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <!-- View Details Button -->
                                <?php
                                    $bookingPayload = $booking->toArray();
                                    $bookingPayload['formatted_total'] = $booking->formatted_total_amount;
                                    $bookingPayload['total_amount_calc'] = $booking->calculated_total_amount;
                                    $bookingPayload['is_pending_inspection'] = $booking->isPendingInspection();
                                    $bookingPayload['formatted_garden_size'] = $booking->formatted_garden_size;
                                    $bookingPayload['service_summary'] = $booking->service_summary;
                                ?>
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="openBookingDetailModal(<?php echo e(json_encode($bookingPayload)); ?>)"
                                        title="View Full Booking Details">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <!-- Delete Form -->
                                <form action="<?php echo e(route('bookings.destroy', $booking)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete Booking #BK-<?php echo e($booking->id); ?>?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Booking">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="p-5 text-center text-muted">
                            <i class="bi bi-calendar-x fs-1 text-muted opacity-50 mb-2"></i>
                            <h6 class="fw-bold text-dark mt-2">No Bookings Found</h6>
                            <p class="small text-muted mb-3">
                                <?php if($search || ($status && $status !== 'all')): ?>
                                    No records match your active search or filter criteria.
                                <?php else: ?>
                                    Customer booking requests submitted on the public website will appear here in real-time.
                                <?php endif; ?>
                            </p>
                            <?php if($search || ($status && $status !== 'all')): ?>
                                <a href="<?php echo e(route('bookings.index')); ?>" class="btn btn-saas-green btn-sm">
                                    <i class="bi bi-arrow-repeat"></i> Reset All Filters
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <?php if($bookings->hasPages()): ?>
        <div class="p-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="small text-muted">Showing <?php echo e($bookings->firstItem()); ?> to <?php echo e($bookings->lastItem()); ?> of <?php echo e($bookings->total()); ?> bookings</span>
            <div>
                <?php echo e($bookings->links()); ?>

            </div>
        </div>
    <?php elseif($bookings->count() > 0): ?>
        <div class="p-3 px-4 border-top text-muted small d-flex justify-content-between align-items-center">
            <span>Showing <?php echo e($bookings->count()); ?> customer bookings</span>
            <span>All records encrypted &amp; verified</span>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Comprehensive Booking Details & Status Update -->
<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-labelledby="bookingDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #18442a 0%, #0d2818 100%);">
                <div>
                    <span class="badge text-white mb-1 rounded-pill px-3 py-1" id="modalRefBadge" style="background-color: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.25);">Booking Ref #BK-0</span>
                    <h5 class="modal-title fw-bold" id="bookingDetailModalLabel">Customer Booking Details</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="modalStatusUpdateForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <div class="row g-4 mb-4">
                        <!-- Left: Customer & Service Profile -->
                        <div class="col-md-5 border-end">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="bi bi-person-circle text-success me-1"></i> Customer Profile
                            </h6>
                            <table class="table table-sm table-borderless small mb-3">
                                <tr>
                                    <td class="text-muted" style="width: 125px;">Customer Name:</td>
                                    <td class="fw-bold text-dark" id="modalCustomerName">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Phone Number:</td>
                                    <td class="fw-bold font-monospace" id="modalCustomerPhone">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Property Address:</td>
                                    <td class="fw-medium text-dark" id="modalCustomerAddress">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Garden Size:</td>
                                    <td class="fw-bold text-success" id="modalGardenSize">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Preferred Date:</td>
                                    <td class="fw-bold text-dark" id="modalPreferredDate">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Submitted On:</td>
                                    <td class="text-muted" id="modalSubmittedAt">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Current Status:</td>
                                    <td id="modalCurrentStatusBadge">-</td>
                                </tr>
                            </table>

                            <div class="p-3 bg-light rounded-3 border">
                                <strong class="d-block small text-dark mb-1">
                                    <i class="bi bi-chat-left-text text-muted me-1"></i> Special Instructions:
                                </strong>
                                <p class="small text-muted mb-0" id="modalSpecialNotes">No special instructions provided.</p>
                            </div>
                        </div>

                        <!-- Right: Itemized Services & Quotation Editor -->
                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="bi bi-flower1 text-success me-1"></i> Services &amp; Quotation Management
                                </h6>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill" id="modalServiceCountBadge">1 Service</span>
                            </div>

                            <!-- Itemized Services Breakdown with Editable Quote Inputs -->
                            <div class="border rounded-3 overflow-hidden mb-3">
                                <div class="bg-light px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <span class="small fw-bold text-dark">Selected Service</span>
                                    <span class="small fw-bold text-dark">Quoted Price (₹)</span>
                                </div>
                                <div class="p-2 px-3 bg-white" id="modalServicesBreakdown">
                                    <!-- Populated via JS -->
                                </div>
                                <div class="bg-success bg-opacity-10 px-3 py-2 border-top d-flex justify-content-between align-items-center gap-3">
                                    <div>
                                        <span class="small fw-bold text-dark d-block">Total Quotation (₹)</span>
                                        <small class="text-muted" id="modalQuotationHint" style="font-size: 0.72rem;">Calculated from services or customize</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-warning text-dark d-none" id="modalInspectionPill">Price on Inspection</span>
                                        <div class="input-group input-group-sm" style="width: 145px;">
                                            <span class="input-group-text bg-white fw-bold text-success">₹</span>
                                            <input type="number" step="0.01" min="0" name="total_amount" id="modalTotalAmountInput"
                                                   class="form-control fw-bold text-end text-success" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status & Admin Notes Controls -->
                            <div class="p-3 bg-light border rounded-3">
                                <h6 class="fw-bold text-dark mb-2 small">
                                    <i class="bi bi-pencil-square text-primary me-1"></i> Confirm / Modify Quotation &amp; Status
                                </h6>
                                <div class="row g-2 align-items-end">
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold text-dark">Booking Status</label>
                                        <select name="status" class="form-select form-select-sm" id="modalStatusSelect" required>
                                            <option value="Pending">Pending</option>
                                            <option value="Accepted">Accepted</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="Completed">Completed</option>
                                            <option value="Rejected">Rejected</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-5">
                                        <label class="form-label small fw-semibold text-dark">Admin Notes</label>
                                        <input type="text" name="admin_notes" class="form-control form-control-sm" placeholder="Inspection notes or quote remarks..." id="modalAdminNotes">
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="submit" class="btn btn-saas-green btn-sm w-100 py-1">
                                            <i class="bi bi-check2-circle me-1"></i> Save Quote
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function formatModalInr(amount) {
        const num = Number(amount) || 0;
        const hasDecimals = num % 1 !== 0;
        return '₹' + num.toLocaleString('en-IN', {
            minimumFractionDigits: hasDecimals ? 2 : 0,
            maximumFractionDigits: hasDecimals ? 2 : 0
        });
    }

    function escapeModalHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function openBookingDetailModal(booking) {
        document.getElementById('modalRefBadge').innerText = 'Booking Ref #BK-' + booking.id;
        document.getElementById('modalCustomerName').innerText = booking.customer_name;
        document.getElementById('modalCustomerPhone').innerHTML = booking.phone_number + 
            ' <a href="tel:' + booking.phone_number + '" class="ms-1 text-primary"><i class="bi bi-telephone"></i></a>' +
            ' <a href="https://wa.me/' + booking.phone_number.replace(/[^0-9]/g, '') + '" target="_blank" class="ms-1 text-success"><i class="bi bi-whatsapp"></i></a>';
        document.getElementById('modalCustomerAddress').innerText = booking.address;
        
        let sizeFormatted = booking.formatted_garden_size || booking.garden_size;
        if (!booking.formatted_garden_size) {
            if (sizeFormatted === 'small') sizeFormatted = 'Small Garden (< 500 sq ft)';
            else if (sizeFormatted === 'medium') sizeFormatted = 'Medium Garden (500 - 2,000 sq ft)';
            else if (sizeFormatted === 'large') sizeFormatted = 'Large Garden / Estate (> 2,000 sq ft)';
            else if (sizeFormatted === 'commercial') sizeFormatted = 'Commercial / Institutional Property';
        }
        document.getElementById('modalGardenSize').innerText = sizeFormatted;

        document.getElementById('modalPreferredDate').innerText = booking.preferred_date ? booking.preferred_date.substring(0, 10) : 'N/A';
        document.getElementById('modalSubmittedAt').innerText = booking.created_at ? booking.created_at.substring(0, 10) : 'N/A';
        document.getElementById('modalSpecialNotes').innerText = booking.special_instructions || 'None provided.';

        // Populate itemized services breakdown & editable quotation inputs
        const breakdownEl = document.getElementById('modalServicesBreakdown');
        const countBadgeEl = document.getElementById('modalServiceCountBadge');
        const totalInputEl = document.getElementById('modalTotalAmountInput');
        const inspectionPillEl = document.getElementById('modalInspectionPill');
        const quoteHintEl = document.getElementById('modalQuotationHint');

        const servicesList = Array.isArray(booking.services) ? booking.services : [];
        const isPendingInspection = Boolean(booking.is_pending_inspection);

        if (servicesList.length > 0) {
            countBadgeEl.innerText = servicesList.length + (servicesList.length === 1 ? ' Service' : ' Services');
            breakdownEl.innerHTML = servicesList.map(svc => {
                const isSvcInspection = svc.pivot && Boolean(svc.pivot.is_price_on_inspection);
                const svcPrice = svc.pivot && svc.pivot.price !== undefined ? parseFloat(svc.pivot.price) : parseFloat(svc.price || 0);
                const inputVal = isSvcInspection ? '' : svcPrice;
                const badgeTag = isSvcInspection ? ' <span class="badge bg-warning bg-opacity-25 text-dark ms-1" style="font-size: 0.68rem;">Inspection</span>' : '';

                return '<div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light gap-2">' +
                    '<span class="small fw-medium text-dark"><i class="bi bi-check-circle-fill text-success me-1"></i>' + escapeModalHtml(svc.name) + badgeTag + '</span>' +
                    '<div class="input-group input-group-sm" style="width: 130px;">' +
                        '<span class="input-group-text bg-light text-muted">₹</span>' +
                        '<input type="number" step="0.01" min="0" name="service_prices[' + svc.id + ']" value="' + inputVal + '" placeholder="Quote ₹" class="form-control text-end fw-semibold js-modal-svc-price-input">' +
                    '</div>' +
                '</div>';
            }).join('');
        } else {
            countBadgeEl.innerText = '1 Service';
            breakdownEl.innerHTML = '<div class="d-flex justify-content-between align-items-center py-2">' +
                '<span class="small fw-medium text-dark"><i class="bi bi-check-circle-fill text-success me-1"></i>' + escapeModalHtml(booking.service_name || 'Garden Service') + '</span>' +
                '<span class="small fw-semibold text-dark">' + (booking.formatted_total || formatModalInr(booking.total_amount_calc || booking.total_amount || 0)) + '</span>' +
            '</div>';
        }

        if (isPendingInspection) {
            inspectionPillEl.classList.remove('d-none');
            totalInputEl.value = '';
            totalInputEl.placeholder = 'Enter quote';
            quoteHintEl.innerText = 'Awaiting inspection — enter service prices or final quotation';
        } else {
            inspectionPillEl.classList.add('d-none');
            totalInputEl.value = parseFloat(booking.total_amount_calc || booking.total_amount || 0);
            quoteHintEl.innerText = 'Calculated from services or modify custom quotation';
        }

        // Recalculate total automatically when admin edits individual service prices in modal
        breakdownEl.querySelectorAll('.js-modal-svc-price-input').forEach(inp => {
            inp.addEventListener('input', function () {
                let sum = 0;
                let anyFilled = false;
                breakdownEl.querySelectorAll('.js-modal-svc-price-input').forEach(el => {
                    if (el.value !== '') {
                        anyFilled = true;
                        sum += parseFloat(el.value || '0');
                    }
                });
                if (anyFilled) {
                    totalInputEl.value = Math.round(sum * 100) / 100;
                    inspectionPillEl.classList.add('d-none');
                }
            });
        });

        // Current status badge
        let badgeClass = 'badge-booking-pending';
        let displayStatus = booking.status;
        let iconHtml = '<i class="bi bi-hourglass-split"></i>';

        if (booking.status === 'Accepted') {
            badgeClass = 'badge-booking-accepted';
            iconHtml = '<i class="bi bi-check"></i>';
        } else if (booking.status === 'in_progress' || booking.status === 'In Progress' || booking.status === 'picked_up' || booking.status === 'Picked Up') {
            badgeClass = 'badge-booking-inprogress';
            displayStatus = 'In Progress';
            iconHtml = '<i class="bi bi-arrow-repeat"></i>';
        } else if (booking.status === 'Completed') {
            badgeClass = 'badge-booking-completed';
            iconHtml = '<i class="bi bi-check2-circle"></i>';
        } else if (booking.status === 'Rejected') {
            badgeClass = 'badge-booking-rejected';
            iconHtml = '<i class="bi bi-x-circle"></i>';
        }
        
        document.getElementById('modalCurrentStatusBadge').innerHTML = '<span class="' + badgeClass + '">' + iconHtml + ' ' + displayStatus + '</span>';
        
        // Set update form action to unified quotation + status endpoint
        document.getElementById('modalStatusUpdateForm').action = '/bookings/' + booking.id + '/quotation';
        let selectVal = booking.status;
        if (selectVal === 'Picked Up' || selectVal === 'picked_up' || selectVal === 'In Progress') {
            selectVal = 'in_progress';
        }
        document.getElementById('modalStatusSelect').value = selectVal;
        document.getElementById('modalAdminNotes').value = booking.admin_notes || '';

        const modal = new bootstrap.Modal(document.getElementById('bookingDetailModal'));
        modal.show();
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/bookings/index.blade.php ENDPATH**/ ?>