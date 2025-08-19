@extends('dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Edit Lab Master</h2>

    <form action="{{ route('lab-masters.update', $labMaster->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Important for updates --}}

        {{-- The form structure is the same as create.blade.php --}}
        {{-- Here we just pre-fill the values --}}

        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">Lab Master Details</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="lab_name" class="form-label">Lab Name</label>
                        <input type="text" class="form-control" id="lab_name" name="lab_name" value="{{ old('lab_name', $labMaster->lab_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="lab_short_name" class="form-label">Lab Short Name</label>
                        <input type="text" class="form-control" id="lab_short_name" name="lab_short_name" value="{{ old('lab_short_name', $labMaster->lab_short_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="lab_id" class="form-label">Lab ID</label>
                        <input type="text" class="form-control" id="lab_id" name="lab_id" value="{{ old('lab_id', $labMaster->lab_id) }}" required>
                    </div>
                    {{-- Add the rest of your form fields here, pre-filled like the examples above --}}
                    {{-- For example, for a radio button: --}}
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
             <div class="card-header"><h5 class="mb-0">Status</h5></div>
             <div class="card-body">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="status_active" value="1" {{ $labMaster->status == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="status_active">Active</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0" {{ $labMaster->status == 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="status_inactive">Inactive</label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('lab-masters.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">Update Lab</button>
        </div>
    </form>
</div>
@endsection
    