@extends('layouts.app')

@section('title', 'Categories')
@section('page_title', 'Complaint Categories')
@section('page_subtitle', 'Organize complaints into clear, reportable categories.')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="{{ route('categories.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 440px;">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control border-start-0"
                       placeholder="Search category name or description...">
            </div>
            <button type="submit" class="btn btn-outline-primary">Search</button>
            @if ($search !== '')
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add Category
            </a>
        @else
            <span class="badge bg-light text-muted border px-3 py-2">
                <i class="bi bi-shield-lock me-1"></i>Admin manages categories
            </span>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th class="text-center">Complaints</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="text-muted small">{{ $categories->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('categories.show', $category) }}" class="fw-semibold text-dark text-decoration-none">
                                <i class="bi bi-tag-fill text-primary me-1 opacity-75"></i>
                                {{ $category->category_name }}
                            </a>
                        </td>
                        <td class="small text-muted" style="max-width: 420px;">
                            {{ $category->description ?: '—' }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                {{ $category->complaints_count }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('categories.show', $category) }}"
                                   class="btn btn-sm btn-outline-primary btn-action"
                                   title="View"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-secondary btn-action"
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-action"
                                            title="Delete"
                                            data-bs-toggle="tooltip"
                                            data-delete-url="{{ route('categories.destroy', $category) }}"
                                            data-delete-title="Delete Category"
                                            data-delete-message="Are you sure you want to delete the category '{{ $category->category_name }}'? Categories with linked complaints cannot be removed.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($categories->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }} of {{ $categories->total() }} categories
            </div>
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
