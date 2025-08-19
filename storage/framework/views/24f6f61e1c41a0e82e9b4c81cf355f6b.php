<?php $__env->startSection('styles'); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    
    
    <style>
        .is-invalid .ts-control {
            border-color: #dc3545 !important;
        }
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: .25rem;
            font-size: .875em;
            color: #dc3545;
        }
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
        #drop-area-logo.is-invalid,
        #drop-area-nabl.is-invalid {
            border-color: #dc3545 !important;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Add New Lab Master</h2>
        <a href="<?php echo e(route('lab-masters.index')); ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
    <?php endif; ?>

    <form action="<?php echo e(route('lab-masters.store')); ?>" method="POST" enctype="multipart/form-data" id="createLabForm" novalidate>
        <?php echo csrf_field(); ?>

        
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">Lab Master Details</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4 form-group"><label for="lab_name" class="form-label">Lab Name</label><input type="text" class="form-control" id="lab_name" name="lab_name" value="<?php echo e(old('lab_name')); ?>"></div>
                    <div class="col-md-4 form-group"><label for="lab_short_name" class="form-label">Lab Short Name</label><input type="text" class="form-control" id="lab_short_name" name="lab_short_name" value="<?php echo e(old('lab_short_name')); ?>"></div>
                    <div class="col-md-4 form-group"><label for="lab_id" class="form-label">Lab ID</label><input type="text" class="form-control" id="lab_id" name="lab_id" value="<?php echo e(old('lab_id')); ?>"></div>
                    
                    
                    <div class="col-md-4 form-group"><label for="state" class="form-label">State</label><select id="state" name="state" placeholder="-- Select State --"><option value="">-- Select State --</option><option value="Maharashtra">Maharashtra</option><option value="Telangana">Telangana</option><option value="Punjab">Punjab</option></select></div>
                    <div class="col-md-4 form-group"><label for="district" class="form-label">District</label><select id="district" name="district" placeholder="-- Select District --"><option value="">-- Select District --</option><option value="Pune">Pune</option><option value="Hyderabad">Hyderabad</option><option value="Ludhiana">Ludhiana</option></select></div>
                    <div class="col-md-4 form-group"><label for="tehsil" class="form-label">Tehsil</label><select id="tehsil" name="tehsil" placeholder="-- Select Tehsil --"><option value="">-- Select Tehsil --</option><option value="Haveli">Haveli</option><option value="Serilingampally">Serilingampally</option><option value="Ludhiana (East)">Ludhiana (East)</option></select></div>

                    
                    <div class="col-md-4 form-group"><label for="city_town_village" class="form-label">City/Town/Village</label><input type="text" class="form-control" id="city_town_village" name="city_town_village" value="<?php echo e(old('city_town_village')); ?>"></div>
                    <div class="col-md-4 form-group"><label for="pin_code" class="form-label">Pin Code</label><input type="text" class="form-control" id="pin_code" name="pin_code" value="<?php echo e(old('pin_code')); ?>"></div>
                    <div class="col-md-4 form-group"><label for="pan_number" class="form-label">PAN Number</label><input type="text" class="form-control" id="pan_number" name="pan_number" value="<?php echo e(old('pan_number')); ?>"></div>
                    <div class="col-md-4 form-group"><label for="gst_number" class="form-label">GST Number</label><input type="text" class="form-control" id="gst_number" name="gst_number" value="<?php echo e(old('gst_number')); ?>"></div>
                    <div class="col-md-8 form-group"><label for="address" class="form-label">Full Address</label><textarea class="form-control" id="address" name="address" rows="3"><?php echo e(old('address')); ?></textarea></div>
                    <div class="col-md-12 form-group"><label class="form-label fw-bold">Upload Lab Logo</label><div id="drop-area-logo" class="border border-2 border-dashed rounded p-4 text-center bg-light" ondrop="handleDrop(event, 'logo')" ondragover="event.preventDefault()" onclick="document.getElementById('lab_logo').click()"><input type="file" id="lab_logo" name="lab_logo" accept="image/png,image/jpeg" class="d-none" onchange="handleFileSelect(event, 'logo')"><div id="upload-placeholder-logo"><i class="fa fa-cloud-upload fa-2x text-muted"></i><p class="mt-2 text-muted">Click or drag & drop<br><small>PNG, JPG (Max: 2MB)</small></p></div><div id="file-preview-logo" class="d-none text-start mt-3"><div class="d-flex align-items-center border rounded p-2 bg-white"><div id="file-icon-logo" class="me-2"></div><div class="flex-grow-1"><div id="file-name-logo" class="fw-bold small"></div><div id="file-size-logo" class="text-muted small"></div></div><button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeFile('logo')">Remove</button></div></div></div></div>
                </div>
            </div>
        </div>

        
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0">NABL Certification</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><label for="nabl_certificate_number" class="form-label">NABL Certificate Number</label><input type="text" class="form-control" id="nabl_certificate_number" name="nabl_certificate_number" value="<?php echo e(old('nabl_certificate_number')); ?>"></div>
                    <div class="col-md-4"><label for="nabl_issue_date" class="form-label">Issue Date</label><input type="date" class="form-control" id="nabl_issue_date" name="nabl_issue_date" value="<?php echo e(old('nabl_issue_date')); ?>"></div>
                    <div class="col-md-4"><label for="nabl_valid_upto" class="form-label">Valid Upto</label><input type="date" class="form-control" id="nabl_valid_upto" name="nabl_valid_upto" value="<?php echo e(old('nabl_valid_upto')); ?>"></div>
                    <div class="col-md-12 form-group"><label class="form-label fw-bold">Upload NABL Certificate</label><div id="drop-area-nabl" class="border border-2 border-dashed rounded p-4 text-center bg-light" ondrop="handleDrop(event, 'nabl')" ondragover="event.preventDefault()" onclick="document.getElementById('nabl_certificate').click()"><input type="file" id="nabl_certificate" name="nabl_certificate" accept="application/pdf,image/png,image/jpeg" class="d-none" onchange="handleFileSelect(event, 'nabl')"><div id="upload-placeholder-nabl"><i class="fa fa-cloud-upload fa-2x text-muted"></i><p class="mt-2 text-muted">Click or drag & drop<br><small>PDF, PNG, JPG (Max: 2MB)</small></p></div><div id="file-preview-nabl" class="d-none text-start mt-3"><div class="d-flex align-items-center border rounded p-2 bg-white"><div id="file-icon-nabl" class="me-2"></div><div class="flex-grow-1"><div id="file-name-nabl" class="fw-bold small"></div><div id="file-size-nabl" class="text-muted small"></div></div><button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeFile('nabl')">Remove</button></div></div></div></div>
                </div>
            </div>
        </div>
        
        
        <div class="card shadow-sm mb-4">
             <div class="card-header"><h5 class="mb-0">Status</h5></div>
             <div class="card-body"><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" id="status_active" value="1" checked><label class="form-check-label" for="status_active">Active</label></div><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="status" id="status_inactive" value="0"><label class="form-check-label" for="status_inactive">Inactive</label></div></div>
        </div>
        <div class="d-flex justify-content-end"><button type="reset" class="btn btn-secondary me-2">Reset</button><button type="submit" class="btn btn-success">Save Lab</button></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>


