<?php $__env->startSection('title', 'My Bookings'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">My Service Bookings</h3>
        <p class="text-muted mb-0">Track all GardenCare maintenance bookings submitted from your account.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('customer.history')); ?>" class="btn btn-outline-success rounded-3 px-3">
            <i class="bi bi-clock-history me-1"></i> Booking History
        </a>
        <a href="<?php echo e(route('services.show', 'plant-care')); ?>" class="btn btn-success rounded-3 px-3">
            <i class="bi bi-calendar-plus me-1"></i> New Booking Request
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
    <div class="card-body py-2 px-3 d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('customer.bookings.index')); ?>" class="btn btn-sm <?php echo e(!request('status') ? 'btn-success' : 'btn-outline-secondary'); ?> rounded-pill px-3">All</a>
        <?php $__currentLoopData = \App\Models\Booking::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $statusTabLabel = $status === \App\Models\Booking::STATUS_IN_PROGRESS ? 'In Progress' : $status;
            ?>
            <a href="<?php echo e(route('customer.bookings.index', ['status' => $status])); ?>" class="btn btn-sm <?php echo e(request('status') === $status ? 'btn-success' : 'btn-outline-secondary'); ?> rounded-pill px-3">
                <?php echo e($statusTabLabel); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 18px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Ref #</th>
                    <th>Services</th>
                    <th>Garden Size</th>
                    <th>Preferred Date</th>
                    <th>Estimated / Quoted</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-semibold">#BK-<?php echo e($booking->id); ?></td>
                        <td><?php echo e($booking->service_summary); ?></td>
                        <td><?php echo e($booking->formatted_garden_size); ?></td>
                        <td><?php echo e(optional($booking->preferred_date)->format('M d, Y')); ?></td>
                        <td>
                            <?php if($booking->isPendingInspection()): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Price on Inspection</span>
                            <?php else: ?>
                                <?php echo e($booking->formatted_total_amount); ?>

                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 <?php echo e($booking->status_pill_class); ?>">
                                <?php echo e($booking->status_label); ?>

                            </span>
                            <?php if($booking->hasCancellationRequest()): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-block mt-1" style="font-size: 0.7rem;">
                                    Cancellation Requested
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('customer.bookings.show', $booking)); ?>" class="btn btn-sm btn-outline-success rounded-3">Details</a>
                                <?php if($booking->canRequestCancellation()): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#cancelBookingModal"
                                            data-action="<?php echo e(route('customer.bookings.cancelRequest', $booking)); ?>"
                                            data-ref="#BK-<?php echo e($booking->id); ?>">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No bookings found for this filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($bookings->hasPages()): ?>
        <div class="card-footer bg-white border-0 py-3">
            <?php echo e($bookings->links()); ?>

        </div>
    <?php endif; ?>
</div>

<!-- Cancellation Request Modal -->
<div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="cancelBookingModalLabel">
                    <i class="bi bi-x-circle me-1"></i> Request Cancellation (<span id="cancelBookingRef"></span>)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelBookingForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <div class="modal-body py-3">
                    <p class="small text-muted mb-3">Tell our team why you would like to cancel this booking. Admin will review and confirm your request.</p>
                    <label class="form-label small fw-semibold">Reason for Cancellation <span class="text-danger">*</span></label>
                    <textarea name="cancellation_reason" rows="3" class="form-control" minlength="5" maxlength="500" placeholder="e.g. Need to reschedule due to travel..." required></textarea>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Keep Booking</button>
                    <button type="submit" class="btn btn-danger px-4">Submit Cancellation Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    const cancelModalEl = document.getElementById('cancelBookingModal');
    if (cancelModalEl) {
        cancelModalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('cancelBookingForm').action = btn.getAttribute('data-action');
            document.getElementById('cancelBookingRef').textContent = btn.getAttribute('data-ref');
        });
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/customer/bookings.blade.php ENDPATH**/ ?>