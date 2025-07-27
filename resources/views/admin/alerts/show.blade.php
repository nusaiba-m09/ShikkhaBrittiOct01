@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Alert Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('alerts.index') }}">Alerts</a></li>
                        <li class="breadcrumb-item active">Alert #{{ $alert->id }}</li>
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
                                <i class="fas fa-bell"></i> {{ $alert->title }}
                            </h3>
                            <div class="card-tools">
                                <span class="badge {{ $alert->getPriorityBadgeClass() }}">
                                    {{ $alert->priority }} PRIORITY
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Alert Information</h5>
                                <p><strong>Alert Type:</strong> {{ str_replace('_', ' ', $alert->alert_type) }}</p>
                                <p><strong>Student:</strong> {{ $alert->student->name ?? 'N/A' }}</p>
                                <p><strong>Created:</strong> {{ $alert->created_at->format('M d, Y H:i A') }}</p>
                                @if($alert->deadline)
                                    <p><strong>Deadline:</strong> {{ $alert->deadline->format('M d, Y') }}</p>
                                @endif
                            </div>

                            <div class="form-group">
                                <label><strong>Message:</strong></label>
                                <div class="bg-light p-3 rounded">
                                    {{ $alert->message }}
                                </div>
                            </div>

                            @if($alert->admin_notes)
                                <div class="form-group">
                                    <label><strong>Admin Notes:</strong></label>
                                    <div class="bg-warning p-3 rounded">
                                        {{ $alert->admin_notes }}
                                    </div>
                                </div>
                            @endif

                            @if($alert->status === 'PENDING')
                                <form method="POST" action="{{ route('alerts.update', $alert) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label for="status">Update Status:</label>
                                        <select name="status" class="form-control" required>
                                            <option value="">Select Status...</option>
                                            <option value="REVIEWED">Mark as Reviewed</option>
                                            <option value="RESOLVED">Mark as Resolved</option>
                                            <option value="DISMISSED">Dismiss Alert</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="admin_notes">Admin Notes:</label>
                                        <textarea name="admin_notes" class="form-control" rows="3" 
                                                  placeholder="Add your notes about the action taken..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Alert
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Student Information -->
                    @if($alert->student)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user"></i> Student Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <p><strong>Name:</strong> {{ $alert->student->name }}</p>
                                <p><strong>Email:</strong> {{ $alert->student->email ?? 'Not provided' }}</p>
                                <p><strong>Phone:</strong> {{ $alert->student->phone ?? 'Not provided' }}</p>
                                @if($alert->student->dob)
                                    <p><strong>DOB:</strong> {{ \Carbon\Carbon::parse($alert->student->dob)->format('M d, Y') }}</p>
                                @endif
                                <p><strong>Academic Status:</strong> 
                                    <span class="badge badge-info">{{ $alert->student->scholarship_status ?? 'ACTIVE' }}</span>
                                </p>
                                
                                <div class="mt-3">
                                    <a href="{{ route('manage_applications_profile', $alert->student->id) }}" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> View Full Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-cogs"></i> Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            @if($alert->alert_type === 'RENEWAL_DUE')
                                <a href="#" class="btn btn-success btn-block mb-2">
                                    <i class="fas fa-check"></i> Process Renewal
                                </a>
                            @endif
                            
                            @if($alert->alert_type === 'SSC_COMPLETED' || $alert->alert_type === 'HSC_COMPLETED')
                                <a href="#" class="btn btn-warning btn-block mb-2">
                                    <i class="fas fa-graduation-cap"></i> Review Academic Progress
                                </a>
                            @endif
                            
                            <a href="{{ route('alerts.index') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-arrow-left"></i> Back to Alerts
                            </a>
                        </div>
                    </div>

                    <!-- Alert Status History -->
                    @if($alert->reviewed_at)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-history"></i> Status History
                                </h3>
                            </div>
                            <div class="card-body">
                                <p><strong>Reviewed by:</strong> {{ $alert->reviewedBy->name ?? 'N/A' }}</p>
                                <p><strong>Reviewed at:</strong> {{ $alert->reviewed_at->format('M d, Y H:i A') }}</p>
                                <p><strong>Current Status:</strong> 
                                    <span class="badge 
                                        @if($alert->status === 'PENDING') badge-warning
                                        @elseif($alert->status === 'RESOLVED') badge-success
                                        @elseif($alert->status === 'REVIEWED') badge-info
                                        @else badge-secondary
                                        @endif
                                    ">{{ $alert->status }}</span>
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection