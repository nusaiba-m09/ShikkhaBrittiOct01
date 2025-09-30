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
        .year-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .year-info h4 {
            margin: 0;
            font-weight: bold;
        }
        .year-info p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        .status-info {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .status-info h6 {
            color: #1976d2;
            margin-bottom: 0.5rem;
        }
        .status-info ul {
            margin-bottom: 0;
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
                                    <i class="fas fa-edit"></i> Edit Yearly Statement - {{ $yearlyStatement->year }}
                                </h1>
                                <a href="{{ route('yearly_statements.show', $yearlyStatement->id) }}" class="btn btn-secondary shadow-sm">
                                    <i class="fa fa-arrow-left mr-2"></i>Back to Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit"></i> Edit Yearly Statement
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('yearly_statements.update', $yearlyStatement->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="year-info">
                                    <h4>Year {{ $yearlyStatement->year }}</h4>
                                    <p>Editing yearly statement for {{ $yearlyStatement->year }}</p>
                                </div>

                                <div class="form-section">
                                    <h5><i class="fas fa-sticky-note"></i> Notes</h5>
                                    <div class="form-group">
                                        <label for="notes" class="form-label">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                                  rows="4" placeholder="Enter any additional notes or comments about this yearly statement...">{{ old('notes', $yearlyStatement->notes) }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Optional notes that will be included with the yearly statement.
                                        </small>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h5><i class="fas fa-flag"></i> Status</h5>
                                    <div class="form-group">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                            @foreach(\App\Models\YearlyStatement::getStatuses() as $value => $label)
                                                <option value="{{ $value }}" {{ old('status', $yearlyStatement->status) == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Change the status of this yearly statement. Once finalized, it cannot be modified.
                                        </small>
                                    </div>
                                </div>

                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save mr-2"></i>Update Yearly Statement
                                    </button>
                                    <a href="{{ route('yearly_statements.show', $yearlyStatement->id) }}" class="btn btn-secondary btn-lg ml-2">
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
                                <i class="fas fa-info-circle"></i> Current Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="status-info">
                                <h6><i class="fas fa-info-circle"></i> Current Status:</h6>
                                <p class="mb-0">
                                    <span class="badge badge-{{ $yearlyStatement->status === 'FINALIZED' ? 'success' : ($yearlyStatement->status === 'DRAFT' ? 'warning' : 'secondary') }}">
                                        {{ $yearlyStatement->status }}
                                    </span>
                                </p>
                            </div>

                            <div class="alert alert-info">
                                <h6><i class="fas fa-lightbulb"></i> Status Information:</h6>
                                <ul class="mb-0">
                                    <li><strong>Draft:</strong> Can be edited and regenerated</li>
                                    <li><strong>Finalized:</strong> Cannot be modified</li>
                                    <li><strong>Archived:</strong> Historical record</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Important:</h6>
                                <ul class="mb-0">
                                    <li>Once finalized, the statement cannot be edited</li>
                                    <li>You can still regenerate data if status is Draft</li>
                                    <li>Review all data before finalizing</li>
                                </ul>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Quick Stats</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-right">
                                                <h5 class="text-primary">{{ number_format($yearlyStatement->total_amount, 0) }}</h5>
                                                <small class="text-muted">Total Amount</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="text-success">{{ $yearlyStatement->total_students }}</h5>
                                            <small class="text-muted">Students</small>
                                        </div>
                                    </div>
                                </div>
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
            // Status change warning
            $('#status').on('change', function() {
                const selectedStatus = $(this).val();
                const currentStatus = '{{ $yearlyStatement->status }}';
                
                if (selectedStatus === 'FINALIZED' && currentStatus !== 'FINALIZED') {
                    if (!confirm('Are you sure you want to finalize this yearly statement? Once finalized, it cannot be modified.')) {
                        $(this).val(currentStatus);
                    }
                }
            });

            // Form submission confirmation
            $('form').on('submit', function(e) {
                const selectedStatus = $('#status').val();
                const currentStatus = '{{ $yearlyStatement->status }}';
                
                if (selectedStatus !== currentStatus) {
                    if (!confirm('Are you sure you want to update this yearly statement?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
@endsection
