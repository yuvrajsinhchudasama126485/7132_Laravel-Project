<?php $__env->startSection('title', 'Complaints'); ?>
<?php $__env->startSection('page_title', 'Complaints'); ?>
<?php $__env->startSection('page_subtitle', 'Track, filter, update, and resolve customer complaints.'); ?>

<?php $__env->startSection('content'); ?>
<!-- Filters Card -->
<div class="card mb-3">
    <div class="card-body">
        <form action="<?php echo e(route('complaints.index')); ?>" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="search" class="form-label small mb-1">Search</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="<?php echo e($filters['search']); ?>"
                           class="form-control form-control-sm"
                           placeholder="Complaint #, customer, or subject...">
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_status" class="form-label small mb-1">Status</label>
                    <select id="filter_status" name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php echo e($filters['status'] === $status ? 'selected' : ''); ?>>
                                <?php echo e($status); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_category" class="form-label small mb-1">Category</label>
                    <select id="filter_category" name="category_id" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php echo e((string) $filters['category_id'] === (string) $category->id ? 'selected' : ''); ?>>
                                <?php echo e($category->category_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_priority" class="form-label small mb-1">Priority</label>
                    <select id="filter_priority" name="priority" class="form-select form-select-sm">
                        <option value="">All Priorities</option>
                        <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($priority); ?>" <?php echo e($filters['priority'] === $priority ? 'selected' : ''); ?>>
                                <?php echo e($priority); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_date" class="form-label small mb-1">Complaint Date</label>
                    <input type="date"
                           id="filter_date"
                           name="complaint_date"
                           value="<?php echo e($filters['complaint_date']); ?>"
                           class="form-control form-control-sm">
                </div>

                <div class="col-12 col-md-4 col-xl-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1" title="Apply Filters">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="<?php echo e(route('complaints.index')); ?>" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Complaints Table -->
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="fw-semibold">
            <i class="bi bi-exclamation-diamond-fill text-primary me-2"></i>All Complaints
            <span class="badge bg-light text-dark border ms-1"><?php echo e($complaints->total()); ?></span>
        </span>
        <div class="d-flex gap-2">
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('complaints.export', request()->query())); ?>" class="btn btn-outline-primary btn-sm px-3">
                    <i class="bi bi-download me-1"></i>Export CSV
                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('complaints.create')); ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>New Complaint
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Complaint #</th>
                    <th>Customer</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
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
                        <td>
                            <a href="<?php echo e(route('customers.show', $complaint->customer)); ?>" class="text-dark text-decoration-none fw-medium">
                                <?php echo e($complaint->customer->customer_name); ?>

                            </a>
                        </td>
                        <td style="max-width: 240px;">
                            <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="text-dark fw-semibold text-decoration-none d-block text-truncate" title="<?php echo e($complaint->subject); ?>">
                                <?php echo e($complaint->subject); ?>

                            </a>
                            <span class="small text-muted">
                                <i class="bi bi-chat-left-text me-1"></i><?php echo e($complaint->responses_count); ?> <?php echo e(Str::plural('response', $complaint->responses_count)); ?>

                            </span>
                        </td>
                        <td class="small text-muted text-nowrap"><?php echo e($complaint->category->category_name); ?></td>
                        <td>
                            <span class="cc-badge <?php echo e($complaint->priorityBadgeClass()); ?>">
                                <?php echo e($complaint->priority); ?>

                            </span>
                        </td>
                        <td class="small text-muted text-nowrap"><?php echo e($complaint->complaint_date->format('d M Y')); ?></td>
                        <td>
                            <span class="cc-badge <?php echo e($complaint->statusBadgeClass()); ?>">
                                <?php echo e($complaint->status); ?>

                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('complaints.show', $complaint)); ?>"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View Details"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('complaints.edit', $complaint)); ?>"
                                   class="btn btn-sm btn-outline-secondary btn-action"
                                   title="Edit Complaint"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete Complaint"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="<?php echo e(route('complaints.destroy', $complaint)); ?>"
                                            data-delete-title="Delete Complaint"
                                            data-delete-message="Permanently delete complaint <?php echo e($complaint->complaint_number); ?> and all <?php echo e($complaint->responses_count); ?> linked responses?">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            No complaints match your current search or filters.
                            <?php if(array_filter($filters)): ?>
                                <a href="<?php echo e(route('complaints.index')); ?>">Clear all filters</a>.
                            <?php else: ?>
                                <a href="<?php echo e(route('complaints.create')); ?>">Log your first complaint</a>.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($complaints->hasPages()): ?>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing <?php echo e($complaints->firstItem()); ?>–<?php echo e($complaints->lastItem()); ?> of <?php echo e($complaints->total()); ?> complaints
            </div>
            <?php echo e($complaints->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/complaints/index.blade.php ENDPATH**/ ?>