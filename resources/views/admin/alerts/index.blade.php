@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admin Alerts</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Admin Alerts</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Alert Statistics -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $alertCounts['pending'] }}</h3>
                            <p>Pending Alerts</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-bell"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $alertCounts['critical'] }}</h3>
                            <p>Critical Alerts</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $alertCounts['high_priority'] }}</h3>
                            <p>High Priority</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-warning"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $alertCounts['total'] }}</h3>
                            <p>Total Alerts</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-list"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Admin Alerts</h3>
                            <div class="card-tools">
                                <a href="{{ route('alerts.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Create Alert
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(isset($message))
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle"></i> {{ $message }}
                                </div>
                            @endif
                            
                            @if($alerts->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Priority</th>
                                                <th>Student</th>
                                                <th>Alert Type</th>
                                                <th>Title</th>
                                                <th>Status</th>
                                                <th>Deadline</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($alerts as $alert)
                                                <tr>
                                                    <td>
                                                        <span class="badge {{ $alert->getPriorityBadgeClass() }}">
                                                            {{ $alert->priority }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $alert->student->name ?? 'N/A' }}</td>
                                                    <td>{{ str_replace('_', ' ', $alert->alert_type) }}</td>
                                                    <td>{{ $alert->title }}</td>
                                                    <td>
                                                        <span class="badge 
                                                            @if($alert->status === 'PENDING') badge-warning
                                                            @elseif($alert->status === 'RESOLVED') badge-success
                                                            @elseif($alert->status === 'REVIEWED') badge-info
                                                            @else badge-secondary
                                                            @endif
                                                        ">
                                                            {{ $alert->status }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $alert->deadline ? $alert->deadline->format('M d, Y') : 'N/A' }}</td>
                                                    <td>{{ $alert->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('alerts.show', $alert) }}" class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        @if($alert->status === 'PENDING')
                                                            <form method="POST" action="{{ route('alerts.update_status', $alert) }}" style="display: inline;">
                                                                @csrf
                                                                <input type="hidden" name="status" value="REVIEWED">
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-check"></i> Mark Reviewed
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    {{ $alerts->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No alerts found</h5>
                                    <p class="text-muted">
                                        @if(isset($message))
                                            {{ $message }}
                                        @else
                                            All caught up! No pending alerts at the moment.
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