@extends('layouts.app')

@section('title', 'Response Details')
@section('page_title', 'Response Details')
@section('page_subtitle', 'Logged against complaint ' . $response->complaint->complaint_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span>
                    <a href="{{ route('complaints.show', $response->complaint) }}" class="complaint-code me-2">
                        {{ $response->complaint->complaint_number }}
                    </a>
                    <span class="fw-semibold">{{ $response->complaint->subject }}</span>
                </span>
                <div class="d-flex gap-2">
                    <a href="{{ route('responses.edit', $response) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('responses.index') }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>All Responses
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 small mb-4">
                    <div class="col-12 col-sm-4">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Customer</div>
                        <div class="fw-semibold mt-1">{{ $response->complaint->customer->customer_name }}</div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Responded By</div>
                        <div class="fw-semibold mt-1">{{ $response->responded_by }}</div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="text-muted fw-semibold text-uppercase" style="font-size:0.7rem;">Response Date</div>
                        <div class="fw-semibold mt-1">{{ $response->response_date->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                <div class="p-3 rounded-3 bg-light border mb-4" style="white-space: pre-line;">{{ $response->response_message }}</div>

                <a href="{{ route('complaints.show', $response->complaint) }}" class="btn btn-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Open Full Complaint Ticket
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
