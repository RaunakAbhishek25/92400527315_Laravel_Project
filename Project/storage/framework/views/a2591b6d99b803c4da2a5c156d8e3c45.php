<?php $__env->startSection('title', 'All Gardens – GardenCare'); ?>

<?php $__env->startSection('content'); ?>
<div class="card-saas p-0 overflow-hidden">
    <!-- Top Action Header (Matching Mockup) -->
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 32px; height: 32px; font-size: 0.95rem;">
                <i class="bi bi-flower2"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">All Gardens</h5>
                <small class="text-muted">Manage your garden records</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?php echo e(route('gardens.create')); ?>" class="btn btn-saas-green">
                <i class="bi bi-plus-lg"></i> Add Garden
            </a>
        </div>
    </div>

    <!-- Search Filter Bar (Search & Pagination Feature) -->
    <div class="px-4 py-3 bg-light border-bottom">
        <form action="<?php echo e(route('gardens.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text"
                           name="search"
                           value="<?php echo e($search ?? ''); ?>"
                           class="form-control border-start-0"
                           placeholder="Search by garden name or location (e.g. Rosewood, Portland, Seattle)...">
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-saas-green w-100 justify-content-center">
                    Search
                </button>
                <?php if(!empty($search)): ?>
                    <a href="<?php echo e(route('gardens.index')); ?>" class="btn btn-saas-outline" title="Reset Search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if(!empty($search)): ?>
            <div class="mt-2 small text-muted d-flex align-items-center gap-2">
                <span>Filtered by: <strong>"<?php echo e($search); ?>"</strong> (<?php echo e($gardens->total()); ?> results found)</span>
                <a href="<?php echo e(route('gardens.index')); ?>" class="text-success text-decoration-none fw-semibold">Clear filter</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Gardens Table -->
    <div class="p-0">
        <?php if($gardens->count() > 0): ?>
            <div class="table-responsive">
                <table class="table-saas align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="ps-4">#</th>
                            <th>Garden Name</th>
                            <th>Location</th>
                            <th>Size</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $gardens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $garden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="ps-4 text-muted">
                                    <?php echo e($gardens->firstItem() + $index); ?>

                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Thumbnail Image / Fallback -->
                                        <?php if($garden->image_url): ?>
                                            <img src="<?php echo e($garden->image_url); ?>" alt="<?php echo e($garden->name); ?>" class="table-garden-thumb shadow-sm">
                                        <?php else: ?>
                                            <div class="table-garden-thumb-placeholder">
                                                <i class="bi bi-tree"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="<?php echo e(route('gardens.show', $garden)); ?>" class="fw-bold text-dark text-decoration-none">
                                                <?php echo e($garden->name); ?>

                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary"><?php echo e($garden->location); ?></td>
                                <td><?php echo e(number_format($garden->size, 1)); ?> acre</td>
                                <td>
                                    <?php if($garden->status === 'active'): ?>
                                        <span class="status-pill-active">Active</span>
                                    <?php else: ?>
                                        <span class="status-pill-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?php echo e(route('gardens.show', $garden)); ?>" class="btn-action-icon btn-action-view" title="View Garden">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('gardens.edit', $garden)); ?>" class="btn-action-icon btn-action-edit" title="Edit Garden">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button"
                                                class="btn-action-icon btn-action-delete"
                                                title="Delete Garden"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteConfirmModal"
                                                data-action="<?php echo e(route('gardens.destroy', $garden)); ?>"
                                                data-garden-name="<?php echo e($garden->name); ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer: Pagination & Counter (Matching Mockup) -->
            <div class="p-3 px-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    Showing <?php echo e($gardens->firstItem()); ?> to <?php echo e($gardens->lastItem()); ?> of <?php echo e($gardens->total()); ?> gardens
                </span>
                <div>
                    <?php echo e($gardens->links()); ?>

                </div>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-flower2 text-muted" style="font-size: 3rem; opacity: 0.4;"></i>
                <h5 class="fw-bold text-dark mt-2">No Gardens Found</h5>
                <p class="small text-muted">No botanical garden records match your query.</p>
                <a href="<?php echo e(route('gardens.create')); ?>" class="btn btn-saas-green btn-sm mt-2">
                    <i class="bi bi-plus-lg"></i> Add New Garden
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/gardens/index.blade.php ENDPATH**/ ?>