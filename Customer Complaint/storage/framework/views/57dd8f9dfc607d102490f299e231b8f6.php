<?php $__env->startSection('title', 'Manage Users'); ?>
<?php $__env->startSection('page_title', 'Manage Users & Roles'); ?>
<?php $__env->startSection('page_subtitle', 'Admin-only panel to create staff accounts, update roles, and control system access.'); ?>

<?php $__env->startSection('content'); ?>
<!-- User Summary Cards -->
<div class="row g-3 mb-4 row-cols-1 row-cols-sm-3">
    <div class="col">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Total Accounts</span>
                <span class="stat-icon well-slate"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e($totalUsers); ?></div>
            <div class="small text-muted mt-1">All registered users</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Administrators</span>
                <span class="stat-icon well-indigo"><i class="bi bi-shield-fill-check"></i></span>
            </div>
            <div class="stat-value"><?php echo e($adminCount); ?></div>
            <div class="small text-muted mt-1">Full system privileges</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Support Staff</span>
                <span class="stat-icon well-amber"><i class="bi bi-person-badge-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e($staffCount); ?></div>
            <div class="small text-muted mt-1">Operational queue access</div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="<?php echo e(route('users.index')); ?>" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 560px;">
            <input type="text"
                   name="search"
                   value="<?php echo e($search); ?>"
                   class="form-control form-control-sm"
                   style="max-width: 240px;"
                   placeholder="Search name or email...">
            <select name="role" class="form-select form-select-sm" style="max-width: 150px;">
                <option value="">All Roles</option>
                <option value="admin" <?php echo e($role === 'admin' ? 'selected' : ''); ?>>Admin</option>
                <option value="staff" <?php echo e($role === 'staff' ? 'selected' : ''); ?>>Staff</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
            <?php if($search !== '' || $role !== ''): ?>
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-person-plus-fill me-1"></i>Add User
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle <?php echo e($user->isAdmin() ? 'bg-primary text-white' : 'bg-warning-subtle text-warning-emphasis'); ?>">
                                    <?php echo e(strtoupper(mb_substr($user->name, 0, 1))); ?>

                                </span>
                                <div>
                                    <span class="fw-semibold"><?php echo e($user->name); ?></span>
                                    <?php if($user->id === auth()->id()): ?>
                                        <span class="badge bg-light text-muted border ms-1">You</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted"><?php echo e($user->email); ?></td>
                        <td>
                            <?php if($user->isAdmin()): ?>
                                <span class="role-chip-admin"><i class="bi bi-shield-fill-check"></i>Admin</span>
                            <?php else: ?>
                                <span class="role-chip-staff"><i class="bi bi-person-badge-fill"></i>Staff</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted text-nowrap"><?php echo e($user->created_at->format('d M Y')); ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('users.edit', $user)); ?>"
                                   class="btn btn-sm btn-outline-secondary btn-action"
                                   title="Edit User"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if($user->id !== auth()->id()): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete User"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="<?php echo e(route('users.destroy', $user)); ?>"
                                            data-delete-title="Delete User Account"
                                            data-delete-message="Are you sure you want to remove '<?php echo e($user->name); ?>' (<?php echo e($user->email); ?>)? They will lose access immediately.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No users found matching your filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($users->hasPages()): ?>
        <div class="card-footer bg-white d-flex justify-content-end">
            <?php echo e($users->links()); ?>

        </div>
    <?php endif; ?>
</div>

<!-- Role Permissions Comparison Card -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-shield-lock-fill text-primary me-2"></i>Admin vs. Staff Permissions Matrix
    </div>
    <div class="table-responsive">
        <table class="table mb-0 small">
            <thead>
                <tr>
                    <th>Feature / Action</th>
                    <th class="text-center">Admin</th>
                    <th class="text-center">Staff</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Dashboard View</td>
                    <td class="text-center fw-semibold text-primary">Executive Analytics Dashboard (Charts + KPIs)</td>
                    <td class="text-center fw-semibold text-warning-emphasis">Support Workbench (Priority Action Queue)</td>
                </tr>
                <tr>
                    <td>Create / View / Edit Customers &amp; Complaints</td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                </tr>
                <tr>
                    <td>Add Responses &amp; Mark Tickets <code>Resolved</code></td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                </tr>
                <tr>
                    <td>Mark Complaint as <code>Rejected</code></td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-x-circle-fill text-danger fs-6"></i></td>
                </tr>
                <tr>
                    <td>Delete Customers, Complaints &amp; Responses</td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-x-circle-fill text-danger fs-6"></i></td>
                </tr>
                <tr>
                    <td>Create / Edit / Delete Categories</td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center text-muted"><i class="bi bi-eye me-1"></i>Read Only</td>
                </tr>
                <tr>
                    <td>Export Complaints CSV Report</td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-x-circle-fill text-danger fs-6"></i></td>
                </tr>
                <tr>
                    <td>Manage Users &amp; Roles</td>
                    <td class="text-center"><i class="bi bi-check-circle-fill text-success fs-6"></i></td>
                    <td class="text-center"><i class="bi bi-x-circle-fill text-danger fs-6"></i></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/users/index.blade.php ENDPATH**/ ?>