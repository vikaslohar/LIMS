@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Customer Master</h2>
        <a href="{{ route('customer-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i>Add Customer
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
                        <th>Name</th>
                        <th>Short Name</th>
                        <th>Type</th>
                        <th>City</th>
                        <th>PIN</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $i => $customer)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $customer->customer_name }}</td>
                        <td>{{ $customer->customer_short_name }}</td>
                        <td>{{ $customer->customer_classification }}</td>
                        <td>{{ $customer->city_town_village }}</td>
                        <td>{{ $customer->pin_code }}</td>
                        <td>
                            @if($customer->status === 'Active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No customer records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
