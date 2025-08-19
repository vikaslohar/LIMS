@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Add Year</h2>
        <a href="{{ route('year-masters.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left me-2"></i>Back</a>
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
            <form action="{{ route('year-masters.store') }}" method="POST" id="yearForm" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Year</label>
                        <select class="form-select" name="year" id="year">
                            <option value="">-- Select --</option>
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            Starts from 2025. @if($active) Upcoming must be {{ $active->year + 1 }}. @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="status">
                            <option value="">-- Select --</option>
                            <option value="Active" {{ old('status')==='Active'?'selected':'' }}>Active</option>
                            <option value="Closed" {{ old('status')==='Closed'?'selected':'' }}>Closed</option>
                            <option value="Upcoming" {{ old('status')==='Upcoming'?'selected':'' }}>Upcoming</option>
                        </select>
                        <div class="form-text">Options: Active, Closed, Upcoming</div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const status = document.getElementById('status');
    const year = document.getElementById('year');
    @if($active)
    status.addEventListener('change', () => {
        const selected = status.value;
        const nextAllowed = {{ $active->year + 1 }};
        if (selected === 'Upcoming' && parseInt(year.value) !== nextAllowed) {
            alert('Upcoming year must be ' + nextAllowed + '.');
        }
        if (selected === 'Closed' && parseInt(year.value) === {{ $active->year }}) {
            alert('Closing the active year is allowed only on 31-Dec-{{ $active->year }} (server-side enforced).');
        }
    });
    @endif
});
</script>
@endpush
