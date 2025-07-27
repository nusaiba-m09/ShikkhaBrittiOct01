@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Enhanced Billing</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Enhanced Billing</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Summary Stats -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $summary['total_bills'] }}</h3>
                            <p>Total Bills</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $summary['current_month_bills'] }}</h3>
                            <p>This Month Bills</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $summary['pending_payments'] }}</h3>
                            <p>Pending Payments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ number_format($summary['total_amount'], 0) }} BDT</h3>
                            <p>This Month Total</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bill Generation -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-plus"></i> Generate Monthly Bills
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('enhanced.billing.generate') }}" method="POST" class="form-inline">
                                @csrf
                                <div class="form-group mr-3">
                                    <label for="bill_month" class="mr-2">Select Month:</label>
                                    <input type="month" 
                                           name="bill_month" 
                                           class="form-control @error('bill_month') is-invalid @enderror" 
                                           value="{{ old('bill_month', date('Y-m')) }}" 
                                           required>
                                    @error('bill_month')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-cog"></i> Generate Bills
                                </button>
                                <div class="ml-3">
                                    <small class="text-muted">
                                        This will create bills for all mentors with active students for the selected month.
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bills Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-list"></i> Monthly Bills
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('billing.configurations') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-cog"></i> Billing Settings
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($bills->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Bill Month</th>
                                                <th>Mentor</th>
                                                <th>Students</th>
                                                <th>Scholarship Amount</th>
                                                <th>Office Rent</th>
                                                <th>Coordinator Salary</th>
                                                <th>Total Amount</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bills as $bill)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($bill->bill_month)->format('F Y') }}</td>
                                                    <td>
                                                        <strong>{{ $bill->mentor_name }}</strong><br>
                                                        <small class="text-muted">{{ $bill->mentor_email }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-info">{{ $bill->student_count }}</span>
                                                    </td>
                                                    <td>{{ number_format($bill->total_scholarship_amount, 2) }} BDT</td>
                                                    <td>{{ number_format($bill->office_rent_allocated, 2) }} BDT</td>
                                                    <td>{{ number_format($bill->coordinator_salary_allocated, 2) }} BDT</td>
                                                    <td>
                                                        <strong>{{ number_format($bill->total_bill_amount, 2) }} BDT</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge 
                                                            @if($bill->status === 'GENERATED') badge-warning
                                                            @elseif($bill->status === 'SENT') badge-info
                                                            @elseif($bill->status === 'PAID') badge-success
                                                            @else badge-secondary
                                                            @endif
                                                        ">
                                                            {{ $bill->status }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('enhanced.billing.show', $bill->id) }}" 
                                                           class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        @if($bill->status !== 'PAID')
                                                            <form method="POST" 
                                                                  action="{{ route('enhanced.billing.update_status', $bill->id) }}" 
                                                                  style="display: inline;">
                                                                @csrf
                                                                <input type="hidden" name="status" value="SENT">
                                                                <button type="submit" class="btn btn-warning btn-sm">
                                                                    <i class="fas fa-paper-plane"></i> Mark Sent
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
                                    {{ $bills->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No bills generated yet</h5>
                                    <p class="text-muted">Use the form above to generate bills for a specific month.</p>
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