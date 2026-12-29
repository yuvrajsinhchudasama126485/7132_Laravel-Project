@extends('layouts.app')

@section('title', $customer->customer_name)
@section('page_title', 'Customer Profile')
@section('page_subtitle', 'Contact details and full complaint history.')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar-circle avatar-circle-lg">{{ $customer->initials }}</span>
                    <div>
                        <h2 class="h5 fw-bold mb-0">{{ $customer->customer_name }}</h2>
                        <span class="text-muted small">{{ $customer->complaints_count }} {{ Str::plural('complaint', $customer->complaints_count) }}</span>
                    </div>
                </div>

                <dl class="mb-4 small">
                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-envelope me-1"></i>Email</dt>
                    <dd class="mb-3"><a href="mailto:{{ $customer->email }}" class="text-decoration-none">{{ $customer->email }}</a></dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-telephone me-1"></i>Phone</dt>
                    <dd class="mb-3">{{ $customer->phone }}</dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-geo-alt me-1"></i>Address</dt>
                    <dd class="mb-3">{{ $customer->address }}</dd>

                    <dt class="text-muted fw-semibold mb-1"><i class="bi bi-calendar3 me-1"></i>Registered</dt>
                    <dd class="mb-0">{{ $customer->created_at->format('d M Y, h:i A') }}</dd>
                </dl>

                <div class="d-grid gap-2">
                    <a href="{{ route('complaints.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Log Complaint for Customer
                    </a>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-pencil me-1"></i>Edit Customer
                    </a>
                    @if (auth()->user()->isAdmin())
                        <button type="button"
                                class="btn btn-outline-danger"
                                data-delete-url="{{ route('customers.destroy', $customer) }}"
                                data-delete-title="Delete Customer"
                                data-delete-message="Delete '{{ $customer->customer_name }}' and all {{ $customer->complaints_count }} linked complaints?">
                            <i class="bi bi-trash3 me-1"></i>Delete Customer
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-task text-primary me-2"></i>Complaint History</span>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">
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
                        @forelse ($complaints as $complaint)
                            <tr>
                                <td>
                                    <a href="{{ route('complaints.show', $complaint) }}" class="complaint-code">
                                        {{ $complaint->complaint_number }}
                                    </a>
                                </td>
                                <td class="fw-semibold">
                                    <a href="{{ route('complaints.show', $complaint) }}" class="text-dark text-decoration-none">
                                        {{ $complaint->subject }}
                                    </a>
                                </td>
                                <td class="small text-muted">{{ $complaint->category->category_name }}</td>
                                <td><span class="cc-badge {{ $complaint->priorityBadgeClass() }}">{{ $complaint->priority }}</span></td>
                                <td><span class="cc-badge {{ $complaint->statusBadgeClass() }}">{{ $complaint->status }}</span></td>
                                <td class="small text-muted text-nowrap">{{ $complaint->complaint_date->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    This customer has no complaints yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($complaints->hasPages())
                <div class="card-footer bg-white d-flex justify-content-end">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
