@extends('layouts.app')

@section('title', 'Edit ' . $complaint->complaint_number)
@section('page_title', 'Edit Complaint')
@section('page_subtitle', 'Update complaint details, status, priority, and resolution notes.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-9">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Editing <span class="complaint-code ms-1">{{ $complaint->complaint_number }}</span>
                </span>
                <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Details
                </a>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger small mb-3">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Please fix the errors below:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('complaints.update', $complaint) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="complaint_number" class="form-label">Complaint Number <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="complaint_number"
                                   name="complaint_number"
                                   value="{{ old('complaint_number', $complaint->complaint_number) }}"
                                   class="form-control bg-light fw-semibold @error('complaint_number') is-invalid @enderror"
                                   readonly
                                   required>
                            @error('complaint_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="complaint_date" class="form-label">Complaint Date <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="complaint_date"
                                   name="complaint_date"
                                   value="{{ old('complaint_date', $complaint->complaint_date->toDateString()) }}"
                                   class="form-control @error('complaint_date') is-invalid @enderror"
                                   required>
                            @error('complaint_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="resolution_date" class="form-label">Resolution Date</label>
                            <input type="date"
                                   id="resolution_date"
                                   name="resolution_date"
                                   value="{{ old('resolution_date', $complaint->resolution_date?->toDateString()) }}"
                                   class="form-control @error('resolution_date') is-invalid @enderror">
                            @error('resolution_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                            <select id="customer_id"
                                    name="customer_id"
                                    class="form-select @error('customer_id') is-invalid @enderror"
                                    required>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ (string) old('customer_id', $complaint->customer_id) === (string) $customer->id ? 'selected' : '' }}>
                                        {{ $customer->customer_name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="category_id" class="form-label">Complaint Category <span class="text-danger">*</span></label>
                            <select id="category_id"
                                    name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (string) old('category_id', $complaint->category_id) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="subject" class="form-label">Complaint Subject <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="subject"
                                   name="subject"
                                   value="{{ old('subject', $complaint->subject) }}"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="complaint_type" class="form-label">Complaint Type</label>
                            <input type="text"
                                   id="complaint_type"
                                   name="complaint_type"
                                   value="{{ old('complaint_type', $complaint->complaint_type) }}"
                                   class="form-control @error('complaint_type') is-invalid @enderror">
                            @error('complaint_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                            <select id="priority"
                                    name="priority"
                                    class="form-select @error('priority') is-invalid @enderror"
                                    required>
                                @foreach ($priorities as $priority)
                                    <option value="{{ $priority }}" {{ old('priority', $complaint->priority) === $priority ? 'selected' : '' }}>
                                        {{ $priority }}
                                    </option>
                                @endforeach
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status', $complaint->status) === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if (! auth()->user()->isAdmin())
                                <div class="form-text text-muted"><i class="bi bi-lock me-1"></i>Only Administrators can reject a complaint.</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Complaint Description <span class="text-danger">*</span></label>
                            <textarea id="description"
                                      name="description"
                                      rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      required>{{ old('description', $complaint->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="remarks" class="form-label">Remarks / Resolution Notes</label>
                            <textarea id="remarks"
                                      name="remarks"
                                      rows="3"
                                      class="form-control @error('remarks') is-invalid @enderror"
                                      placeholder="Document investigation findings or resolution notes...">{{ old('remarks', $complaint->remarks) }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Update Complaint
                        </button>
                        <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
