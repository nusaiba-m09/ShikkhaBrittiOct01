@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-csv mr-2"></i>
                        Bulk Import Scholarship Applicants
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('csv_import.template') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download mr-1"></i>
                            Download Template
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h5><i class="icon fas fa-check"></i> Success!</h5>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h5><i class="icon fas fa-ban"></i> Error!</h5>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <form action="{{ route('csv_import.process') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="form-group">
                                    <label for="csv_file">
                                        <i class="fas fa-file-upload mr-1"></i>
                                        Select CSV File
                                    </label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="csv_file" name="csv_file" accept=".csv,.txt" required>
                                            <label class="custom-file-label" for="csv_file">Choose file</label>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        Maximum file size: 2MB. File must be in CSV format with headers.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="scholarship_id">
                                        <i class="fas fa-graduation-cap mr-1"></i>
                                        Scholarship *
                                    </label>
                                    <select class="form-control @error('scholarship_id') is-invalid @enderror" id="scholarship_id" name="scholarship_id" required>
                                        <option value="">Select Scholarship</option>
                                        @foreach($scholarships as $scholarship)
                                            <option value="{{ $scholarship->id }}" {{ old('scholarship_id') == $scholarship->id ? 'selected' : '' }}>
                                                {{ $scholarship->scholarship_title }} (ID: {{ $scholarship->id }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('scholarship_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="default_mentor_id">
                                        <i class="fas fa-user-tie mr-1"></i>
                                        Default Mentor (Optional)
                                    </label>
                                    <select class="form-control @error('default_mentor_id') is-invalid @enderror" id="default_mentor_id" name="default_mentor_id">
                                        <option value="">Select Default Mentor</option>
                                        @foreach($mentors as $mentor)
                                            <option value="{{ $mentor->id }}" {{ old('default_mentor_id') == $mentor->id ? 'selected' : '' }}>
                                                {{ $mentor->user->name ?? 'Unknown' }} (ID: {{ $mentor->id }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        If not specified in CSV, this mentor will be assigned to all applicants.
                                    </small>
                                    @error('default_mentor_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-upload mr-1"></i>
                                        Import Applicants
                                    </button>
                                    <a href="{{ route('manage_applications_scholarships_index') }}" class="btn btn-secondary btn-lg ml-2">
                                        <i class="fas fa-arrow-left mr-1"></i>
                                        Back to Applications
                                    </a>
                                </div>
                            </form>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Import Instructions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <h6><strong>Required Fields:</strong></h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success mr-1"></i> Student ID (SID)</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Student Name</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Phone</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Gender</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Father Name</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Mother Name</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Scholarship ID</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Approved Amount</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Approval Cost</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> From Date</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> To Date</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> Pay To</li>
                                    </ul>

                                    <h6><strong>Optional Fields:</strong></h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-info text-info mr-1"></i> Email</li>
                                        <li><i class="fas fa-info text-info mr-1"></i> Date of Birth</li>
                                        <li><i class="fas fa-info text-info mr-1"></i> Address Information</li>
                                        <li><i class="fas fa-info text-info mr-1"></i> Account Details</li>
                                        <li><i class="fas fa-info text-info mr-1"></i> Reference Information</li>
                                    </ul>

                                    <div class="alert alert-warning mt-3">
                                        <h6><i class="fas fa-exclamation-triangle mr-1"></i> Important Notes:</h6>
                                        <ul class="mb-0">
                                            <li>Each student will be automatically approved for the selected scholarship</li>
                                            <li>Student accounts will be created if email is provided</li>
                                            <li>Bank accounts will be created for payment processing</li>
                                            <li>Duplicate Student IDs will be rejected</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Update file input label
    $('input[type="file"]').change(function(e){
        var fileName = e.target.files[0].name;
        $(this).next('.custom-file-label').html(fileName);
    });

    // Form validation
    $('form').submit(function() {
        var fileInput = $('#csv_file')[0];
        if (fileInput.files.length === 0) {
            alert('Please select a CSV file.');
            return false;
        }

        var scholarshipId = $('#scholarship_id').val();
        if (!scholarshipId) {
            alert('Please select a scholarship.');
            return false;
        }

        return confirm('Are you sure you want to import the CSV file? This will create new scholarship applicants.');
    });
});
</script>
@endsection