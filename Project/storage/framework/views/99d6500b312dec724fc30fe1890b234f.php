<?php $__env->startSection('title', 'Booking History'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Booking History</h3>
        <p class="text-muted mb-0">Archive of your completed, cancelled, and rejected service bookings.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('customer.bookings.index')); ?>" class="btn btn-outline-success rounded-3 px-3">
            <i class="bi bi-calendar-check me-1"></i> Active Bookings
        </a>
        <a href="<?php echo e(route('services.show', 'plant-care')); ?>" class="btn btn-success rounded-3 px-3">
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
                    <div class="fs-3 fw-bold text-success mt-1"><?php echo e($summary['completed']); ?></div>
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
                    <div class="fs-3 fw-bold text-danger mt-1"><?php echo e($summary['cancelled']); ?></div>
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
                    <div class="fs-3 fw-bold text-dark mt-1">&#8377;<?php echo e(number_format($summary['total_spent'], 2)); ?></div>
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
        <a href="<?php echo e(route('customer.history')); ?>" class="btn btn-sm <?php echo e(!request('status') ? 'btn-success' : 'btn-outline-secondary'); ?> rounded-pill px-3">All History</a>
        <?php $__currentLoopData = ['Completed', 'Cancelled', 'Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pastStatus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('customer.history', ['status' => $pastStatus])); ?>" class="btn btn-sm <?php echo e(request('status') === $pastStatus ? 'btn-success' : 'btn-outline-secondary'); ?> rounded-pill px-3">
                <?php echo e($pastStatus); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $historyBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-semibold">#BK-<?php echo e($booking->id); ?></td>
                        <td><?php echo e($booking->service_summary); ?></td>
                        <td><?php echo e($booking->formatted_garden_size); ?></td>
                        <td><?php echo e(optional($booking->preferred_date)->format('M d, Y')); ?></td>
                        <td><?php echo e($booking->formatted_total_amount); ?></td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 <?php echo e($booking->status_pill_class); ?>">
                                <?php echo e($booking->status_label); ?>

                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="<?php echo e(route('customer.bookings.show', $booking)); ?>" class="btn btn-sm btn-outline-success rounded-3">View Summary</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 opacity-50 d-block mb-2"></i>
                            No completed, cancelled, or rejected bookings in your history yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($historyBookings->hasPages()): ?>
        <div class="card-footer bg-white border-0 py-3">
            <?php echo e($historyBookings->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/customer/history.blade.php ENDPATH**/ ?>