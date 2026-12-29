<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('page_title', 'Customers'); ?>
<?php $__env->startSection('page_subtitle', 'Manage customer records and view their complaint histories.'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="<?php echo e(route('customers.index')); ?>" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 460px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="<?php echo e($search); ?>"
                       class="form-control border-start-0"
                       placeholder="Search name, email, or phone...">
            </div>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <?php if($search !== ''): ?>
                <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Add Customer
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="text-center">Complaints</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle"><?php echo e($customer->initials); ?></span>
                                <a href="<?php echo e(route('customers.show', $customer)); ?>" class="fw-semibold text-dark text-decoration-none">
                                    <?php echo e($customer->customer_name); ?>

                                </a>
                            </div>
                        </td>
                        <td>
                            <a href="mailto:<?php echo e($customer->email); ?>" class="text-decoration-none text-muted small">
                                <?php echo e($customer->email); ?>

                            </a>
                        </td>
                        <td class="text-nowrap small"><?php echo e($customer->phone); ?></td>
                        <td class="small text-muted" style="max-width: 240px;">
                            <div class="text-truncate" title="<?php echo e($customer->address); ?>"><?php echo e($customer->address); ?></div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                <?php echo e($customer->complaints_count); ?>

                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('customers.show', $customer)); ?>"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('customers.edit', $customer)); ?>"
                                   class="btn btn-sm btn-outline-secondary btn-action"
                                   title="Edit"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="<?php echo e(route('customers.destroy', $customer)); ?>"
                                            data-delete-title="Delete Customer"
                                            data-delete-message="Delete '<?php echo e($customer->customer_name); ?>'? This will also permanently delete <?php echo e($customer->complaints_count); ?> linked <?php echo e(Str::plural('complaint', $customer->complaints_count)); ?>.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                            No customers found.
                            <?php if($search !== ''): ?>
                                <a href="<?php echo e(route('customers.index')); ?>">Clear search</a>.
                            <?php else: ?>
                                <a href="<?php echo e(route('customers.create')); ?>">Add your first customer</a>.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($customers->hasPages()): ?>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing <?php echo e($customers->firstItem()); ?>–<?php echo e($customers->lastItem()); ?> of <?php echo e($customers->total()); ?> customers
            </div>
            <?php echo e($customers->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/customers/index.blade.php ENDPATH**/ ?>