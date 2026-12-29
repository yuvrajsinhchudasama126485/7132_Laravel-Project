@extends('layouts.app')

@section('title', 'Responses')
@section('page_title', 'Complaint Responses')
@section('page_subtitle', 'Browse and manage all agent responses across complaints.')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="{{ route('responses.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 480px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control border-start-0"
                       placeholder="Search complaint #, responder, or message...">
            </div>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            @if ($search !== '')
                <a href="{{ route('responses.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('responses.create') }}" class="btn btn-primary btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Add Response
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Complaint #</th>
                    <th>Customer</th>
                    <th>Response Message</th>
                    <th>Responded By</th>
                    <th>Response Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($responses as $response)
                    <tr>
                        <td>
                            <a href="{{ route('complaints.show', $response->complaint) }}" class="complaint-code">
                                {{ $response->complaint->complaint_number }}
                            </a>
                        </td>
                        <td class="small fw-medium">{{ $response->complaint->customer->customer_name }}</td>
                        <td style="max-width: 340px;">
                            <div class="text-truncate small" title="{{ $response->response_message }}">
                                {{ $response->response_message }}
                            </div>
                        </td>
                        <td class="small text-nowrap fw-semibold">{{ $response->responded_by }}</td>
                        <td class="small text-muted text-nowrap">{{ $response->response_date->format('d M Y, h:i A') }}</td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('responses.show', $response) }}"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('responses.edit', $response) }}"
                                   class="btn btn-sm btn-outline-secondary btn-action"
                                   title="Edit"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (auth()->user()->isAdmin())
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="{{ route('responses.destroy', $response) }}"
                                            data-delete-title="Delete Response"
                                            data-delete-message="Delete this response for {{ $response->complaint->complaint_number }}?">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-left-text fs-1 d-block mb-2 opacity-50"></i>
                            No responses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($responses->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing {{ $responses->firstItem() }}–{{ $responses->lastItem() }} of {{ $responses->total() }} responses
            </div>
            {{ $responses->links() }}
        </div>
    @endif
</div>
@endsection
