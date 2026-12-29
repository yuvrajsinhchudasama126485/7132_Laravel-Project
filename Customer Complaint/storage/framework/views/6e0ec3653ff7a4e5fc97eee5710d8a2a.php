<?php $__env->startSection('title', 'Categories'); ?>
<?php $__env->startSection('page_title', 'Complaint Categories'); ?>
<?php $__env->startSection('page_subtitle', 'Organize complaints into clear, reportable categories.'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="<?php echo e(route('categories.index')); ?>" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 440px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="<?php echo e($search); ?>"
                       class="form-control border-start-0"
                       placeholder="Search category name or description...">
            </div>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <?php if($search !== ''): ?>
                <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add Category
            </a>
        <?php else: ?>
            <span class="badge bg-light text-muted border px-3 py-2">
                <i class="bi bi-shield-lock me-1"></i>Admin manages categories
            </span>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th class="text-center">Complaints</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-muted small"><?php echo e($categories->firstItem() + $loop->index); ?></td>
                        <td>
                            <a href="<?php echo e(route('categories.show', $category)); ?>" class="fw-semibold text-dark text-decoration-none">
                                <i class="bi bi-tag-fill text-primary me-1 opacity-75"></i>
                                <?php echo e($category->category_name); ?>

                            </a>
                        </td>
                        <td class="small text-muted" style="max-width: 420px;">
                            <?php echo e($category->description ?: '—'); ?>

                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                <?php echo e($category->complaints_count); ?>

                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('categories.show', $category)); ?>"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <a href="<?php echo e(route('categories.edit', $category)); ?>"
                                       class="btn btn-sm btn-outline-secondary btn-action"
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="<?php echo e(route('categories.destroy', $category)); ?>"
                                            data-delete-title="Delete Category"
                                            data-delete-message="Are you sure you want to delete the category '<?php echo e($category->category_name); ?>'? Categories with linked complaints cannot be removed.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
                            No categories found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($categories->hasPages()): ?>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing <?php echo e($categories->firstItem()); ?>–<?php echo e($categories->lastItem()); ?> of <?php echo e($categories->total()); ?> categories
            </div>
            <?php echo e($categories->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/categories/index.blade.php ENDPATH**/ ?>