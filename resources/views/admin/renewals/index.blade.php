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
                <div class="col-lg-4 col-6">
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
                <div class="col-lg-4 col-6">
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
                <div class="col-lg-4 col-6">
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
            </div>

            <!-- Filter and Actions -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" action="{{ route('renewals.index') }}" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="status" class="mr-2">Filter by Status:</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pending</option>
                                        <option value="APPROVED" {{ request('status') === 'APPROVED' ? 'selected' : '' }}>Approved</option>
                                        <option value="REJECTED" {{ request('status') === 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                                        <option value="REQUIRES_DOCUMENTS" {{ request('status') === 'REQUIRES_DOCUMENTS' ? 'selected' : '' }}>Requires Documents</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="{{ route('renewals.index') }}" class="btn btn-outline-secondary ml-2">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6><strong>Create Renewal Application</strong></h6>
                            <a href="{{ route('renewals.create_form') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-plus"></i> Create New Renewal
                            </a>
                            <small class="text-muted">Select from existing students to create renewal applications for scholarship continuation or upgrades.</small>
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
                            @if(isset($message))
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle"></i> {{ $message }}
                                </div>
                            @endif
                            
                            @if($renewals->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>Current Scholarship</th>
                                                <th>Level</th>
                                                <th>Class/Degree</th>
                                                <th>Status</th>
                                                <th>Created Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($renewals as $renewal)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $renewal->student_name }}</strong><br>
                                                        <small class="text-muted">{{ $renewal->student_phone }}</small>
                                                    </td>
                                                    <td>{{ $renewal->current_scholarship }}</td>
                                                    <td>{{ $renewal->level ?? 'N/A' }}</td>
                                                    <td>{{ $renewal->class_degree ?? 'N/A' }}</td>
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
                                                    <td>{{ $renewal->created_at ? \Carbon\Carbon::parse($renewal->created_at)->format('M d, Y') : 'N/A' }}</td>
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
                                    <p class="text-muted">
                                        @if(isset($message))
                                            {{ $message }}
                                        @else
                                            No renewal applications match your current filter criteria.
                                        @endif
                                    </p>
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