@extends('layouts.app')

@section('title', $category->category_name)
@section('page_title', $category->category_name)
@section('page_subtitle', 'Complaints classified under this category.')

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="small text-muted fw-semibold text-uppercase mb-1">Category Description</div>
            <p class="mb-0">{{ $category->description ?: 'No description provided for this category.' }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary-subtle text-primary border px-3 py-2 align-self-center">
                {{ $category->complaints_count }} {{ Str::plural('Complaint', $category->complaints_count) }}
            </span>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            @endif
            <a href="{{ route('categories.index') }}" class="btn btn-light border btn-sm">
                <i class="bi bi-arrow-left me-1"></i>All Categories
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Complaint #</th>
                    <th>Customer</th>
                    <th>Subject</th>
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
                        <td>{{ $complaint->customer->customer_name }}</td>
                        <td>
                            <a href="{{ route('complaints.show', $complaint) }}" class="text-dark fw-semibold text-decoration-none">
                                {{ $complaint->subject }}
                            </a>
                        </td>
                        <td><span class="cc-badge {{ $complaint->priorityBadgeClass() }}">{{ $complaint->priority }}</span></td>
                        <td><span class="cc-badge {{ $complaint->statusBadgeClass() }}">{{ $complaint->status }}</span></td>
                        <td class="small text-muted">{{ $complaint->complaint_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No complaints assigned to this category yet.</td>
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
@endsection
