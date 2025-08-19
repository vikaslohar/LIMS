@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Crop Master</h2>
        <a href="{{ route('crop-masters.create') }}" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Add Crop</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Common Name</th>
                        <th>Botanical Name</th>
                        <th>Family</th>
                        <th>Group</th>
                        <th>Type</th>
                        <th>NABL Scope</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($crops as $i => $crop)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $crop->crop_common_name }}</td>
                        <td>{{ $crop->crop_botanical_name }}</td>
                        <td>{{ $crop->crop_family }}</td>
                        <td>{{ $crop->crop_group }}</td>
                        <td>{{ $crop->crop_type }}</td>
                        <td>{{ $crop->nabl_scope }}</td>
                        <td>
                            @if($crop->status === 'Active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">No crop master records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
