<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('page_title', 'Executive Admin Dashboard'); ?>
<?php $__env->startSection('page_subtitle', 'Full system oversight, analytics, team access, and complaint metrics.'); ?>

<?php $__env->startSection('content'); ?>
<!-- Admin Role Banner (Distinct from Staff Workbench) -->
<div class="admin-welcome-banner mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-white text-dark"><i class="bi bi-shield-fill-check text-primary me-1"></i>Full Admin Access</span>
            <span class="small opacity-75"><?php echo e($totalUsers); ?> Team Accounts (<?php echo e($adminUsersCount); ?> Admin, <?php echo e($staffUsersCount); ?> Staff) &middot; <?php echo e($categoriesCount); ?> Categories</span>
        </div>
        <h2 class="h5 fw-bold mb-0">Welcome back, <?php echo e(auth()->user()->name); ?></h2>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-light btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-person-gear me-1"></i>Manage Users
        </a>
        <a href="<?php echo e(route('complaints.export')); ?>" class="btn btn-outline-light btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
        </a>
    </div>
</div>

<!-- KPI Summary Cards (6 Required Metrics) -->
<div class="row g-3 mb-4 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-6">
    <div class="col">
        <a href="<?php echo e(route('customers.index')); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Total Customers</span>
                <span class="stat-icon well-indigo"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($totalCustomers)); ?></div>
            <div class="small text-muted mt-1">Registered accounts</div>
        </a>
    </div>

    <div class="col">
        <a href="<?php echo e(route('complaints.index')); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Total Complaints</span>
                <span class="stat-icon well-slate"><i class="bi bi-folder2-open"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($totalComplaints)); ?></div>
            <div class="small text-muted mt-1">All recorded tickets</div>
        </a>
    </div>

    <div class="col">
        <a href="<?php echo e(route('complaints.index', ['status' => 'Pending'])); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Pending</span>
                <span class="stat-icon well-amber"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($pendingComplaints)); ?></div>
            <div class="small text-muted mt-1">Awaiting review</div>
        </a>
    </div>

    <div class="col">
        <a href="<?php echo e(route('complaints.index', ['status' => 'In Progress'])); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">In Progress</span>
                <span class="stat-icon well-blue"><i class="bi bi-arrow-repeat"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($inProgressComplaints)); ?></div>
            <div class="small text-muted mt-1">Being investigated</div>
        </a>
    </div>

    <div class="col">
        <a href="<?php echo e(route('complaints.index', ['status' => 'Resolved'])); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Resolved</span>
                <span class="stat-icon well-green"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($resolvedComplaints)); ?></div>
            <div class="small text-muted mt-1"><?php echo e($resolutionRate); ?>% resolution rate</div>
        </a>
    </div>

    <div class="col">
        <a href="<?php echo e(route('complaints.index', ['status' => 'Rejected'])); ?>" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Rejected</span>
                <span class="stat-icon well-rose"><i class="bi bi-x-octagon-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e(number_format($rejectedComplaints)); ?></div>
            <div class="small text-muted mt-1">Closed / ineligible</div>
        </a>
    </div>
</div>

<?php if($urgentOpenCount > 0): ?>
    <div class="alert alert-warning border-0 shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <span>
                <strong><?php echo e($urgentOpenCount); ?> urgent <?php echo e(Str::plural('complaint', $urgentOpenCount)); ?></strong>
                currently require immediate attention (Pending or In Progress).
            </span>
        </div>
        <a href="<?php echo e(route('complaints.index', ['priority' => 'Urgent'])); ?>" class="btn btn-sm btn-dark">
            View Urgent Tickets
        </a>
    </div>
<?php endif; ?>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-pie-chart-fill text-primary me-2"></i>Complaints by Status</span>
                <span class="badge bg-light text-dark border"><?php echo e($totalComplaints); ?> total</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-graph-up-arrow text-primary me-2"></i>Monthly Complaint Statistics</span>
                <span class="badge bg-light text-dark border">Last 6 Months</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Category Breakdown Chart -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart-fill text-primary me-2"></i>Complaints by Category</span>
                <a href="<?php echo e(route('categories.index')); ?>" class="small text-decoration-none">Manage</a>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Complaints Table -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history text-primary me-2"></i>Recent Complaints</span>
                <a href="<?php echo e(route('complaints.index')); ?>" class="small text-decoration-none fw-semibold">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Complaint #</th>
                            <th>Customer & Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentComplaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="complaint-code">
                                        <?php echo e($complaint->complaint_number); ?>

                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width: 240px;">
                                        <a href="<?php echo e(route('complaints.show', $complaint)); ?>" class="text-dark text-decoration-none">
                                            <?php echo e($complaint->subject); ?>

                                        </a>
                                    </div>
                                    <div class="small text-muted"><?php echo e($complaint->customer->customer_name); ?></div>
                                </td>
                                <td>
                                    <span class="cc-badge <?php echo e($complaint->priorityBadgeClass()); ?>">
                                        <?php echo e($complaint->priority); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="cc-badge <?php echo e($complaint->statusBadgeClass()); ?>">
                                        <?php echo e($complaint->status); ?>

                                    </span>
                                </td>
                                <td class="text-muted small text-nowrap">
                                    <?php echo e($complaint->complaint_date->format('d M Y')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No complaints recorded yet.
                                    <a href="<?php echo e(route('complaints.create')); ?>">Create the first complaint</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const statusData = <?php echo json_encode($statusChart, 15, 512) ?>;
        const categoryData = <?php echo json_encode($categoryChart, 15, 512) ?>;
        const monthlyData = <?php echo json_encode($monthlyChart, 15, 512) ?>;

        const commonFont = { family: "'Inter', sans-serif", size: 12 };

        // 1. Complaints by Status (Doughnut)
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.data,
                    backgroundColor: ['#f59e0b', '#0284c7', '#16a34a', '#e11d48'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: commonFont, padding: 14, usePointStyle: true }
                    }
                }
            }
        });

        // 2. Monthly Complaint Statistics (Line/Area)
        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: monthlyData.labels,
                datasets: [{
                    label: 'Complaints',
                    data: monthlyData.data,
                    borderColor: '#0f766e',
                    backgroundColor: 'rgba(15, 118, 110, 0.13)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#0f766e',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: commonFont },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: commonFont },
                        grid: { display: false }
                    }
                }
            }
        });

        // 3. Complaints by Category (Horizontal Bar)
        new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: {
                labels: categoryData.labels,
                datasets: [{
                    label: 'Complaints',
                    data: categoryData.data,
                    backgroundColor: [
                        '#0f766e', '#0d9488', '#0284c7', '#d97706', '#e11d48', '#15803d', '#475569'
                    ],
                    borderRadius: 6,
                    maxBarThickness: 28
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: commonFont },
                        grid: { color: '#f1f5f9' }
                    },
                    y: {
                        ticks: { font: commonFont },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Customer_Complaint\resources\views/dashboard.blade.php ENDPATH**/ ?>