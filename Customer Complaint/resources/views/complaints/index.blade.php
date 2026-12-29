@extends('layouts.app')

@section('title', 'Complaints')
@section('page_title', 'Complaints')
@section('page_subtitle', 'Track, filter, update, and resolve customer complaints.')

@section('content')
<!-- Filters Card -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('complaints.index') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="search" class="form-label small mb-1">Search</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $filters['search'] }}"
                           class="form-control form-control-sm"
                           placeholder="Complaint #, customer, or subject...">
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_status" class="form-label small mb-1">Status</label>
                    <select id="filter_status" name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_category" class="form-label small mb-1">Category</label>
                    <select id="filter_category" name="category_id" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $filters['category_id'] === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_priority" class="form-label small mb-1">Priority</label>
                    <select id="filter_priority" name="priority" class="form-select form-select-sm">
                        <option value="">All Priorities</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}" {{ $filters['priority'] === $priority ? 'selected' : '' }}>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label for="filter_date" class="form-label small mb-1">Complaint Date</label>
                    <input type="date"
                           id="filter_date"
                           name="complaint_date"
                           value="{{ $filters['complaint_date'] }}"
                           class="form-control form-control-sm">
                </div>

                <div class="col-12 col-md-4 col-xl-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1" title="Apply Filters">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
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
            <span class="badge bg-light text-dark border ms-1">{{ $complaints->total() }}</span>
        </span>
        <div class="d-flex gap-2">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('complaints.export', request()->query()) }}" class="btn btn-outline-primary btn-sm px-3">
                    <i class="bi bi-download me-1"></i>Export CSV
                </a>
            @endif
            <a href="{{ route('complaints.create') }}" class="btn btn-primary btn-sm px-3">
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
                @forelse ($complaints as $complaint)
                    <tr>
                        <td>
                            <a href="{{ route('complaints.show', $complaint) }}" class="complaint-code">
                                {{ $complaint->complaint_number }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('customers.show', $complaint->customer) }}" class="text-dark text-decoration-none fw-medium">
                                {{ $complaint->customer->customer_name }}
                            </a>
                        </td>
                        <td style="max-width: 240px;">
                            <a href="{{ route('complaints.show', $complaint) }}" class="text-dark fw-semibold text-decoration-none d-block text-truncate" title="{{ $complaint->subject }}">
                                {{ $complaint->subject }}
                            </a>
                            <span class="small text-muted">
                                <i class="bi bi-chat-left-text me-1"></i>{{ $complaint->responses_count }} {{ Str::plural('response', $complaint->responses_count) }}
                            </span>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $complaint->category->category_name }}</td>
                        <td>
                            <span class="cc-badge {{ $complaint->priorityBadgeClass() }}">
                                {{ $complaint->priority }}
                            </span>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $complaint->complaint_date->format('d M Y') }}</td>
                        <td>
                            <span class="cc-badge {{ $complaint->statusBadgeClass() }}">
                                {{ $complaint->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('complaints.show', $complaint) }}"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View Details"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('complaints.edit', $complaint) }}"
                                   class="btn btn-sm btn-outline-secondary btn-action"
                                   title="Edit Complaint"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (auth()->user()->isAdmin())
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete Complaint"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="{{ route('complaints.destroy', $complaint) }}"
                                            data-delete-title="Delete Complaint"
                                            data-delete-message="Permanently delete complaint {{ $complaint->complaint_number }} and all {{ $complaint->responses_count }} linked responses?">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            No complaints match your current search or filters.
                            @if (array_filter($filters))
                                <a href="{{ route('complaints.index') }}">Clear all filters</a>.
                            @else
                                <a href="{{ route('complaints.create') }}">Log your first complaint</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($complaints->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing {{ $complaints->firstItem() }}–{{ $complaints->lastItem() }} of {{ $complaints->total() }} complaints
            </div>
            {{ $complaints->links() }}
        </div>
    @endif
</div>
@endsection
