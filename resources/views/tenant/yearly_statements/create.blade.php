@extends('layouts.dashboard_layout')
@section('custom_style')
    <style>
        .form-section {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-section h5 {
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        .year-preview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .year-preview h4 {
            margin: 0;
            font-weight: bold;
        }
        .year-preview p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
    </style>
@endsection

@section('page_errors')
    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid px-lg-4">
            <div class="row">
                <div class="col-md-12 mt-lg-4 mt-4">
                    <!-- Page Heading -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                <h1 class="h2 mb-0 text-gray-800 text-info font-weight-bold">
                                    <i class="fas fa-plus-circle"></i> Create New Yearly Statement
                                </h1>
                                <a href="{{ route('yearly_statements.index') }}" class="btn btn-secondary shadow-sm">
                                    <i class="fa fa-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calendar-plus"></i> Yearly Statement Details
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('yearly_statements.store') }}" method="POST">
                                @csrf
                                
                                <div class="form-section">
                                    <h5><i class="fas fa-calendar"></i> Year Selection</h5>
                                    <div class="form-group">
                                        <label for="year" class="form-label">Select Year <span class="text-danger">*</span></label>
                                        <select name="year" id="year" class="form-control @error('year') is-invalid @enderror" required>
                                            <option value="">Choose a year...</option>
                                            @foreach($availableYears as $year)
                                                <option value="{{ $year }}" {{ old('year') == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Select the year for which you want to create a yearly statement. 
                                            Only years with existing monthly statements are available.
                                        </small>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h5><i class="fas fa-sticky-note"></i> Additional Information</h5>
                                    <div class="form-group">
                                        <label for="notes" class="form-label">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                                  rows="4" placeholder="Enter any additional notes or comments about this yearly statement...">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Optional notes that will be included with the yearly statement.
                                        </small>
                                    </div>
                                </div>

                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-calendar-plus mr-2"></i>Create Yearly Statement
                                    </button>
                                    <a href="{{ route('yearly_statements.index') }}" class="btn btn-secondary btn-lg ml-2">
                                        <i class="fas fa-times mr-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle"></i> Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-lightbulb"></i> How it works:</h6>
                                <ul class="mb-0">
                                    <li>Select a year that has monthly statements</li>
                                    <li>The system will automatically aggregate all monthly data</li>
                                    <li>You can edit and regenerate the statement later</li>
                                    <li>Once finalized, the statement cannot be modified</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Important:</h6>
                                <ul class="mb-0">
                                    <li>Make sure all monthly statements are complete</li>
                                    <li>Review the data before finalizing</li>
                                    <li>You can regenerate data if monthly statements change</li>
                                </ul>
                            </div>

                            <div id="year-preview" class="year-preview" style="display: none;">
                                <h4 id="preview-year"></h4>
                                <p id="preview-info"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('extra_js')
    <script>
        $(document).ready(function() {
            // Year selection change handler
            $('#year').on('change', function() {
                const selectedYear = $(this).val();
                const preview = $('#year-preview');
                const previewYear = $('#preview-year');
                const previewInfo = $('#preview-info');
                
                if (selectedYear) {
                    previewYear.text('Year ' + selectedYear);
                    previewInfo.text('Creating yearly statement for ' + selectedYear + '. This will aggregate all monthly statements for this year.');
                    preview.show();
                } else {
                    preview.hide();
                }
            });

            // Form submission confirmation
            $('form').on('submit', function(e) {
                const selectedYear = $('#year').val();
                if (selectedYear) {
                    if (!confirm('Are you sure you want to create a yearly statement for ' + selectedYear + '?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
@endsection
