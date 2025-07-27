@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create New Alert</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('alerts.index') }}">Alerts</a></li>
                        <li class="breadcrumb-item active">Create Alert</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-plus"></i> Create New Alert
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('alerts.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="student_id">Student <span class="text-danger">*</span></label>
                                            <select name="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                                                <option value="">Select Student...</option>
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }} ({{ $student->phone ?? 'No phone' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('student_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="alert_type">Alert Type <span class="text-danger">*</span></label>
                                            <select name="alert_type" class="form-control @error('alert_type') is-invalid @enderror" required>
                                                <option value="">Select Alert Type...</option>
                                                <option value="RENEWAL_DUE" {{ old('alert_type') == 'RENEWAL_DUE' ? 'selected' : '' }}>Renewal Due</option>
                                                <option value="SSC_COMPLETED" {{ old('alert_type') == 'SSC_COMPLETED' ? 'selected' : '' }}>SSC Completed</option>
                                                <option value="HSC_COMPLETED" {{ old('alert_type') == 'HSC_COMPLETED' ? 'selected' : '' }}>HSC Completed</option>
                                                <option value="POOR_PERFORMANCE" {{ old('alert_type') == 'POOR_PERFORMANCE' ? 'selected' : '' }}>Poor Performance</option>
                                                <option value="GRADUATION_COMPLETED" {{ old('alert_type') == 'GRADUATION_COMPLETED' ? 'selected' : '' }}>Graduation Completed</option>
                                                <option value="LEVEL_UPGRADE_REQUEST" {{ old('alert_type') == 'LEVEL_UPGRADE_REQUEST' ? 'selected' : '' }}>Level Upgrade Request</option>
                                                <option value="DOCUMENT_MISSING" {{ old('alert_type') == 'DOCUMENT_MISSING' ? 'selected' : '' }}>Document Missing</option>
                                            </select>
                                            @error('alert_type')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="priority">Priority <span class="text-danger">*</span></label>
                                            <select name="priority" class="form-control @error('priority') is-invalid @enderror" required>
                                                <option value="">Select Priority...</option>
                                                <option value="LOW" {{ old('priority') == 'LOW' ? 'selected' : '' }}>
                                                    <span class="badge badge-secondary">LOW</span> Low Priority
                                                </option>
                                                <option value="MEDIUM" {{ old('priority') == 'MEDIUM' ? 'selected' : '' }}>
                                                    <span class="badge badge-info">MEDIUM</span> Medium Priority
                                                </option>
                                                <option value="HIGH" {{ old('priority') == 'HIGH' ? 'selected' : '' }}>
                                                    <span class="badge badge-warning">HIGH</span> High Priority
                                                </option>
                                                <option value="CRITICAL" {{ old('priority') == 'CRITICAL' ? 'selected' : '' }}>
                                                    <span class="badge badge-danger">CRITICAL</span> Critical Priority
                                                </option>
                                            </select>
                                            @error('priority')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deadline">Deadline (Optional)</label>
                                            <input type="date" 
                                                   name="deadline" 
                                                   class="form-control @error('deadline') is-invalid @enderror" 
                                                   value="{{ old('deadline') }}"
                                                   min="{{ date('Y-m-d') }}">
                                            @error('deadline')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <small class="form-text text-muted">Set a deadline for this alert if applicable</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="title">Alert Title <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="title" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           value="{{ old('title') }}" 
                                           placeholder="Enter a descriptive title for this alert"
                                           required>
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="message">Alert Message <span class="text-danger">*</span></label>
                                    <textarea name="message" 
                                              class="form-control @error('message') is-invalid @enderror" 
                                              rows="4" 
                                              placeholder="Describe the issue and what action needs to be taken..."
                                              required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Create Alert
                                    </button>
                                    <a href="{{ route('alerts.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fas fa-times"></i> Cancel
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
                                <i class="fas fa-info-circle"></i> Alert Guidelines
                            </h3>
                        </div>
                        <div class="card-body">
                            <h6><strong>Priority Levels:</strong></h6>
                            <ul class="list-unstyled">
                                <li><span class="badge badge-danger">CRITICAL</span> - Immediate action required</li>
                                <li><span class="badge badge-warning">HIGH</span> - Action needed within 24 hours</li>
                                <li><span class="badge badge-info">MEDIUM</span> - Action needed within a week</li>
                                <li><span class="badge badge-secondary">LOW</span> - General information</li>
                            </ul>

                            <h6><strong>Alert Types:</strong></h6>
                            <ul class="small">
                                <li><strong>Renewal Due:</strong> Student scholarship needs renewal review</li>
                                <li><strong>SSC/HSC Completed:</strong> Student finished major academic milestone</li>
                                <li><strong>Poor Performance:</strong> Academic performance concerns</li>
                                <li><strong>Graduation:</strong> Student completed studies</li>
                                <li><strong>Level Upgrade:</strong> Student moving to higher education level</li>
                                <li><strong>Document Missing:</strong> Required documents not submitted</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection