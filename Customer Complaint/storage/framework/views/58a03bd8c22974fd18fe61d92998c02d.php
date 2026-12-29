<?php $__env->startSection('title', $customer->customer_name); ?>
<?php $__env->startSection('page_title', 'Customer Profile'); ?>
<?php $__env->startSection('page_subtitle', 'Contact details and full complaint history.'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar-circle avatar-circle-lg"><?php echo e($customer->initials); ?></span>
                    <div>
                        <h2 class="h5 fw-bold mb-0"><?php echo e($customer->customer_name); ?></h2>
                        <span class="text-muted small"><?php echo e($customer->complaints_count); ?> <?php echo e(Str::plural('complaint', $customer->complaints_count)); ?></span>
                    </div>
                </div>

                <dl class="mb-4 small">
                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-envelope me-1"></i>Email</dt>
                    <dd class="mb-3"><a href="mailto:<?php echo e($customer->email); ?>" class="text-decoration-none"><?php echo e($customer->email); ?></a></dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-telephone me-1"></i>Phone</dt>
                    <dd class="mb-3"><?php echo e($customer->phone); ?></dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-geo-alt me-1"></i>Address</dt>
                    <dd class="mb-3"><?php echo e($customer->address); ?></dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-calendar3 me-1"></i>Registered</dt>
                    <dd class="mb-0"><?php echo e($customer->created_at->format('d M Y, h:i A')); ?></dd>
                </dl>

                <div class="d-grid gap-2">
                    <a href="<?php echo e(route('complaints.create', ['customer_id' => $customer->id])); ?>" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Log Complaint for Customer
                    </a>
                    <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-pencil me-1"></i>Edit Customer
                    </a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <button type="button"
                                class="btn btn-outline-danger"
                                data-delete-url="<?php echo e(route('customers.destroy', $customer)); ?>"
                                data-delete-title="Delete Customer"
                                data-delete-message="Delete '<?php echo e($customer->customer_name); ?>' and all <?php echo e($customer->complaints_count); ?> linked complaints?">
                            <i class="bi bi-trash3 me-1"></i>Delete Customer
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-task text-primary me-2"></i>Complaint History</span>
                <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>All Customers
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Complaint #</th>
                            <th>Subject</th>
                            <th>Category</th>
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
                                <td class="fw-semibold">
                                    <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="text-dark text-decoration-none">
                                        <?php echo e($complaint->subject); ?>

                                    </a>
                                </td>
                                <td class="small text-muted"><?php echo e($complaint->category->category_name); ?></td>
                                <td><span class="cc-badge <?php echo e($complaint->priorityBadgeClass()); ?>"><?php echo e($complaint->priority); ?></span></td>
                                <td><span class="cc-badge <?php echo e($complaint->statusBadgeClass()); ?>"><?php echo e($complaint->status); ?></span></td>
                                <td class="small text-muted text-nowrap"><?php echo e($complaint->complaint_date->format('d M Y')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    This customer has no complaints yet.
                                </td>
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
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/customers/show.blade.php ENDPATH**/ ?>