<script>
    // Wait until the entire page is loaded before running the script
    document.addEventListener('DOMContentLoaded', function() {
        // Get the main form element
        const form = document.getElementById("createLabForm");

        //======================================================================
        // 1. HELPER FUNCTIONS FOR VALIDATION
        //======================================================================

        /**
         * Displays a validation error message for a given field.
         * @param {HTMLElement} input - The form field element that has an error.
         * @param {string} message - The error message to display.
         */
        const showError = (input, message) => {
            const formGroup = input.closest(".form-group");
            if (!formGroup) return;

            // Add 'is-invalid' class to the input or its Tom-Select container
            if (input.tomselect) {
                formGroup.classList.add("is-invalid");
            } else {
                input.classList.add("is-invalid");
            }

            // Find or create the error message element
            let errorElement = formGroup.querySelector(".invalid-feedback");
            if (!errorElement) {
                errorElement = document.createElement("div");
                errorElement.className = "invalid-feedback";
                formGroup.appendChild(errorElement);
            }
            errorElement.textContent = message;
        };

        /**
         * Clears any validation error message for a given field.
         * @param {HTMLElement} input - The form field element to clear.
         */
        const clearError = (input) => {
            const formGroup = input.closest(".form-group");
            if (!formGroup) return;
            
            // Remove 'is-invalid' class from the input or its Tom-Select container
             if (input.tomselect) {
                formGroup.classList.remove("is-invalid");
            } else {
                input.classList.remove("is-invalid");
            }

            // Clear the error message text
            const errorElement = formGroup.querySelector(".invalid-feedback");
            if (errorElement) {
                errorElement.textContent = "";
            }
        };

        //======================================================================
        // 2. INITIALIZE SEARCHABLE DROPDOWNS (TOM SELECT)
        //======================================================================
        
        new TomSelect("#state", { create: false, sortField: { field: "text", direction: "asc" } });
        new TomSelect("#district", { create: false, sortField: { field: "text", direction: "asc" } });
        new TomSelect("#tehsil", { create: false, sortField: { field: "text", direction: "asc" } });

        //======================================================================
        // 3. VALIDATION RULES
        //======================================================================

        // A map containing all validation rules for each form field
        const validationRules = {
            'lab_name': [
                { check: val => val !== '', message: 'Lab Name is required.' },
                { check: val => /^[a-zA-Z\s.()]+$/.test(val), message: 'Invalid characters.' },
                { check: val => !/(.)\1{2,}/.test(val), message: 'Too many repeating characters.' },
                { check: val => val.length <= 100, message: 'Cannot exceed 100 characters.' }
            ],
            'lab_id': [
                { check: val => val !== '', message: 'Lab ID is required.' },
                { check: val => /^[a-zA-Z0-9]+$/.test(val), message: 'Only alphanumeric allowed.' },
                { check: val => val.length <= 10, message: 'Cannot exceed 10 characters.' }
            ],
            'lab_short_name': [
                { check: val => val !== '', message: 'Lab Short Name is required.' },
                { check: val => /^[a-zA-Z0-9\s-]+$/.test(val), message: 'Invalid characters.' },
                { check: val => !/(.)\1{2,}/.test(val), message: 'Too many repeating characters.' },
                { check: val => val.length <= 30, message: 'Cannot exceed 30 characters.' }
            ],
            'state': [{ check: val => val !== '', message: 'Please select a State.' }],
            'district': [{ check: val => val !== '', message: 'Please select a District.' }],
            'tehsil': [{ check: val => val !== '', message: 'Please select a Tehsil.' }],
            'city_town_village': [
                { check: val => val !== '', message: 'City is required.' },
                { check: val => /^[a-zA-Z\s]+$/.test(val), message: 'Only letters and spaces.' },
                { check: val => val.length <= 30, message: 'Cannot exceed 30 characters.' }
            ],
            'address': [
                { check: val => val !== '', message: 'Address is required.' },
                { check: val => /^[a-zA-Z0-9\s/.,-]+$/.test(val), message: 'Contains invalid characters.' },
                { check: val => val.length <= 300, message: 'Cannot exceed 300 characters.' }
            ],
            'pin_code': [
                { check: val => val !== '', message: 'PIN Code is required.' },
                { check: val => /^[1-9][0-9]{5}$/.test(val), message: 'Must be 6 digits, no leading 0.' },
                { check: val => !/(.)\1{5,}/.test(val), message: 'Invalid PIN pattern.' }
            ],
            'pan_number': [
                { check: val => val !== '', message: 'PAN Number is required.' },
                { check: val => /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(val.toUpperCase()), message: 'Invalid PAN format.' }
            ],
            'gst_number': [
                { check: val => val !== '', message: 'GST is required.' },
                { check: val => /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(val.toUpperCase()), message: 'Invalid GST format.' },
                { check: val => val.substring(2, 12).toUpperCase() === document.getElementById('pan_number').value.toUpperCase(), message: 'GST does not match PAN.' }
            ],
            'lab_logo': [
                { check: field => field.files.length > 0, message: 'Lab Logo is required.' },
                { check: field => field.files[0]?.size <= 2 * 1024 * 1024, message: 'Logo cannot exceed 2MB.' } // 2MB
            ],
            'nabl_certificate': [
                { check: field => !field.files.length || field.files[0].size <= 2 * 1024 * 1024, message: 'Certificate cannot exceed 2MB.' } // 2MB
            ]
        };

        //======================================================================
        // 4. MAIN VALIDATION LOGIC & EVENT LISTENERS
        //======================================================================

        /**
         * Validates a single field against its rules.
         * @param {HTMLElement} field - The form field to validate.
         * @returns {boolean} - True if valid, false otherwise.
         */
        const validateField = (field) => {
            const rules = validationRules[field.id];
            if (!rules) return true;

            clearError(field);
            
            for (const rule of rules) {
                // For file inputs, we check the field itself. For others, the trimmed value.
                const value = field.type === 'file' ? field : field.value.trim();
                if (!rule.check(value)) {
                    showError(field, rule.message);
                    return false;
                }
            }
            return true;
        };

        // Attach 'blur' event listeners to all inputs for real-time validation
        form.querySelectorAll("input, select, textarea").forEach(field => {
            field.addEventListener("blur", () => validateField(field));
            // Add a change listener for Tom Select dropdowns
            if (field.type === 'select-one' && field.tomselect) {
                field.tomselect.on('change', () => validateField(field));
            }
        });

        // Handle the form submission
        form.addEventListener("submit", function(e) {
            let isFormValid = true;
            // Validate all fields one last time before submitting
            Object.keys(validationRules).forEach(id => {
                const field = document.getElementById(id);
                if (field && !validateField(field)) {
                    isFormValid = false;
                }
            });

            // If any field is invalid, prevent form submission
            if (!isFormValid) {
                e.preventDefault();
                alert("Please correct the errors before submitting.");
            }
        });

        // Handle the reset button click
        form.querySelector('button[type="reset"]').addEventListener("click", () => {
            // Clear all validation errors
            form.querySelectorAll(".is-invalid").forEach(field => clearError(field));
            // Reset Tom Select dropdowns
            form.querySelectorAll("select").forEach(select => {
                if(select.tomselect) select.tomselect.clear();
            });
            // Reset file uploads
            removeFile("logo");
            removeFile("nabl");
        });
    });

    //======================================================================
    // 5. FILE UPLOAD & PREVIEW FUNCTIONS
    //======================================================================

    /** Handles file selection from the browse dialog. */
    function handleFileSelect(event, type) {
        const file = event.target.files[0];
        if (file) {
            showPreview(file, type);
            // Trigger validation for the file input
            document.getElementById(event.target.id).dispatchEvent(new Event('blur'));
        }
    }

    /** Handles file selection from a drag-and-drop action. */
    function handleDrop(event, type) {
        event.preventDefault(); // Prevent browser's default file handling
        const fileInput = document.getElementById(type === 'logo' ? 'lab_logo' : 'nabl_certificate');
        fileInput.files = event.dataTransfer.files;

        const file = event.dataTransfer.files[0];
        if (file) {
            showPreview(file, type);
            // Trigger validation for the file input
            fileInput.dispatchEvent(new Event('blur'));
        }
    }

    /** Shows a preview of the selected file. */
    function showPreview(file, type) {
        const previewId = `file-preview-${type}`;
        const placeholderId = `upload-placeholder-${type}`;
        const iconId = `file-icon-${type}`;
        const nameId = `file-name-${type}`;
        const sizeId = `file-size-${type}`;

        document.getElementById(placeholderId).classList.add("d-none");
        document.getElementById(previewId).classList.remove("d-none");
        document.getElementById(nameId).textContent = file.name;
        document.getElementById(sizeId).textContent = (file.size / 1024).toFixed(1) + " KB";

        // Show different icons based on file type
        if (file.type === "application/pdf") {
            document.getElementById(iconId).innerHTML = '<i class="fa fa-file-pdf text-danger fa-2x"></i>';
        } else if (file.type.startsWith("image/")) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(iconId).innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:40px;height:40px;object-fit:cover;" class="rounded">`;
            }
            reader.readAsDataURL(file);
        } else {
            document.getElementById(iconId).innerHTML = '<i class="fa fa-file text-secondary fa-2x"></i>';
        }
    }

    /** Clears the selected file and resets the uploader UI. */
    function removeFile(type) {
        const fileInput = document.getElementById(type === 'logo' ? 'lab_logo' : 'nabl_certificate');
        fileInput.value = ""; // Clear the file input

        document.getElementById(`file-preview-${type}`).classList.add("d-none");
        document.getElementById(`upload-placeholder-${type}`).classList.remove("d-none");
        
        // Re-validate the (now empty) file input
        fileInput.dispatchEvent(new Event('blur'));
    }
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\codebase\vnr-lims\resources\views/masters/labs/create.blade.php ENDPATH**/ ?>