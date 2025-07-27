@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Renewal Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Renewal Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Renewal Statistics -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $summary['pending'] }}</h3>
                            <p>Pending Renewals</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $summary['approved'] }}</h3>
                            <p>Approved Renewals</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $summary['rejected'] }}</h3>
                            <p>Rejected Renewals</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $summary['overdue'] }}</h3>
                            <p>Overdue Reviews</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-filter"></i> Filters
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('renewals.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Create Renewal Application
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('renewals.index') }}" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="status" class="mr-2">Status:</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pending</option>
                                        <option value="APPROVED" {{ request('status') === 'APPROVED' ? 'selected' : '' }}>Approved</option>
                                        <option value="REJECTED" {{ request('status') === 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                                        <option value="REQUIRES_DOCUMENTS" {{ request('status') === 'REQUIRES_DOCUMENTS' ? 'selected' : '' }}>Requires Documents</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('renewals.index') }}" class="btn btn-outline-secondary ml-2">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Renewals Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-sync-alt"></i> Renewal Applications
                            </h3>
                        </div>
                        <div class="card-body">
                            @if($renewals->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>Current Scholarship</th>
                                                <th>Renewal Type</th>
                                                <th>Current Amount</th>
                                                <th>Requested Amount</th>
                                                <th>Status</th>
                                                <th>Review Deadline</th>
                                                <th>Reviewed By</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($renewals as $renewal)
                                                <tr class="{{ $renewal->review_deadline < now() && $renewal->status === 'PENDING' ? 'table-warning' : '' }}">
                                                    <td>
                                                        <strong>{{ $renewal->student_name }}</strong><br>
                                                        <small class="text-muted">{{ $renewal->student_phone }}</small>
                                                    </td>
                                                    <td>{{ $renewal->current_scholarship }}</td>
                                                    <td>
                                                        <span class="badge badge-info">
                                                            {{ str_replace('_', ' ', $renewal->renewal_type) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ number_format($renewal->current_amount, 2) }} BDT</td>
                                                    <td>{{ number_format($renewal->requested_amount, 2) }} BDT</td>
                                                    <td>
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
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($renewal->review_deadline)->format('M d, Y') }}
                                                        @if($renewal->review_deadline < now() && $renewal->status === 'PENDING')
                                                            <br><small class="text-danger">OVERDUE</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $renewal->reviewed_by_name ?? 'Not reviewed' }}</td>
                                                    <td>
                                                        <a href="{{ route('renewals.show', $renewal->id) }}" 
                                                           class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        @if($renewal->status === 'PENDING')
                                                            <a href="{{ route('renewals.show', $renewal->id) }}" 
                                                               class="btn btn-warning btn-sm">
                                                                <i class="fas fa-gavel"></i> Review
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    {{ $renewals->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-sync-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No renewal applications found</h5>
                                    <p class="text-muted">No renewal applications match your current filter criteria.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection