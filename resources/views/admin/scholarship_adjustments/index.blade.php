@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Scholarship Adjustments</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Scholarship Adjustments</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Scholarship Adjustments History -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-adjust"></i> Scholarship Amount Adjustments History
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('scholarship-adjustments.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> New Adjustment
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($adjustments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>Scholarship</th>
                                                <th>Original Amount</th>
                                                <th>Adjusted Amount</th>
                                                <th>Difference</th>
                                                <th>Reason</th>
                                                <th>Adjusted By</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($adjustments as $adjustment)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $adjustment->student->name ?? 'N/A' }}</strong><br>
                                                        <small class="text-muted">ID: {{ $adjustment->student->sid ?? 'N/A' }}</small>
                                                    </td>
                                                    <td>{{ $adjustment->scholarship->scholarship_title ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge badge-info">
                                                            {{ number_format($adjustment->original_amount, 2) }} BDT
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $adjustment->is_reduction ? 'danger' : 'success' }}">
                                                            {{ number_format($adjustment->adjusted_amount, 2) }} BDT
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($adjustment->is_reduction)
                                                            <span class="text-danger">
                                                                -{{ number_format($adjustment->adjustment_amount, 2) }} BDT
                                                                ({{ $adjustment->adjustment_percentage }}%)
                                                            </span>
                                                        @elseif($adjustment->is_increase)
                                                            <span class="text-success">
                                                                +{{ number_format($adjustment->adjustment_amount, 2) }} BDT
                                                                ({{ $adjustment->adjustment_percentage }}%)
                                                            </span>
                                                        @else
                                                            <span class="text-muted">No change</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="text-muted" title="{{ $adjustment->adjustment_reason }}">
                                                            {{ Str::limit($adjustment->adjustment_reason, 50) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $adjustment->adjustedBy->name ?? 'N/A' }}</td>
                                                    <td>{{ $adjustment->adjustment_date ? $adjustment->adjustment_date->format('M d, Y') : 'N/A' }}</td>
                                                    <td>
                                                        <a href="{{ route('scholarship-adjustments.show', $adjustment) }}" 
                                                           class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        <a href="{{ route('scholarship-adjustments.edit', $adjustment) }}" 
                                                           class="btn btn-warning btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <form method="POST" action="{{ route('scholarship-adjustments.destroy', $adjustment) }}" 
                                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to remove this adjustment? This will restore the original amount.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="fas fa-undo"></i> Restore
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    {{ $adjustments->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-adjust fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Scholarship Adjustments</h5>
                                    <p class="text-muted">No scholarship amount adjustments have been made yet.</p>
                                    <a href="{{ route('scholarship-adjustments.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Create First Adjustment
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-users"></i> Student Management & Adjustments
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box bg-light">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Students by Scholarship</span>
                                            <span class="info-box-number">{{ \App\Models\Scholarship::where('status', 'ACTIVE')->count() }} Active Scholarships</span>
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                                            </div>
                                            <span class="progress-description">
                                                View students grouped by their scholarships
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box bg-light">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Active Recipients</span>
                                            <span class="info-box-number">
                                                {{ \App\Models\Student::where('status', 'ACTIVE')
                                                    ->whereHas('approvedApplications', function($q) {
                                                        $q->whereHas('scholarship', function($sch) {
                                                            $sch->where('status', 'ACTIVE')
                                                                ->where(function($query) {
                                                                    $query->whereNull('deadline')
                                                                          ->orWhere('deadline', '>=', now());
                                                                });
                                                        });
                                                    })->count() 
                                                }} Recipients
                                            </span>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" style="width: 100%"></div>
                                            </div>
                                            <span class="progress-description">
                                                Currently active scholarship recipients
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <ul class="nav nav-tabs" id="studentTabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="by-scholarship-tab" data-toggle="tab" href="#by-scholarship" role="tab">
                                                <i class="fas fa-graduation-cap"></i> Students by Scholarship
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="all-students-tab" data-toggle="tab" href="#all-students" role="tab">
                                                <i class="fas fa-users"></i> Active Recipients
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-3" id="studentTabsContent">
                                        <!-- Students by Scholarship Tab -->
                                        <div class="tab-pane fade show active" id="by-scholarship" role="tabpanel">
                                            <div class="row">
                                                @php
                                                    $activeScholarships = \App\Models\Scholarship::where('status', 'ACTIVE')->with(['approvedApplications.student.user'])->get();
                                                @endphp

                                                @foreach($activeScholarships as $scholarship)
                                                    <div class="col-md-6 mb-4">
                                                        <div class="card">
                                                            <div class="card-header bg-primary">
                                                                <h5 class="card-title mb-0">
                                                                    <i class="fas fa-graduation-cap"></i>
                                                                    {{ $scholarship->scholarship_title }}
                                                                </h5>
                                                                <small class="text-white">
                                                                    Amount: {{ number_format($scholarship->amount, 2) }} BDT |
                                                                    Students: {{ $scholarship->approvedApplications->count() }}
                                                                </small>
                                                            </div>
                                                            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                                                @if($scholarship->approvedApplications->count() > 0)
                                                                    <div class="table-responsive">
                                                                        <table class="table table-sm table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Student</th>
                                                                                    <th>Current Amount</th>
                                                                                    <th>Actions</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach($scholarship->approvedApplications as $application)
                                                                                    <tr>
                                                                                        <td>
                                                                                            <strong>{{ $application->student->name }}</strong><br>
                                                                                            <small class="text-muted">ID: {{ $application->student->sid }}</small>
                                                                                        </td>
                                                                                        <td>
                                                                                            <span class="badge badge-info">
                                                                                                {{ number_format($application->approved_amount, 2) }} BDT
                                                                                            </span>
                                                                                        </td>
                                                                                        <td>
                                                                                            <a href="{{ route('scholarship-adjustments.create', ['student_id' => $application->student_id, 'scholarship_id' => $scholarship->id]) }}" 
                                                                                               class="btn btn-warning btn-sm">
                                                                                                <i class="fas fa-edit"></i> Adjust
                                                                                            </a>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @else
                                                                    <div class="text-center py-3">
                                                                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                                                        <p class="text-muted">No students enrolled</p>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- All Students Tab -->
                                        <div class="tab-pane fade" id="all-students" role="tabpanel">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title">
                                                        <i class="fas fa-users"></i> Active Scholarship Recipients
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    @php
                                                        $allStudents = \App\Models\Student::with(['user', 'approvedApplications.scholarship'])
                                                            ->where('status', 'ACTIVE')
                                                            ->whereHas('approvedApplications', function($q) {
                                                                $q->whereHas('scholarship', function($sch) {
                                                                    $sch->where('status', 'ACTIVE')
                                                                        ->where(function($query) {
                                                                            $query->whereNull('deadline')
                                                                                  ->orWhere('deadline', '>=', now());
                                                                        });
                                                                });
                                                            })
                                                            ->orderBy('name')
                                                            ->get();
                                                    @endphp

                                                    @if($allStudents->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped" id="allStudentsTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Student ID</th>
                                                                        <th>Student Name</th>
                                                                        <th>Phone</th>
                                                                        <th>Scholarship</th>
                                                                        <th>Current Amount</th>
                                                                        <th>Actions</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($allStudents as $student)
                                                                        @foreach($student->approvedApplications->filter(function($app) {
                                                                            return $app->scholarship->status === 'ACTIVE' && 
                                                                                   (is_null($app->scholarship->deadline) || $app->scholarship->deadline >= now());
                                                                        }) as $application)
                                                                            <tr>
                                                                                <td>{{ $student->sid }}</td>
                                                                                <td>
                                                                                    <strong>{{ $student->name }}</strong>
                                                                                </td>
                                                                                <td>{{ $student->user->phone ?? 'N/A' }}</td>
                                                                                <td>{{ $application->scholarship->scholarship_title }}</td>
                                                                                <td>
                                                                                    <span class="badge badge-info">
                                                                                        {{ number_format($application->approved_amount, 2) }} BDT
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <a href="{{ route('scholarship-adjustments.create', ['student_id' => $student->id, 'scholarship_id' => $application->scholarship_id]) }}" 
                                                                                       class="btn btn-warning btn-sm">
                                                                                        <i class="fas fa-edit"></i> Adjust
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4">
                                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                            <h5 class="text-muted">No Scholarship Recipients</h5>
                                                            <p class="text-muted">No students have been approved for scholarships yet.</p>
                                                        </div>
                                                    @endif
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

        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Check URL parameters for tab
    var urlParams = new URLSearchParams(window.location.search);
    var activeTab = urlParams.get('tab');

    if (activeTab === 'all-students') {
        $('#by-scholarship-tab').removeClass('active');
        $('#by-scholarship').removeClass('show active');
        $('#all-students-tab').addClass('active');
        $('#all-students').addClass('show active');
    }

    // Initialize DataTable for all students table
    if ($('#allStudentsTable').length > 0) {
        $('#allStudentsTable').DataTable({
            "pageLength": 25,
            "ordering": true,
            "searching": true,
            "responsive": true
        });
    }
});
</script>
@endsection

