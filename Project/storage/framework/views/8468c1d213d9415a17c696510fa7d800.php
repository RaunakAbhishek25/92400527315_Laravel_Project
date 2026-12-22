<?php $__env->startSection('title', 'Customer Portal'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 18px; background: linear-gradient(135deg, #103220 0%, #1d4e34 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-success-subtle text-success mb-2 px-3 py-1 rounded-pill">Customer Portal</span>
                <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Welcome, <?php echo e($user->name); ?></h2>
                <p class="mb-0 opacity-75">View your garden service bookings, check quotation updates, and schedule new visits.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('services.show', 'plant-care')); ?>" class="btn btn-light text-success fw-semibold px-3 rounded-3">
                    <i class="bi bi-calendar-plus me-1"></i> Book Service
                </a>
                <a href="<?php echo e(route('customer.bookings.index')); ?>" class="btn btn-outline-light fw-semibold px-3 rounded-3">
                    My Bookings
                </a>
                <a href="<?php echo e(route('customer.history')); ?>" class="btn btn-outline-light fw-semibold px-3 rounded-3">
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
                    <div class="fs-3 fw-bold text-dark mt-1"><?php echo e($stats['total']); ?></div>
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
                    <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?php echo e($stats['pending']); ?></div>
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
                    <div class="fs-3 fw-bold text-info-emphasis mt-1"><?php echo e($stats['active']); ?></div>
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
                    <div class="fs-3 fw-bold text-success mt-1"><?php echo e($stats['completed']); ?></div>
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
        <a href="<?php echo e(route('customer.bookings.index')); ?>" class="btn btn-sm btn-outline-success rounded-3">View All</a>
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
                <?php $__empty_1 = true; $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-semibold">#BK-<?php echo e($booking->id); ?></td>
                        <td><?php echo e($booking->service_summary); ?></td>
                        <td><?php echo e($booking->formatted_garden_size); ?></td>
                        <td><?php echo e(optional($booking->preferred_date)->format('M d, Y')); ?></td>
                        <td>
                            <?php if($booking->isPendingInspection()): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Inspection Quote</span>
                            <?php else: ?>
                                <?php echo e($booking->formatted_total_amount); ?>

                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 <?php echo e($booking->status_pill_class); ?>">
                                <?php echo e($booking->status_label); ?>

                            </span>
                            <?php if($booking->hasCancellationRequest()): ?>
                                <small class="text-danger d-block fw-semibold mt-1" style="font-size: 0.7rem;">Cancel Requested</small>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="<?php echo e(route('customer.bookings.show', $booking)); ?>" class="btn btn-sm btn-outline-success rounded-3">View</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            You have not submitted any bookings while signed in yet.
                            <a href="<?php echo e(route('services.show', 'plant-care')); ?>" class="text-success fw-semibold ms-1">Book your first service</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>