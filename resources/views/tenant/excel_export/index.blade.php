@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-excel mr-2"></i>
                        Export Student Data to Excel
                    </h3>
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
                            <form action="{{ route('excel_export.process') }}" method="POST">
                                @csrf
                                
                                <div class="form-group">
                                    <label for="export_type">
                                        <i class="fas fa-filter mr-1"></i>
                                        Export Type *
                                    </label>
                                    <select class="form-control @error('export_type') is-invalid @enderror" id="export_type" name="export_type" required>
                                        <option value="">Select Export Type</option>
                                        <option value="all" {{ old('export_type') == 'all' ? 'selected' : '' }}>
                                            All Students ({{ $totalStudents }} records)
                                        </option>
                                        <option value="with_applications" {{ old('export_type') == 'with_applications' ? 'selected' : '' }}>
                                            Students with Applications ({{ $studentsWithApplications }} records)
                                        </option>
                                        <option value="with_accounts" {{ old('export_type') == 'with_accounts' ? 'selected' : '' }}>
                                            Students with Bank Accounts ({{ $studentsWithAccounts }} records)
                                        </option>
                                        <option value="with_addresses" {{ old('export_type') == 'with_addresses' ? 'selected' : '' }}>
                                            Students with Addresses ({{ $studentsWithAddresses }} records)
                                        </option>
                                    </select>
                                    @error('export_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-link mr-1"></i>
                                        Include Related Data Sheets
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="applications" name="include_relationships[]" value="applications" {{ in_array('applications', old('include_relationships', [])) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="applications">
                                                    <i class="fas fa-graduation-cap mr-1"></i>
                                                    Applications Sheet
                                                </label>
                                                <small class="form-text text-muted">Scholarship applications and approval details</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="addresses" name="include_relationships[]" value="addresses" {{ in_array('addresses', old('include_relationships', [])) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="addresses">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                                    Addresses Sheet
                                                </label>
                                                <small class="form-text text-muted">Present and permanent addresses</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="accounts" name="include_relationships[]" value="accounts" {{ in_array('accounts', old('include_relationships', [])) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="accounts">
                                                    <i class="fas fa-university mr-1"></i>
                                                    Bank Accounts Sheet
                                                </label>
                                                <small class="form-text text-muted">Bank account and payment details</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="degrees" name="include_relationships[]" value="degrees" {{ in_array('degrees', old('include_relationships', [])) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="degrees">
                                                    <i class="fas fa-certificate mr-1"></i>
                                                    Academic Degrees Sheet
                                                </label>
                                                <small class="form-text text-muted">Academic background and current studies</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-download mr-1"></i>
                                        Export to Excel
                                    </button>
                                    <a href="{{ route('csv_import.index') }}" class="btn btn-primary btn-lg ml-2">
                                        <i class="fas fa-upload mr-1"></i>
                                        Import CSV
                                    </a>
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
                                        Export Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <h6><strong>Available Sheets:</strong></h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success mr-1"></i> <strong>Students</strong> - Main student information</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> <strong>Applications</strong> - Scholarship applications</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> <strong>Addresses</strong> - Present & permanent addresses</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> <strong>Accounts</strong> - Bank account details</li>
                                        <li><i class="fas fa-check text-success mr-1"></i> <strong>Degrees</strong> - Academic information</li>
                                    </ul>

                                    <h6><strong>Export Features:</strong></h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-star text-warning mr-1"></i> Professional Excel formatting</li>
                                        <li><i class="fas fa-star text-warning mr-1"></i> Auto-sized columns</li>
                                        <li><i class="fas fa-star text-warning mr-1"></i> Styled headers</li>
                                        <li><i class="fas fa-star text-warning mr-1"></i> Multiple sheets</li>
                                        <li><i class="fas fa-star text-warning mr-1"></i> Relationship tracking</li>
                                    </ul>

                                    <div class="alert alert-info mt-3">
                                        <h6><i class="fas fa-lightbulb mr-1"></i> Tips:</h6>
                                        <ul class="mb-0">
                                            <li>Select "All Students" to see complete data structure</li>
                                            <li>Check relationship sheets to understand data links</li>
                                            <li>Use this export to analyze current data before CSV import</li>
                                            <li>Excel file will be automatically downloaded</li>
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
    // Form validation
    $('form').submit(function() {
        var exportType = $('#export_type').val();
        if (!exportType) {
            alert('Please select an export type.');
            return false;
        }

        return confirm('Are you sure you want to export the data? This may take a few moments for large datasets.');
    });

    // Auto-select all relationships when "All Students" is selected
    $('#export_type').change(function() {
        if ($(this).val() === 'all') {
            $('input[name="include_relationships[]"]').prop('checked', true);
        }
    });
});
</script>
@endsection