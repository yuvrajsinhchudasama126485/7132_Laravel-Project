@extends('layouts.app')

@section('title', 'Edit Response')
@section('page_title', 'Edit Response')
@section('page_subtitle', 'Update response for complaint ' . $response->complaint->complaint_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Response for <span class="complaint-code ms-1">{{ $response->complaint->complaint_number }}</span>
                </span>
                <a href="{{ route('complaints.show', $response->complaint) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Complaint
                </a>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger small mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('responses.update', $response) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="responded_by" class="form-label">Responded By <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="responded_by"
                                   name="responded_by"
                                   value="{{ old('responded_by', $response->responded_by) }}"
                                   class="form-control @error('responded_by') is-invalid @enderror"
                                   required>
                            @error('responded_by')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="response_date" class="form-label">Response Date &amp; Time <span class="text-danger">*</span></label>
                            <input type="datetime-local"
                                   id="response_date"
                                   name="response_date"
                                   value="{{ old('response_date', $response->response_date->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('response_date') is-invalid @enderror"
                                   required>
                            @error('response_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="response_message" class="form-label">Response Message <span class="text-danger">*</span></label>
                            <textarea id="response_message"
                                      name="response_message"
                                      rows="5"
                                      class="form-control @error('response_message') is-invalid @enderror"
                                      required>{{ old('response_message', $response->response_message) }}</textarea>
                            @error('response_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Update Response
                        </button>
                        <a href="{{ route('complaints.show', $response->complaint) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
