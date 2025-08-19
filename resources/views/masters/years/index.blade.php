@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Year Master</h2>
        <a href="{{ route('year-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i>Add Year
        </a>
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
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($years as $i => $y)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $y->year }}</td>
                        <td>
                            @if($y->status === 'Active')
                                <span class="badge bg-success">Active</span>
                            @elseif($y->status === 'Upcoming')
                                <span class="badge bg-info text-dark">Upcoming</span>
                            @else
                                <span class="badge bg-secondary">Closed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center">No year master records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
