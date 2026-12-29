@extends('layouts.app')

@section('title', 'Add Response')
@section('page_title', 'Add Response')
@section('page_subtitle', 'Log a response against an existing complaint.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-reply-fill text-primary me-2"></i>New Complaint Response</span>
                <a href="{{ route('responses.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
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

                <form action="{{ route('responses.store') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="redirect_to" value="index">

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="complaint_id" class="form-label">Complaint <span class="text-danger">*</span></label>
                            <select id="complaint_id"
                                    name="complaint_id"
                                    class="form-select @error('complaint_id') is-invalid @enderror"
                                    required>
                                <option value="">— Select Complaint —</option>
                                @foreach ($complaints as $complaint)
                                    <option value="{{ $complaint->id }}"
                                        {{ (string) old('complaint_id', $selectedComplaintId) === (string) $complaint->id ? 'selected' : '' }}>
                                        {{ $complaint->complaint_number }} — {{ $complaint->subject }} ({{ $complaint->customer->customer_name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('complaint_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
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
                            <label for="response_date" class="form-label">Response Date &amp; Time</label>
                            <input type="datetime-local"
                                   id="response_date"
                                   name="response_date"
                                   value="{{ old('response_date', now()->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('response_date') is-invalid @enderror">
                            @error('response_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="new_status" class="form-label">Update Status</label>
                            <select id="new_status" name="new_status" class="form-select">
                                <option value="">Keep current status</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('new_status') === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="response_message" class="form-label">Response Message <span class="text-danger">*</span></label>
                            <textarea id="response_message"
                                      name="response_message"
                                      rows="5"
                                      class="form-control @error('response_message') is-invalid @enderror"
                                      placeholder="Write your response to the customer's complaint..."
                                      required>{{ old('response_message') }}</textarea>
                            @error('response_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i>Save Response
                        </button>
                        <button type="reset" class="btn btn-light border px-3">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                        </button>
                        <a href="{{ route('responses.index') }}" class="btn btn-outline-secondary ms-auto">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
