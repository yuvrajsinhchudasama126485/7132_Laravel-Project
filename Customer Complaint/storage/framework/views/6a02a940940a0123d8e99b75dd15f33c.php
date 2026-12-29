<?php $__env->startSection('title', $category->category_name); ?>
<?php $__env->startSection('page_title', $category->category_name); ?>
<?php $__env->startSection('page_subtitle', 'Complaints classified under this category.'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="small text-muted fw-semibold text-uppercase mb-1">Category Description</div>
            <p class="mb-0"><?php echo e($category->description ?: 'No description provided for this category.'); ?></p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary-subtle text-primary border px-3 py-2 align-self-center">
                <?php echo e($category->complaints_count); ?> <?php echo e(Str::plural('Complaint', $category->complaints_count)); ?>

            </span>
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('categories.edit', $category)); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-light border btn-sm">
                <i class="bi bi-arrow-left me-1"></i>All Categories
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Complaint #</th>
                    <th>Customer</th>
                    <th>Subject</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="complaint-code">
                                <?php echo e($complaint->complaint_number); ?>

                            </a>
                        </td>
                        <td><?php echo e($complaint->customer->customer_name); ?></td>
                        <td>
                            <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="text-dark fw-semibold text-decoration-none">
                                <?php echo e($complaint->subject); ?>

                            </a>
                        </td>
                        <td><span class="cc-badge <?php echo e($complaint->priorityBadgeClass()); ?>"><?php echo e($complaint->priority); ?></span></td>
                        <td><span class="cc-badge <?php echo e($complaint->statusBadgeClass()); ?>"><?php echo e($complaint->status); ?></span></td>
                        <td class="small text-muted"><?php echo e($complaint->complaint_date->format('d M Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No complaints assigned to this category yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($complaints->hasPages()): ?>
        <div class="card-footer bg-white d-flex justify-content-end">
            <?php echo e($complaints->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/categories/show.blade.php ENDPATH**/ ?>