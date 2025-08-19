@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Lab Details</h2>
        <a href="{{ route('lab-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Lab Name:</strong><p>{{ $labMaster->lab_name }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Lab ID:</strong><p>{{ $labMaster->lab_id }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>City:</strong><p>{{ $labMaster->city_town_village }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Status:</strong>
                    <p>
                        @if($labMaster->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                </div>
                {{-- Add other fields as needed --}}
            </div>
        </div>
    </div>
</div>
@endsection
