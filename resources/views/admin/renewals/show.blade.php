@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Renewal Application Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('renewals.index') }}">Renewals</a></li>
                        <li class="breadcrumb-item active">Application #{{ $renewal->id }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <!-- Application Details -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-sync-alt"></i> Renewal Application Information
                            </h3>
                            <div class="card-tools">
                                <span class="badge 
                                    @if($renewal->status === 'PENDING') badge-warning
                                    @elseif($renewal->status === 'APPROVED') badge-success
                                    @elseif($renewal->status === 'REJECTED') badge-danger
                                    @elseif($renewal->status === 'REQUIRES_DOCUMENTS') badge-info
                                    @else badge-secondary
                                    @endif
                                ">
                                    {{ str_replace('_', ' ', $renewal->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><strong>Application Information</strong></h6>
                                    <p><strong>Application ID:</strong> #{{ $renewal->id }}</p>
                                    <p><strong>Academic Year:</strong> {{ $renewal->academic_year }}</p>
                                    <p><strong>Application Date:</strong> {{ \Carbon\Carbon::parse($renewal->created_at)->format('M d, Y') }}</p>
                                    @if($renewal->review_deadline)
                                    <p><strong>Review Deadline:</strong> 
                                        {{ \Carbon\Carbon::parse($renewal->review_deadline)->format('M d, Y') }}
                                        @if($renewal->review_deadline < now() && $renewal->status === 'PENDING')
                                            <span class="badge badge-danger ml-2">OVERDUE</span>
                                        @endif
                                    </p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h6><strong>Renewal Details</strong></h6>
                                    <p><strong>Renewal Type:</strong> 
                                        <span class="badge badge-info">{{ str_replace('_', ' ', $renewal->renewal_type) }}</span>
                                    </p>
                                    <p><strong>Current Amount:</strong> {{ number_format($renewal->current_amount, 2) }} BDT</p>
                                    <p><strong>Requested Amount:</strong> {{ number_format($renewal->requested_amount, 2) }} BDT</p>
                                    @if($renewal->current_amount != $renewal->requested_amount)
                                        <p><strong>Amount Change:</strong> 
                                            <span class="badge {{ $renewal->requested_amount > $renewal->current_amount ? 'badge-success' : 'badge-warning' }}">
                                                {{ $renewal->requested_amount > $renewal->current_amount ? '+' : '' }}{{ number_format($renewal->requested_amount - $renewal->current_amount, 2) }} BDT
                                            </span>
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <h6><strong>Current Scholarship</strong></h6>
                                    <p><strong>Title:</strong> {{ $renewal->current_scholarship ?? 'Not specified' }}</p>
                                    <p><strong>Level:</strong> {{ $renewal->current_level ?? 'Not specified' }}</p>
                                </div>
                                @if($renewal->requested_scholarship)
                                <div class="col-md-6">
                                    <h6><strong>Requested Scholarship</strong></h6>
                                    <p><strong>Title:</strong> {{ $renewal->requested_scholarship }}</p>
                                    <p><strong>Level:</strong> {{ $renewal->requested_level ?? 'Not specified' }}</p>
                                </div>
                                @endif
                            </div>

                            @if($renewal->renewal_reason)
                                <hr>
                                <div class="alert alert-info">
                                    <h6><strong>Renewal Reason:</strong></h6>
                                    <p>{{ $renewal->renewal_reason }}</p>
                                </div>
                            @endif

                            @if($renewal->admin_notes)
                                <hr>
                                <div class="alert alert-info">
                                    <h6><strong>Admin Notes:</strong></h6>
                                    <p>{{ $renewal->admin_notes }}</p>
                                </div>
                            @endif

                            @if($renewal->status === 'PENDING')
                                <hr>
                                <h6><strong>Admin Decision</strong></h6>
                                <form method="POST" action="{{ route('renewals.process', $renewal->id) }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="action">Decision:</label>
                                        <select name="action" class="form-control" required>
                                            <option value="">Select an action...</option>
                                            <option value="approve">Approve Renewal</option>
                                            <option value="reject">Reject Renewal</option>
                                            <option value="request_documents">Request Additional Documents</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="admin_notes">Admin Notes:</label>
                                        <textarea name="admin_notes" class="form-control" rows="3" 
                                                  placeholder="Provide notes about your decision..." required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-gavel"></i> Process Application
                                        </button>
                                        <a href="{{ route('renewals.index') }}" class="btn btn-secondary ml-2">
                                            <i class="fas fa-arrow-left"></i> Back to List
                                        </a>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Student Information -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user"></i> Student Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ $renewal->student_name }}</p>
                            <p><strong>Email:</strong> {{ $renewal->student_email ?? 'Not provided' }}</p>
                            <p><strong>Phone:</strong> {{ $renewal->student_phone ?? 'Not provided' }}</p>
                            
                            <div class="mt-3">
                                <a href="{{ route('renewals.index') }}" 
                                   class="btn btn-info btn-sm btn-block">
                                    <i class="fas fa-eye"></i> Back to Renewals
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Review History -->
                    @if($renewal->reviewed_by)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-history"></i> Review History
                                </h3>
                            </div>
                            <div class="card-body">
                                <p><strong>Reviewed by:</strong> User ID: {{ $renewal->reviewed_by }}</p>
                                @if($renewal->reviewed_at)
                                <p><strong>Reviewed at:</strong> {{ \Carbon\Carbon::parse($renewal->reviewed_at)->format('M d, Y H:i A') }}</p>
                                @endif
                                <p><strong>Status:</strong> 
                                    <span class="badge 
                                        @if($renewal->status === 'APPROVED') badge-success
                                        @elseif($renewal->status === 'REJECTED') badge-danger
                                        @elseif($renewal->status === 'REQUIRES_DOCUMENTS') badge-info
                                        @else badge-secondary
                                        @endif
                                    ">{{ str_replace('_', ' ', $renewal->status) }}</span>
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bolt"></i> Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="btn-group-vertical w-100">
                                <a href="{{ route('renewals.index') }}" class="btn btn-secondary mb-2">
                                    <i class="fas fa-list"></i> All Renewals
                                </a>
                                @if($renewal->status === 'PENDING')
                                <a href="{{ route('renewals.edit', $renewal->id) }}" class="btn btn-warning mb-2">
                                    <i class="fas fa-edit"></i> Edit Application
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const actionSelect = document.querySelector('select[name="action"]');
    const rejectionReasonGroup = document.getElementById('rejection_reason_group');
    
    if (actionSelect && rejectionReasonGroup) {
        actionSelect.addEventListener('change', function() {
            if (this.value === 'reject') {
                rejectionReasonGroup.style.display = 'block';
            } else {
                rejectionReasonGroup.style.display = 'none';
            }
        });
    }
});
</script>
@endsection