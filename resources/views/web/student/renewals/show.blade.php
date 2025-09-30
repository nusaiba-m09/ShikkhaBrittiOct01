@extends('layouts.web')

@section('content')
<section class="page-title title-bg8">
    <div class="d-table">
        <div class="d-table-cell">
            <h2>Renewal Application Details</h2>
            <ul>
                <li>
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li>
                    <a href="{{ route('student_dashboard') }}">Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('student.renewals.index') }}">My Renewals</a>
                </li>
                <li>Application Details</li>
            </ul>
        </div>
    </div>
    <div class="lines">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </div>
</section>

<section class="candidate-details pt-100 pb-100">
    <div class="container">
        <div class="row">
            @include('web.student.sidebar-menu', ['student_data' => $student])
            
            <div class="col-lg-8">
                @include('include.messages')
                
                <div class="candidate-profile">
                    <div class="profile-header">
                        <h3><i class='bx bx-refresh'></i> Renewal Application Details</h3>
                        <p>View the complete details of your renewal application</p>
                        
                        <div class="text-right mb-3">
                            <a href="{{ route('student.renewals.index') }}" class="btn btn-secondary">
                                <i class='bx bx-arrow-back'></i> Back to Renewals
                            </a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5><i class='bx bx-book-open'></i> Scholarship Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Scholarship:</strong> {{ $renewal->scholarship_title }}</p>
                                    <p><strong>Amount:</strong> {{ number_format($renewal->scholarship_amount, 2) }} BDT</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Level:</strong> <span class="badge badge-info">{{ $renewal->level }}</span></p>
                                    <p><strong>Class/Degree:</strong> {{ $renewal->class_degree }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5><i class='bx bx-chart'></i> Academic Performance</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Latest Marks/CGPA:</strong> {{ $renewal->marks_cgpa1 }}</p>
                                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($renewal->date1)->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    @if($renewal->marks_cgpa2)
                                        <p><strong>Previous Marks/CGPA:</strong> {{ $renewal->marks_cgpa2 }}</p>
                                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($renewal->date2)->format('M d, Y') }}</p>
                                    @else
                                        <p><strong>Previous Marks/CGPA:</strong> <span class="text-muted">Not provided</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5><i class='bx bx-award'></i> Additional Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label><strong>Academic Achievements & Activities:</strong></label>
                                <div class="p-3 bg-light rounded">
                                    {{ $renewal->achievement }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Financial Need & Family Situation:</strong></label>
                                <div class="p-3 bg-light rounded">
                                    {{ $renewal->financial }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Why Should You Receive This Renewal?</strong></label>
                                <div class="p-3 bg-light rounded">
                                    {{ $renewal->opinion }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5><i class='bx bx-info-circle'></i> Application Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Application Date:</strong> {{ \Carbon\Carbon::parse($renewal->created_at)->format('M d, Y') }}</p>
                                    <p><strong>Last Updated:</strong> {{ \Carbon\Carbon::parse($renewal->updated_at)->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Status:</strong> 
                                        @if(isset($renewal->status))
                                            @if($renewal->status === 'PENDING')
                                                <span class="badge badge-warning">Pending Review</span>
                                            @elseif($renewal->status === 'APPROVED')
                                                <span class="badge badge-success">Approved</span>
                                            @elseif($renewal->status === 'REJECTED')
                                                <span class="badge badge-danger">Rejected</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $renewal->status }}</span>
                                            @endif
                                        @else
                                            <span class="badge badge-info">Under Review</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(isset($renewal->status) && $renewal->status === 'PENDING')
                        <div class="alert alert-info mt-3">
                            <i class='bx bx-info-circle'></i>
                            <strong>Your application is currently under review.</strong> 
                            Our team will evaluate your renewal request and get back to you soon. 
                            You can check back here for updates on your application status.
                        </div>
                    @endif

                    @if(isset($renewal->status) && $renewal->status === 'APPROVED')
                        <div class="alert alert-success mt-3">
                            <i class='bx bx-check-circle'></i>
                            <strong>Congratulations! Your renewal has been approved.</strong> 
                            You will continue to receive scholarship support. 
                            Please check your student account for payment details.
                        </div>
                    @endif

                    @if(isset($renewal->status) && $renewal->status === 'REJECTED')
                        <div class="alert alert-danger mt-3">
                            <i class='bx bx-x-circle'></i>
                            <strong>Your renewal application was not approved.</strong> 
                            If you have questions about this decision, please contact the scholarship office.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


