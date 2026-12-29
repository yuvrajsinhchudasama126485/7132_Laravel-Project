@extends('layouts.app')

@section('title', 'Staff Workbench')
@section('page_title', 'Staff Workbench')
@section('page_subtitle', 'Your active complaint queue and daily customer support tasks.')

@section('content')
<!-- Staff Role Banner (Distinct from Admin Dashboard) -->
<div class="staff-welcome-banner mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="role-chip-staff"><i class="bi bi-person-badge-fill"></i>Staff Access</span>
            <span class="small text-muted fw-medium">{{ now()->format('l, d M Y') }}</span>
        </div>
        <h2 class="h5 fw-bold text-dark mb-1">Welcome, {{ auth()->user()->name }}</h2>
        <p class="small text-muted mb-0">
            Focus on Pending and In Progress tickets below. Deleting records, rejecting complaints, managing categories, and managing users require an <strong>Administrator</strong>.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('responses.create') }}" class="btn btn-warning text-dark fw-semibold btn-sm px-3 py-2">
            <i class="bi bi-reply-fill me-1"></i>Log Response
        </a>
        <a href="{{ route('complaints.create') }}" class="btn btn-primary btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>New Complaint
        </a>
    </div>
</div>

<!-- Staff Workload KPI Cards (4 Operational Metrics) -->
<div class="row g-3 mb-4 row-cols-1 row-cols-sm-2 row-cols-xl-4">
    <div class="col">
        <a href="{{ route('complaints.index', ['priority' => 'Urgent']) }}" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Urgent Open</span>
                <span class="stat-icon well-rose"><i class="bi bi-exclamation-triangle-fill"></i></span>
            </div>
            <div class="stat-value">{{ number_format($urgentOpenCount) }}</div>
            <div class="small text-muted mt-1">Handle immediately</div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('complaints.index', ['status' => 'Pending']) }}" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Pending Queue</span>
                <span class="stat-icon well-amber"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="stat-value">{{ number_format($pendingComplaints) }}</div>
            <div class="small text-muted mt-1">Needs first response</div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('complaints.index', ['status' => 'In Progress']) }}" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">In Progress</span>
                <span class="stat-icon well-blue"><i class="bi bi-arrow-repeat"></i></span>
            </div>
            <div class="stat-value">{{ number_format($inProgressComplaints) }}</div>
            <div class="small text-muted mt-1">Follow up active cases</div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('complaints.index', ['status' => 'Resolved']) }}" class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Resolved Today</span>
                <span class="stat-icon well-green"><i class="bi bi-check2-circle"></i></span>
            </div>
            <div class="stat-value">{{ number_format($resolvedTodayCount) }}</div>
            <div class="small text-muted mt-1">{{ number_format($resolvedComplaints) }} resolved overall</div>
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Priority Action Queue -->
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-check text-warning me-2"></i>Active Complaint Queue (Priority First)</span>
                <a href="{{ route('complaints.index') }}" class="small text-decoration-none fw-semibold">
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
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($actionQueue as $complaint)
                            <tr>
                                <td>
                                    <a href="{{ route('complaints.show', $complaint) }}" class="complaint-code">
                                        {{ $complaint->complaint_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width: 260px;">
                                        {{ $complaint->subject }}
                                    </div>
                                    <div class="small text-muted">
                                        {{ $complaint->customer->customer_name }} &middot; {{ $complaint->category->category_name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="cc-badge {{ $complaint->priorityBadgeClass() }}">{{ $complaint->priority }}</span>
                                </td>
                                <td>
                                    <span class="cc-badge {{ $complaint->statusBadgeClass() }}">{{ $complaint->status }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-reply me-1"></i>Respond
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-emoji-smile fs-1 d-block mb-2 text-success"></i>
                                    All caught up! No Pending or In Progress complaints right now.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Staff Recent Responses & Permissions Summary -->
    <div class="col-12 col-xl-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-chat-left-text text-primary me-2"></i>Latest Team Responses
            </div>
            <div class="card-body p-3">
                @forelse ($recentResponses as $response)
                    <div class="pb-3 mb-3 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <a href="{{ route('complaints.show', $response->complaint) }}" class="complaint-code">
                                {{ $response->complaint->complaint_number }}
                            </a>
                            <span class="small text-muted">{{ $response->response_date->diffForHumans() }}</span>
                        </div>
                        <div class="small text-dark text-truncate mb-1">{{ $response->response_message }}</div>
                        <div class="small text-muted">By <strong>{{ $response->responded_by }}</strong></div>
                    </div>
                @empty
                    <p class="small text-muted mb-0 text-center py-3">No responses logged yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-shield-lock text-warning me-2"></i>Your Staff Permissions
            </div>
            <div class="card-body small">
                <div class="d-flex align-items-center gap-2 mb-2 text-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Create &amp; update customers and complaints</span>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2 text-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Post responses &amp; mark tickets Resolved</span>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2 text-muted">
                    <i class="bi bi-lock-fill text-warning"></i>
                    <span>Reject complaints (Admin only)</span>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2 text-muted">
                    <i class="bi bi-lock-fill text-warning"></i>
                    <span>Delete records &amp; edit categories (Admin only)</span>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="bi bi-lock-fill text-warning"></i>
                    <span>Manage users &amp; export CSV (Admin only)</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
