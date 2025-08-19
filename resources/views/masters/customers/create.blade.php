@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Add Customer</h2>
        <a href="{{ route('customer-masters.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left me-2"></i>Back</a>
    </div>
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul></div>
    @endif
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('customer-masters.store') }}" method="POST" id="customerForm" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" name="customer_name" maxlength="100" value="{{ old('customer_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Customer Short Name</label>
                        <input type="text" class="form-control" name="customer_short_name" maxlength="50" value="{{ old('customer_short_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Customer Classification</label>
                        <select class="form-select" name="customer_classification" required>
                            <option value="">-- Select --</option>
                            <option value="Company (Business Commercial)" {{ old('customer_classification')=='Company (Business Commercial)'?'selected':'' }}>Company (Business Commercial)</option>
                            <option value="NGO" {{ old('customer_classification')=='NGO'?'selected':'' }}>NGO</option>
                            <option value="Government" {{ old('customer_classification')=='Government'?'selected':'' }}>Government</option>
                            <option value="Private" {{ old('customer_classification')=='Private'?'selected':'' }}>Private</option>
                            <option value="Individual" {{ old('customer_classification')=='Individual'?'selected':'' }}>Individual</option>
                            <option value="Educational Institute" {{ old('customer_classification')=='Educational Institute'?'selected':'' }}>Educational Institute</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <input type="text" class="form-control" name="state" maxlength="100" value="{{ old('state') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">District</label>
                        <input type="text" class="form-control" name="district" maxlength="100" value="{{ old('district') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tehsil</label>
                        <input type="text" class="form-control" name="tehsil" maxlength="100" value="{{ old('tehsil') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City/Town/Village</label>
                        <input type="text" class="form-control" name="city_town_village" maxlength="50" value="{{ old('city_town_village') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PIN Code</label>
                        <input type="text" class="form-control" name="pin_code" maxlength="6" value="{{ old('pin_code') }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" maxlength="300" value="{{ old('address') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">GST Number</label>
                        <input type="text" class="form-control" name="gst_number" maxlength="15" value="{{ old('gst_number') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PAN</label>
                        <input type="text" class="form-control" name="pan" maxlength="10" value="{{ old('pan') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email_id" maxlength="100" value="{{ old('email_id') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Landline</label>
                        <input type="text" class="form-control" name="landline" maxlength="15" value="{{ old('landline') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Authorized Person</label>
                        <input type="text" class="form-control" name="authorized_person" maxlength="100" value="{{ old('authorized_person') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" name="mobile_number" maxlength="10" value="{{ old('mobile_number') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Transaction Type</label>
                        <select class="form-select" name="transaction_type" required>
                            <option value="">-- Select --</option>
                            <option value="Billable" {{ old('transaction_type')=='Billable'?'selected':'' }}>Billable</option>
                            <option value="Non-Billable" {{ old('transaction_type')=='Non-Billable'?'selected':'' }}>Non-Billable</option>
                        </select>
                    </div>
                    <div class="col-md-4">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById("customerForm");

    function showError(input, message) {
        input.classList.add("is-invalid");
        const formGroup = input.closest(".col-md-4, .col-md-6, .col-md-8");
        let errorElement = formGroup.querySelector(".invalid-feedback");
        if (!errorElement) {
            errorElement = document.createElement("div");
            errorElement.className = "invalid-feedback";
            formGroup.appendChild(errorElement);
        }
        errorElement.textContent = message;
    }

    function clearError(input) {
        input.classList.remove("is-invalid");
        const formGroup = input.closest(".col-md-4, .col-md-6, .col-md-8");
        const errorElement = formGroup.querySelector(".invalid-feedback");
        if (errorElement) errorElement.textContent = "";
    }

    const validateRules = {
        customer_name: [
            { check: v => v !== "", message: "Customer Name is required." },
            { check: v => /^[A-Za-z ]+$/.test(v), message: "Only alphabets and spaces allowed." },
            { check: v => v.length <= 100, message: "Cannot exceed 100 characters." },
            { check: v => !/(.)\1{2,}/.test(v), message: "Too many repeating characters." }
        ],
        customer_short_name: [
            { check: v => v !== "", message: "Customer Short Name is required." },
            { check: v => /^[A-Za-z ]+$/.test(v), message: "Alphabets and spaces only." },
            { check: v => v.length <= 50, message: "Cannot exceed 50 characters." }
        ],
        customer_classification: [
            { check: v => v !== "", message: "Customer Type is required." }
        ],
        state: [
            { check: v => v !== "", message: "State is required." }
        ],
        district: [
            { check: v => v !== "", message: "District is required." }
        ],
        tehsil: [
            { check: v => v !== "", message: "Tehsil is required." }
        ],
        city_town_village: [
            { check: v => v !== "", message: "City/Town/Village is required." },
            { check: v => /^[A-Za-z ]+$/.test(v), message: "Alphabets and spaces only." },
            { check: v => v.length <= 50, message: "Cannot exceed 50 characters." }
        ],
        address: [
            { check: v => v !== "", message: "Address is required." },
            { check: v => /^[a-zA-Z0-9\s\/\-,.]+$/.test(v), message: "Invalid characters in address." },
            { check: v => v.length <= 300, message: "Cannot exceed 300 characters." }
        ],
        pin_code: [
            { check: v => v !== "", message: "PIN Code is required." },
            { check: v => /^[1-9][0-9]{5}$/.test(v), message: "6 digits, cannot start with 0." },
            { check: v => !['000000','111111','222222','333333','444444','555555','666666','777777','888888','999999'].includes(v), message: "Invalid PIN pattern." }
        ],
        gst_number: [
            { check: v => !v || /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(v), message: "Invalid GST format." }
        ],
        pan: [
            { check: v => !v || /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(v.toUpperCase()), message: "Invalid PAN format." }
        ],
        email_id: [
            { check: v => !v || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v), message: "Invalid email address." },
            { check: v => !v || v.length <= 100, message: "Max 100 characters." }
        ],
        landline: [
            { check: v => !v || /^[0-9-]{6,15}$/.test(v), message: "Invalid landline number." }
        ],
        authorized_person: [
            { check: v => !v || /^[A-Za-z ]+$/.test(v), message: "Alphabets and spaces only." },
            { check: v => !v || v.length <= 100, message: "Cannot exceed 100 characters." }
        ],
        mobile_number: [
            { check: v => !v || (/^[6-9][0-9]{9}$/).test(v), message: "Mobile must be 10 digits & start with 6/7/8/9." }
        ],
        transaction_type: [
            { check: v => v !== "", message: "Transaction Type is required." }
        ],
        status: [
            { check: v => v !== "", message: "Status is required." }
        ]
    };

    function validateField(input) {
        const fieldRules = validateRules[input.name];
        if (!fieldRules) return true;
        clearError(input);
        let value = input.value.trim();

        for (let rule of fieldRules) {
            if (!rule.check(value)) {
                showError(input, rule.message);
                return false;
            }
        }
        return true;
    }

    form.querySelectorAll("input, select, textarea").forEach(input => {
        input.addEventListener("blur", () => validateField(input));
    });

    form.addEventListener("submit", function(e) {
        let isValid = true;
        Object.keys(validateRules).forEach(field => {
            const input = form.elements[field];
            if (input && !validateField(input)) isValid = false;
        });
        if (!isValid) {
            e.preventDefault();
            alert("Please correct all errors before submitting.");
        }
    });

    form.querySelector('button[type="reset"]').addEventListener("click", () => {
        form.querySelectorAll(".is-invalid").forEach(input => clearError(input));
    });
});
</script>
@endpush
