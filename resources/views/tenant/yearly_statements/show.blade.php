@extends('layouts.dashboard_layout')
@section('custom_style')
    <style>
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .summary-card h3 {
            margin: 0 0 1rem 0;
            font-weight: bold;
        }
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        .stat-item {
            text-align: center;
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }
        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        .monthly-breakdown {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .month-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }
        .month-card:hover {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transform: translateY(-1px);
        }
        .month-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .month-name {
            font-weight: bold;
            color: #495057;
            font-size: 1.1rem;
        }
        .month-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        .month-stat {
            text-align: center;
        }
        .month-stat-value {
            font-weight: bold;
            color: #28a745;
        }
        .month-stat-label {
            color: #6c757d;
        }
        .scholarship-breakdown {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1rem;
        }
        .scholarship-item {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-bottom: 0.5rem;
        }
        .scholarship-name {
            font-weight: bold;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .scholarship-level {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .scholarship-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        .scholarship-stat {
            text-align: center;
        }
        .scholarship-stat-value {
            font-weight: bold;
            color: #007bff;
        }
        .scholarship-stat-label {
            color: #6c757d;
        }
        .status-badge {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 0.25rem;
            font-weight: 600;
        }
        .status-draft { background-color: #6c757d; color: white; }
        .status-finalized { background-color: #28a745; color: white; }
        .status-archived { background-color: #6c757d; color: white; }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .btn-action {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
    </style>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid px-lg-4">
            <div class="row">
                <div class="col-md-12 mt-lg-4 mt-4">
                    <!-- Page Heading -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                <h1 class="h2 mb-0 text-gray-800 text-info font-weight-bold">
                                    <i class="fas fa-calendar-alt"></i> Yearly Statement - {{ $yearlyStatement->year }}
                                </h1>
                                <div class="action-buttons">
                                    <a href="{{ route('yearly_statements.index') }}" class="btn btn-secondary">
                                        <i class="fa fa-arrow-left mr-2"></i>Back to List
                                    </a>
                                    @if($yearlyStatement->status !== 'FINALIZED')
                                        <a href="{{ route('yearly_statements.edit', $yearlyStatement->id) }}" class="btn btn-warning">
                                            <i class="fa fa-edit mr-2"></i>Edit
                                        </a>
                                        <form action="{{ route('yearly_statements.regenerate', $yearlyStatement->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success" 
                                                    onclick="return confirm('Are you sure you want to regenerate this yearly statement?')">
                                                <i class="fa fa-sync mr-2"></i>Regenerate
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('yearly_statements.export', $yearlyStatement->id) }}" class="btn btn-primary" target="_blank">
                                        <i class="fa fa-file-pdf mr-2"></i>Export PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="col-md-12">
                    <div class="summary-card">
                        <h3>Year {{ $yearlyStatement->year }} - Summary</h3>
                        <div class="summary-stats">
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyStatement->total_amount, 2) }}</span>
                                <span class="stat-label">Total Amount (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyStatement->total_charges, 2) }}</span>
                                <span class="stat-label">Total Charges (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyStatement->total_grand_total, 2) }}</span>
                                <span class="stat-label">Grand Total (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ $yearlyStatement->total_students }}</span>
                                <span class="stat-label">Total Students</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ $yearlyStatement->total_statements }}</span>
                                <span class="stat-label">Total Statements</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">
                                    <span class="status-badge status-{{ strtolower($yearlyStatement->status) }}">
                                        {{ $yearlyStatement->status }}
                                    </span>
                                </span>
                                <span class="stat-label">Status</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Breakdown -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calendar-week"></i> Monthly Breakdown
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="monthly-breakdown">
                                @if($yearlyStatement->monthly_breakdown)
                                    @foreach($yearlyStatement->monthly_breakdown as $month => $data)
                                        @if($data['statements'] > 0)
                                            <div class="month-card">
                                                <div class="month-header">
                                                    <span class="month-name">{{ $data['month_name'] }}</span>
                                                </div>
                                                <div class="month-stats">
                                                    <div class="month-stat">
                                                        <span class="month-stat-value">{{ number_format($data['amount'], 2) }}</span>
                                                        <div class="month-stat-label">Amount</div>
                                                    </div>
                                                    <div class="month-stat">
                                                        <span class="month-stat-value">{{ number_format($data['charges'], 2) }}</span>
                                                        <div class="month-stat-label">Charges</div>
                                                    </div>
                                                    <div class="month-stat">
                                                        <span class="month-stat-value">{{ number_format($data['grand_total'], 2) }}</span>
                                                        <div class="month-stat-label">Total</div>
                                                    </div>
                                                    <div class="month-stat">
                                                        <span class="month-stat-value">{{ $data['students'] }}</span>
                                                        <div class="month-stat-label">Students</div>
                                                    </div>
                                                    <div class="month-stat">
                                                        <span class="month-stat-value">{{ $data['statements'] }}</span>
                                                        <div class="month-stat-label">Statements</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                        <p>No monthly data available</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scholarship Breakdown -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-graduation-cap"></i> Scholarship Breakdown
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="scholarship-breakdown">
                                @if($yearlyStatement->scholarship_breakdown)
                                    @foreach($yearlyStatement->scholarship_breakdown as $scholarshipId => $data)
                                        <div class="scholarship-item">
                                            <div class="scholarship-name">{{ $data['scholarship_name'] }}</div>
                                            <div class="scholarship-level">{{ $data['level'] }}</div>
                                            <div class="scholarship-stats">
                                                <div class="scholarship-stat">
                                                    <span class="scholarship-stat-value">{{ number_format($data['amount'], 2) }}</span>
                                                    <div class="scholarship-stat-label">Amount (BDT)</div>
                                                </div>
                                                <div class="scholarship-stat">
                                                    <span class="scholarship-stat-value">{{ number_format($data['charges'], 2) }}</span>
                                                    <div class="scholarship-stat-label">Charges (BDT)</div>
                                                </div>
                                                <div class="scholarship-stat">
                                                    <span class="scholarship-stat-value">{{ number_format($data['grand_total'], 2) }}</span>
                                                    <div class="scholarship-stat-label">Total (BDT)</div>
                                                </div>
                                                <div class="scholarship-stat">
                                                    <span class="scholarship-stat-value">{{ $data['students'] }}</span>
                                                    <div class="scholarship-stat-label">Students</div>
                                                </div>
                                                <div class="scholarship-stat">
                                                    <span class="scholarship-stat-value">{{ $data['statements'] }}</span>
                                                    <div class="scholarship-stat-label">Statements</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-graduation-cap fa-2x mb-2"></i>
                                        <p>No scholarship data available</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                @if($yearlyStatement->notes)
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-sticky-note"></i> Notes
                                </h3>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $yearlyStatement->notes }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Detailed Monthly Data -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-list-alt"></i> Detailed Monthly Data
                            </h3>
                        </div>
                        <div class="card-body">
                            @if($monthlyData->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr style="background: linear-gradient(to right, #17a2b8, #138496); color: white;">
                                                <th>Month</th>
                                                <th>Student</th>
                                                <th>Scholarship</th>
                                                <th>Amount</th>
                                                <th>Charges</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($monthlyData as $month => $statements)
                                                @foreach($statements as $statement)
                                                    <tr>
                                                        <td>{{ $month }}</td>
                                                        <td>{{ $statement->student->name }} ({{ $statement->student->sid }})</td>
                                                        <td>{{ $statement->scholarship->scholarship_title }}</td>
                                                        <td>{{ number_format($statement->approved_amount, 2) }}</td>
                                                        <td>{{ number_format($statement->charges, 2) }}</td>
                                                        <td>{{ number_format($statement->grand_total, 2) }}</td>
                                                        <td>
                                                            <span class="badge badge-{{ $statement->status === 'PAID' ? 'success' : 'warning' }}">
                                                                {{ $statement->status }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-5">
                                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                    <h5>No Monthly Data Found</h5>
                                    <p>No monthly statements were found for year {{ $yearlyStatement->year }}.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
