@extends('layouts.app')

@section('title', $complaint->complaint_number)
@section('page_title', 'Complaint Details')
@section('page_subtitle', 'Ticket ' . $complaint->complaint_number . ' — ' . $complaint->subject)

@section('content')
<div class="row g-3">
    <!-- Main Column -->
    <div class="col-12 col-lg-8">
        <!-- Complaint Info Card -->
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="complaint-code fs-6">{{ $complaint->complaint_number }}</span>
                    <span class="cc-badge {{ $complaint->priorityBadgeClass() }}">{{ $complaint->priority }} Priority</span>
                    <span class="cc-badge {{ $complaint->statusBadgeClass() }}">{{ $complaint->status }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    @if (auth()->user()->isAdmin())
                        <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-delete-url="{{ route('complaints.destroy', $complaint) }}"
                                data-delete-title="Delete Complaint"
                                data-delete-message="Permanently delete complaint {{ $complaint->complaint_number }} and all its responses?">
                            <i class="bi bi-trash3 me-1"></i>Delete
                        </button>
                    @endif
                    <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>List
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <h2 class="h4 fw-bold mb-3">{{ $complaint->subject }}</h2>

                <div class="row g-3 mb-4 small">
                    <div class="col-6 col-sm-3">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Category</div>
                        <div class="fw-semibold mt-1">{{ $complaint->category->category_name }}</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Complaint Type</div>
                        <div class="fw-semibold mt-1">{{ $complaint->complaint_type }}</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Complaint Date</div>
                        <div class="fw-semibold mt-1">{{ $complaint->complaint_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Resolution Date</div>
                        <div class="fw-semibold mt-1">
                            {{ $complaint->resolution_date ? $complaint->resolution_date->format('d M Y') : 'Pending' }}
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h3 class="small text-muted text-uppercase fw-bold mb-2">Description</h3>
                    <div class="p-3 rounded-3 bg-light border" style="white-space: pre-line;">{{ $complaint->description }}</div>
                </div>

                @if ($complaint->remarks)
                    <div>
                        <h3 class="small text-muted text-uppercase fw-bold mb-2">Remarks / Resolution Notes</h3>
                        <div class="p-3 rounded-3 border bg-white" style="white-space: pre-line;">
                            <i class="bi bi-journal-text text-primary me-1"></i>{{ $complaint->remarks }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Add Response Form -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-reply-fill text-primary me-2"></i>Add Response
            </div>
            <div class="card-body p-4">
                <form action="{{ route('responses.store') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="complaint_id" value="{{ $complaint->id }}">
                    <input type="hidden" name="redirect_to" value="complaint">

                    <div class="mb-3">
                        <label for="response_message" class="form-label">Response Message <span class="text-danger">*</span></label>
                        <textarea id="response_message"
                                  name="response_message"
                                  rows="3"
                                  class="form-control @error('response_message') is-invalid @enderror"
                                  placeholder="Write an update, investigation note, or resolution message..."
                                  required>{{ old('response_message') }}</textarea>
                        @error('response_message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label for="responded_by" class="form-label">Responded By</label>
                            <input type="text"
                                   id="responded_by"
                                   name="responded_by"
                                   value="{{ old('responded_by', auth()->user()->name) }}"
                                   class="form-control @error('responded_by') is-invalid @enderror">
                            @error('responded_by')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="new_status" class="form-label">Update Status <span class="text-muted fw-normal">(optional)</span></label>
                            <select id="new_status" name="new_status" class="form-select">
                                <option value="">Keep "{{ $complaint->status }}"</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('new_status') === $status ? 'selected' : '' }}>
                                        Set to {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-3 d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i>Post Response
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Response History Timeline -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-chat-left-text-fill text-primary me-2"></i>Response History</span>
                <span class="badge bg-light text-dark border">{{ $complaint->responses->count() }}</span>
            </div>
            <div class="card-body p-4">
                @if ($complaint->responses->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-square-dots fs-2 d-block mb-2 opacity-50"></i>
                        No responses recorded yet. Use the form above to add the first update.
                    </div>
                @else
                    <div class="response-timeline">
                        @foreach ($complaint->responses as $response)
                            <div class="response-item">
                                <span class="response-dot"></span>
                                <div class="response-bubble">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <div>
                                            <span class="fw-bold text-dark">{{ $response->responded_by }}</span>
                                            <span class="text-muted small ms-2">
                                                <i class="bi bi-clock me-1"></i>{{ $response->response_date->format('d M Y, h:i A') }}
                                            </span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('responses.edit', $response) }}"
                                               class="btn btn-sm btn-outline-secondary btn-action"
                                               title="Edit Response">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if (auth()->user()->isAdmin())
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger btn-action"
                                                        title="Delete Response"
                                                        data-delete-url="{{ route('responses.destroy', $response) }}"
                                                        data-delete-title="Delete Response"
                                                        data-delete-message="Remove this response by {{ $response->responded_by }}?">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-dark" style="white-space: pre-line;">{{ $response->response_message }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Column -->
    <div class="col-12 col-lg-4">
        <!-- Customer Card -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-person-circle text-primary me-2"></i>Customer Details
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar-circle avatar-circle-lg">{{ $complaint->customer->initials }}</span>
                    <div class="min-w-0">
                        <a href="{{ route('customers.show', $complaint->customer) }}" class="h6 fw-bold text-dark text-decoration-none d-block text-truncate mb-0">
                            {{ $complaint->customer->customer_name }}
                        </a>
                        <span class="small text-muted">Customer #{{ $complaint->customer->id }}</span>
                    </div>
                </div>

                <dl class="small mb-3">
                    <dt class="text-muted fw-semibold">Email</dt>
                    <dd class="mb-2">
                        <a href="mailto:{{ $complaint->customer->email }}" class="text-decoration-none">
                            {{ $complaint->customer->email }}
                        </a>
                    </dd>
                    <dt class="text-muted fw-semibold">Phone</dt>
                    <dd class="mb-2">{{ $complaint->customer->phone }}</dd>
                    <dt class="text-muted fw-semibold">Address</dt>
                    <dd class="mb-0">{{ $complaint->customer->address }}</dd>
                </dl>

                <a href="{{ route('customers.show', $complaint->customer) }}" class="btn btn-sm btn-outline-primary w-100">
                    View Full Customer Profile
                </a>
            </div>
        </div>

        <!-- Audit Timestamps Card -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-activity text-primary me-2"></i>Tracking Summary
            </div>
            <div class="card-body small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Status</span>
                    <span class="cc-badge {{ $complaint->statusBadgeClass() }}">{{ $complaint->status }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Priority</span>
                    <span class="cc-badge {{ $complaint->priorityBadgeClass() }}">{{ $complaint->priority }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Responses</span>
                    <span class="fw-semibold">{{ $complaint->responses->count() }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Created At</span>
                    <span class="fw-medium">{{ $complaint->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="d-flex justify-content-between pt-2">
                    <span class="text-muted">Last Updated</span>
                    <span class="fw-medium">{{ $complaint->updated_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
