<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — ComplaintHub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>?v=3" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo e(auth()->user()->isAdmin() ? 'role-admin' : 'role-staff'); ?>">
<div class="app-shell">
    <!-- Sidebar -->
    <aside class="app-sidebar" aria-label="Primary navigation">
        <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-brand">
            <span class="sidebar-brand-icon">
                <i class="bi <?php echo e(auth()->user()->isAdmin() ? 'bi-shield-check' : 'bi-headset'); ?>"></i>
            </span>
            <span>
                <span class="sidebar-brand-title d-block">ComplaintHub</span>
                <span class="sidebar-brand-sub d-block">
                    <?php echo e(auth()->user()->isAdmin() ? 'Admin Control Panel' : 'Support Staff Portal'); ?>

                </span>
            </span>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">
                <?php echo e(auth()->user()->isAdmin() ? 'Executive Overview' : 'My Workspace'); ?>

            </div>
            <a href="<?php echo e(route('dashboard')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="bi <?php echo e(auth()->user()->isAdmin() ? 'bi-grid-1x2-fill' : 'bi-inbox-fill'); ?>"></i>
                <span><?php echo e(auth()->user()->isAdmin() ? 'Admin Dashboard' : 'Staff Workbench'); ?></span>
            </a>

            <div class="sidebar-section-label">Support Operations</div>
            <a href="<?php echo e(route('complaints.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('complaints.*') ? 'active' : ''); ?>">
                <i class="bi bi-exclamation-diamond-fill"></i>
                <span>Complaints</span>
            </a>

            <a href="<?php echo e(route('customers.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>">
                <i class="bi bi-people-fill"></i>
                <span>Customers</span>
            </a>

            <a href="<?php echo e(route('responses.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('responses.*') ? 'active' : ''); ?>">
                <i class="bi bi-chat-left-text-fill"></i>
                <span>Responses</span>
            </a>

            <?php if(auth()->user()->isAdmin()): ?>
                <div class="sidebar-section-label">Administration</div>
                <a href="<?php echo e(route('categories.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>">
                    <i class="bi bi-tags-fill"></i>
                    <span>Categories</span>
                </a>
                <a href="<?php echo e(route('users.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-gear"></i>
                    <span>Manage Users</span>
                </a>
                <a href="<?php echo e(route('complaints.export')); ?>" class="sidebar-link">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    <span>Export CSV Report</span>
                </a>
            <?php else: ?>
                <div class="sidebar-section-label">Reference</div>
                <a href="<?php echo e(route('categories.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                    <span class="lock-tag"><i class="bi bi-eye me-1"></i>Read</span>
                </a>
            <?php endif; ?>

            <div class="sidebar-section-label">Quick Actions</div>
            <a href="<?php echo e(route('complaints.create')); ?>" class="sidebar-link">
                <i class="bi bi-plus-circle-fill"></i>
                <span>New Complaint</span>
            </a>
            <a href="<?php echo e(route('customers.create')); ?>" class="sidebar-link">
                <i class="bi bi-person-plus-fill"></i>
                <span>Add Customer</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user-card">
                <div class="avatar-circle <?php echo e(auth()->user()->isAdmin() ? 'bg-primary text-white' : 'bg-warning-subtle text-warning-emphasis'); ?>">
                    <?php echo e(strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div class="min-w-0 flex-grow-1">
                    <div class="sidebar-user-name fw-semibold small text-truncate"><?php echo e(auth()->user()->name); ?></div>
                    <div class="sidebar-user-role">
                        <?php echo e(auth()->user()->roleLabel()); ?>

                    </div>
                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="ms-1">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="btn btn-sm btn-outline-secondary border-0"
                            title="Sign out"
                            data-bs-toggle="tooltip">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Main Column -->
    <div class="app-main">
        <!-- Top Navigation Bar -->
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button type="button"
                        class="btn btn-light border d-lg-none"
                        id="sidebarToggle"
                        aria-label="Toggle menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="h5 mb-0 fw-bold text-truncate"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                    <?php if (! empty(trim($__env->yieldContent('page_subtitle')))): ?>
                        <p class="text-muted small mb-0 d-none d-sm-block text-truncate"><?php echo $__env->yieldContent('page_subtitle'); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <?php if(auth()->user()->isAdmin()): ?>
                    <span class="role-chip-admin d-none d-sm-inline-flex">
                        <i class="bi bi-shield-fill-check"></i>Admin
                    </span>
                <?php else: ?>
                    <span class="role-chip-staff d-none d-sm-inline-flex">
                        <i class="bi bi-person-badge-fill"></i>Staff
                    </span>
                <?php endif; ?>

                <a href="<?php echo e(route('complaints.create')); ?>" class="btn btn-primary btn-sm d-none d-md-inline-flex align-items-center gap-1 px-3 py-2">
                    <i class="bi bi-plus-lg"></i>
                    <span>New Complaint</span>
                </a>

                <div class="dropdown">
                    <button class="btn btn-light border d-flex align-items-center gap-2 dropdown-toggle py-1 px-2"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span class="avatar-circle <?php echo e(auth()->user()->isAdmin() ? 'bg-primary text-white' : 'bg-warning-subtle text-warning-emphasis'); ?>"
                              style="width:30px;height:30px;font-size:0.75rem;">
                            <?php echo e(strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?>

                        </span>
                        <span class="d-none d-sm-inline small fw-semibold"><?php echo e(auth()->user()->name); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small"><?php echo e(auth()->user()->name); ?></div>
                            <div class="text-muted small"><?php echo e(auth()->user()->email); ?></div>
                            <span class="badge <?php echo e(auth()->user()->isAdmin() ? 'bg-primary' : 'bg-warning text-dark'); ?> mt-1">
                                <?php echo e(auth()->user()->roleLabel()); ?>

                            </span>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2" href="<?php echo e(route('dashboard')); ?>">
                                <i class="bi bi-speedometer2 me-2"></i><?php echo e(auth()->user()->isAdmin() ? 'Admin Dashboard' : 'Staff Workbench'); ?>

                            </a>
                        </li>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li>
                                <a class="dropdown-item small py-2" href="<?php echo e(route('users.index')); ?>">
                                    <i class="bi bi-person-gear me-2"></i>Manage Users
                                </a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <a class="dropdown-item small py-2" href="<?php echo e(route('complaints.index')); ?>">
                                <i class="bi bi-list-task me-2"></i>All Complaints
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item small py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="app-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss d-flex align-items-center gap-2 shadow-sm border-0 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?php echo e(now()->year); ?> <strong>ComplaintHub</strong> — <?php echo e(auth()->user()->isAdmin() ? 'Admin Control Panel' : 'Support Staff Portal'); ?></span>
            <span>Signed in as <strong><?php echo e(auth()->user()->roleLabel()); ?></strong></span>
        </footer>
    </div>
</div>

<!-- Reusable Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon well-rose" style="width:38px;height:38px;font-size:1.05rem;">
                        <i class="bi bi-trash3"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0" id="deleteConfirmTitle">Confirm Deletion</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted pt-3" id="deleteConfirmMessage">
                Are you sure you want to delete this record? This action cannot be undone.
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteConfirmForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3 me-1"></i>Delete Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/layouts/app.blade.php ENDPATH**/ ?>