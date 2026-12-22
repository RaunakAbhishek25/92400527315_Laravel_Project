<?php
    $colClass = ($columns ?? 1) === 2 ? 'col-sm-6' : 'col-12';
?>

<div class="mb-3 multi-service-picker" data-prefix="<?php echo e($prefix); ?>">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small fw-semibold text-dark mb-0">
            Select Services <span class="text-danger">*</span>
        </label>
        <span class="text-muted" style="font-size: 0.72rem;">Prices adjust by garden size</span>
    </div>

    <div class="<?php echo e(($columns ?? 1) === 2 ? 'row g-2' : 'multi-svc-scroll d-flex flex-column gap-2'); ?>">
        <?php $__currentLoopData = $bookableServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isChecked = $svc->slug === $currentServiceSlug;
                $smallPrice = $svc->getPriceForSize('small');
                $mediumPrice = $svc->getPriceForSize('medium');
                $largePrice = $svc->getPriceForSize('large');
                $commercialPrice = $svc->getPriceForSize('commercial');
            ?>
            <div class="<?php echo e($colClass); ?>">
                <label class="multi-svc-option <?php echo e($isChecked ? 'selected' : ''); ?>" for="<?php echo e($prefix); ?>_service_<?php echo e($svc->id); ?>">
                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                        <input type="checkbox"
                               class="form-check-input multi-svc-checkbox mt-0 flex-shrink-0"
                               name="service_ids[]"
                               value="<?php echo e($svc->id); ?>"
                               id="<?php echo e($prefix); ?>_service_<?php echo e($svc->id); ?>"
                               data-name="<?php echo e($svc->name); ?>"
                               data-price="<?php echo e((float) $smallPrice); ?>"
                               data-price-small="<?php echo e((float) $smallPrice); ?>"
                               data-price-medium="<?php echo e((float) $mediumPrice); ?>"
                               data-price-large="<?php echo e((float) $largePrice); ?>"
                               data-price-commercial="<?php echo e($commercialPrice !== null ? (float) $commercialPrice : ''); ?>"
                               <?php echo e($isChecked ? 'checked' : ''); ?>>
                        <span class="multi-svc-name text-truncate"><?php echo e($svc->name); ?></span>
                    </div>
                    <span class="multi-svc-price flex-shrink-0 js-option-price"><?php echo e(\App\Models\Service::formatInr($mediumPrice)); ?></span>
                </label>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Live Selected Services Breakdown & Size-Based Total INR Amount -->
    <div class="booking-price-summary mt-2" id="<?php echo e($prefix); ?>PriceSummary">
        <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
            <span class="small fw-semibold text-dark">
                <i class="bi bi-receipt-cutoff text-success me-1"></i> Selected Services
            </span>
            <div class="d-flex align-items-center gap-1">
                <span class="badge bg-white text-success border border-success border-opacity-25 rounded-pill js-size-tier-badge" style="font-size: 0.68rem;">
                    Medium
                </span>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill js-selected-badge">
                    1 Selected
                </span>
            </div>
        </div>
        <div class="js-selected-list small mb-2"></div>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-success border-opacity-25">
            <span class="fw-bold text-dark small js-total-label">Estimated Total</span>
            <span class="fw-bold text-success fs-5 js-total-amount">₹0</span>
        </div>
        <div class="small text-muted mt-1 d-none js-inspection-note" style="font-size: 0.72rem; line-height: 1.35;">
            <i class="bi bi-info-circle text-success me-1"></i>Commercial &amp; institutional sites are quoted individually after on-site inspection. Submit your request to schedule an assessment.
        </div>
    </div>
</div>
<?php /**PATH D:\laragon\www\gardencare\resources\views/services/_multi_service_selector.blade.php ENDPATH**/ ?>