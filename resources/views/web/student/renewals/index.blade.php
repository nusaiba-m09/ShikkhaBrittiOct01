@extends('layouts.web')

@section('content')
<section class="page-title title-bg8">
    <div class="d-table">
        <div class="d-table-cell">
            <h2>My Renewal Applications</h2>
            <ul>
                <li>
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li>
                    <a href="{{ route('student_dashboard') }}">Dashboard</a>
                </li>
                <li>My Renewals</li>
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
                        <h3><i class='bx bx-refresh'></i> My Renewal Applications</h3>
                        <p>Track your scholarship renewal applications and their status</p>
                        
                        <div class="text-right mb-3">
                            <a href="{{ route('student.renewals.create') }}" class="btn btn-primary">
                                <i class='bx bx-plus'></i> Apply for Renewal
                            </a>
                        </div>
                    </div>

                    @if($renewals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Scholarship</th>
                                        <th>Level</th>
                                        <th>Class/Degree</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($renewals as $renewal)
                                        <tr>
                                            <td>
                                                <strong>{{ $renewal->scholarship_title }}</strong><br>
                                                <small class="text-muted">Amount: {{ number_format($renewal->scholarship_amount, 2) }} BDT</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ $renewal->level }}</span>
                                            </td>
                                            <td>{{ $renewal->class_degree }}</td>
                                            <td>{{ \Carbon\Carbon::parse($renewal->created_at)->format('M d, Y') }}</td>
                                            <td>
                                                @if(isset($renewal->status))
                                                    @if($renewal->status === 'PENDING')
                                                        <span class="badge badge-warning">Pending</span>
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
                                            </td>
                                            <td>
                                                <a href="{{ route('student.renewals.show', $renewal->id) }}" 
                                                   class="btn btn-info btn-sm">
                                                    <i class='bx bx-eye'></i> View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class='bx bx-refresh fa-3x text-muted mb-3'></i>
                            <h5 class="text-muted">No Renewal Applications</h5>
                            <p class="text-muted">You haven't submitted any renewal applications yet.</p>
                            <a href="{{ route('student.renewals.create') }}" class="btn btn-primary">
                                <i class='bx bx-plus'></i> Apply for Your First Renewal
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


