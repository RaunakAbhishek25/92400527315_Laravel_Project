<?php $__env->startSection('title', 'Maintenance Schedule – GardenCare'); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="card-saas p-0 mb-4">
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 36px; height: 36px; font-size: 1rem; background-color: #2e7d4c;">
                <i class="bi bi-wrench-adjustable text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Garden Maintenance Schedule</h5>
                <small class="text-muted">Schedule, track, and monitor botanical care operations across all properties</small>
            </div>
        </div>
        <button type="button" class="btn btn-saas-green" data-bs-toggle="modal" data-bs-target="#newMaintenanceModal">
            <i class="bi bi-plus-lg"></i> Schedule Task
        </button>
    </div>
</div>

<!-- Maintenance Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-wrench-orange">
                <i class="bi bi-card-checklist"></i>
            </div>
            <div>
                <div class="stat-clean-label">Total Schedules</div>
                <div class="stat-clean-number"><?php echo e($totalCount ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-leaf-green">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-clean-label">Pending Review</div>
                <div class="stat-clean-number"><?php echo e($pendingCount ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-plant-blue">
                <i class="bi bi-gear-wide-connected"></i>
            </div>
            <div>
                <div class="stat-clean-label">In Progress</div>
                <div class="stat-clean-number"><?php echo e($inProgressCount ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card-clean">
            <div class="stat-circle-icon icon-check-purple">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-clean-label">Completed Tasks</div>
                <div class="stat-clean-number"><?php echo e($completedCount ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Tasks Table -->
<div class="card-saas p-0 overflow-hidden">
    <div class="p-3 px-4 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-list-task text-success"></i> Active Care &amp; Maintenance Logs
        </div>
        <div>
            <span class="badge bg-white text-dark border px-3 py-2">
                <i class="bi bi-database me-1 text-primary"></i> Linked to <?php echo e($gardens->count()); ?> Registered <?php echo e(Str::plural('Garden', $gardens->count())); ?>

            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-saas align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 45px;" class="ps-4">#</th>
                    <th>Maintenance Task</th>
                    <th>Target Garden</th>
                    <th>Assigned Staff</th>
                    <th>Category</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 text-muted"><?php echo e($index + 1); ?></td>
                        <td>
                            <div class="fw-bold text-dark">
                                <?php echo e($task->title); ?>

                                <?php if($task->booking_id): ?>
                                    <a href="<?php echo e(route('bookings.show', $task->booking_id)); ?>" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none ms-1" style="font-size: 0.7rem;">#BK-<?php echo e($task->booking_id); ?></a>
                                <?php endif; ?>
                            </div>
                            <?php if($task->notes): ?>
                                <small class="text-muted"><?php echo e(Str::limit($task->notes, 60)); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="fw-semibold" style="color: var(--primary-green);">
                                <?php echo e($task->garden->name ?? 'Garden Property'); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($task->assignedStaff): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><?php echo e($task->assignedStaff->name); ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Unassigned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?php echo e($task->category); ?></span>
                        </td>
                        <td class="text-secondary">
                            <?php echo e($task->due_date ? $task->due_date->format('M d, Y') : 'Ongoing'); ?>

                        </td>
                        <td>
                            <span class="badge <?php echo e($task->priority_badge_class); ?>"><?php echo e($task->priority); ?></span>
                        </td>
                        <td>
                            <?php if($task->status === 'Completed'): ?>
                                <span class="status-pill-active">Completed</span>
                            <?php elseif($task->status === 'In Progress'): ?>
                                <span class="status-pill-active" style="color: #0284c7;">In Progress</span>
                            <?php else: ?>
                                <span class="status-pill-inactive">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <?php if($task->status !== 'Completed'): ?>
                                    <form action="<?php echo e(route('maintenance.updateStatus', $task)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Completed">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form action="<?php echo e(route('maintenance.destroy', $task)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this maintenance schedule?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Schedule">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="p-5 text-center text-muted">
                            <i class="bi bi-calendar-check fs-1 text-muted opacity-50 mb-2"></i>
                            <h6 class="fw-bold text-dark mt-2">No Maintenance Schedules Logged</h6>
                            <p class="small text-muted mb-3">Keep your gardens healthy by scheduling pruning, watering, or fertilizer checks.</p>
                            <button type="button" class="btn btn-saas-green btn-sm" data-bs-toggle="modal" data-bs-target="#newMaintenanceModal">
                                <i class="bi bi-plus-lg"></i> Schedule First Task
                            </button>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($tasks->count() > 0): ?>
        <div class="p-3 px-4 border-top text-muted small d-flex justify-content-between align-items-center">
            <span>Showing <?php echo e($tasks->count()); ?> active maintenance records</span>
            <span>All tasks stored in MySQL database</span>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Schedule New Task -->
<div class="modal fade" id="newMaintenanceModal" tabindex="-1" aria-labelledby="taskModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <form action="<?php echo e(route('maintenance.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" id="taskModalTitle">
                        <i class="bi bi-calendar-plus text-success me-1"></i> Schedule Maintenance Task
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Task Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="<?php echo e(old('title')); ?>" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="e.g. Drip Irrigation &amp; Sprinkler Check" required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Target Garden <span class="text-danger">*</span></label>
                        <select name="garden_id" class="form-select <?php $__errorArgs = ['garden_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="">-- Select Target Garden --</option>
                            <?php $__currentLoopData = $gardens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g->id); ?>" <?php echo e(old('garden_id') == $g->id ? 'selected' : ''); ?>><?php echo e($g->name); ?> (<?php echo e($g->location); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['garden_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assign Staff / Gardener</label>
                        <select name="assigned_to" class="form-select <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value="">-- Unassigned --</option>
                            <?php $__currentLoopData = ($staffUsers ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($staff->id); ?>" <?php echo e(old('assigned_to') == $staff->id ? 'selected' : ''); ?>>
                                    <?php echo e($staff->name); ?> (<?php echo e($staff->email); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php if(($staffUsers ?? collect())->isEmpty()): ?>
                            <small class="text-muted d-block mt-1">
                                No staff members yet. <a href="<?php echo e(route('admin.staff.index')); ?>" class="text-success fw-semibold">Add Staff</a>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="Watering" <?php echo e(old('category') == 'Watering' ? 'selected' : ''); ?>>Watering</option>
                                <option value="Pruning" <?php echo e(old('category') == 'Pruning' ? 'selected' : ''); ?>>Pruning</option>
                                <option value="Fertilizing" <?php echo e(old('category') == 'Fertilizing' ? 'selected' : ''); ?>>Fertilizing</option>
                                <option value="Lawn Care" <?php echo e(old('category') == 'Lawn Care' ? 'selected' : ''); ?>>Lawn Care</option>
                                <option value="Cleaning" <?php echo e(old('category') == 'Cleaning' ? 'selected' : ''); ?>>Cleaning</option>
                                <option value="Soil Care" <?php echo e(old('category') == 'Soil Care' ? 'selected' : ''); ?>>Soil Care</option>
                            </select>
                            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Priority <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="High" <?php echo e(old('priority') == 'High' ? 'selected' : ''); ?>>High</option>
                                <option value="Medium" <?php echo e(old('priority', 'Medium') == 'Medium' ? 'selected' : ''); ?>>Medium</option>
                                <option value="Low" <?php echo e(old('priority') == 'Low' ? 'selected' : ''); ?>>Low</option>
                            </select>
                            <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Due Date</label>
                            <input type="date" name="due_date" class="form-control <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('due_date', date('Y-m-d', strtotime('+3 days')))); ?>">
                            <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Initial Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="Pending" <?php echo e(old('status', 'Pending') == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="In Progress" <?php echo e(old('status') == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                                <option value="Completed" <?php echo e(old('status') == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                            </select>
                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Notes / Instructions</label>
                        <textarea name="notes" class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="2" placeholder="Detail any equipment, chemicals, or specific flower beds..."><?php echo e(old('notes')); ?></textarea>
                        <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-saas-green px-4">
                        Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if($errors->any()): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var modalEl = document.getElementById('newMaintenanceModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            var myModal = new bootstrap.Modal(modalEl);
            myModal.show();
        }
    });
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/maintenance/index.blade.php ENDPATH**/ ?>