@extends('layouts.app')

@section('title', 'Customers')
@section('page_title', 'Customers')
@section('page_subtitle', 'Manage customer records and view their complaint histories.')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="{{ route('customers.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 460px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control border-start-0"
                       placeholder="Search name, email, or phone...">
            </div>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            @if ($search !== '')
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Add Customer
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="text-center">Complaints</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle">{{ $customer->initials }}</span>
                                <a href="{{ route('customers.show', $customer) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $customer->customer_name }}
                                </a>
                            </div>
                        </td>
                        <td>
                            <a href="mailto:{{ $customer->email }}" class="text-decoration-none text-muted small">
                                {{ $customer->email }}
                            </a>
                        </td>
                        <td class="text-nowrap small">{{ $customer->phone }}</td>
                        <td class="small text-muted" style="max-width: 240px;">
                            <div class="text-truncate" title="{{ $customer->address }}">{{ $customer->address }}</div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                {{ $customer->complaints_count }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('customers.show', $customer) }}"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}"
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
                                            data-delete-url="{{ route('customers.destroy', $customer) }}"
                                            data-delete-title="Delete Customer"
                                            data-delete-message="Delete '{{ $customer->customer_name }}'? This will also permanently delete {{ $customer->complaints_count }} linked {{ Str::plural('complaint', $customer->complaints_count) }}.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                            No customers found.
                            @if ($search !== '')
                                <a href="{{ route('customers.index') }}">Clear search</a>.
                            @else
                                <a href="{{ route('customers.create') }}">Add your first customer</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($customers->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing {{ $customers->firstItem() }}–{{ $customers->lastItem() }} of {{ $customers->total() }} customers
            </div>
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
