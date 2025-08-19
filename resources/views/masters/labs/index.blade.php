@extends('dashboard')

@section('styles')
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Lab Master List</h2>
        <a href="{{ route('lab-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i>Add New Lab
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table id="labMastersTable" class="table table-striped table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>Lab ID</th>
                        <th>Lab Name</th>
                        <th>City</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labs as $lab)
                    <tr>
                        <td>{{ $lab->lab_id }}</td>
                        <td>{{ $lab->lab_name }}</td>
                        <td>{{ $lab->city_town_village }}</td>
                        <td>
                            @if($lab->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('lab-masters.show', $lab->id) }}" class="btn btn-sm btn-info" title="View"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('lab-masters.edit', $lab->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('lab-masters.destroy', $lab->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this lab?')"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {{-- jQuery (required for DataTables) --}}
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    {{-- DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Initialize DataTables
        $(document).ready(function() {
            $('#labMastersTable').DataTable();
        });
    </script>
@endsection
