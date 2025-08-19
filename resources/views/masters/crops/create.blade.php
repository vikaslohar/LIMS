@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Add Crop</h2>
        <a href="{{ route('crop-masters.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left me-2"></i>Back</a>
    </div>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('crop-masters.store') }}" method="POST" id="cropForm" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Crop Common Name</label>
                        <input type="text" class="form-control" name="crop_common_name" maxlength="100" value="{{ old('crop_common_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Crop Botanical Name</label>
                        <input type="text" class="form-control" name="crop_botanical_name" maxlength="150" value="{{ old('crop_botanical_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Crop Family</label>
                        <input type="text" class="form-control" name="crop_family" maxlength="100" value="{{ old('crop_family') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Crop Group</label>
                        <input type="text" class="form-control" name="crop_group" maxlength="150" value="{{ old('crop_group') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Crop Type</label>
                        <select class="form-select" name="crop_type" required>
                            <option value="">-- Select --</option>
                            <option value="Vegetable" {{ old('crop_type')=='Vegetable'?'selected':'' }}>Vegetable</option>
                            <option value="Field" {{ old('crop_type')=='Field'?'selected':'' }}>Field</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">NABL Scope</label>
                        <select class="form-select" name="nabl_scope" required>
                            <option value="">-- Select --</option>
                            <option value="Yes" {{ old('nabl_scope')=='Yes'?'selected':'' }}>Yes</option>
                            <option value="No" {{ old('nabl_scope')=='No'?'selected':'' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="">-- Select --</option>
                            <option value="Active" {{ old('status')=='Active'?'selected':'' }}>Active</option>
                            <option value="Inactive" {{ old('status')=='Inactive'?'selected':'' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
