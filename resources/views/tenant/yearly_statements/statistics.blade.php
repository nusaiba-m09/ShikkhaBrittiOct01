@extends('layouts.dashboard_layout')
@section('custom_style')
    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .stats-card h3 {
            margin: 0 0 1rem 0;
            font-weight: bold;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .stat-item {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 0.5rem;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            display: block;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .chart-container {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .chart-container h4 {
            color: #495057;
            margin-bottom: 1rem;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 0.5rem;
        }
        .year-comparison {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .year-item {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .year-item:hover {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .year-name {
            font-weight: bold;
            color: #495057;
            font-size: 1.1rem;
        }
        .year-stats {
            display: flex;
            gap: 2rem;
            font-size: 0.9rem;
        }
        .year-stat {
            text-align: center;
        }
        .year-stat-value {
            font-weight: bold;
            color: #28a745;
        }
        .year-stat-label {
            color: #6c757d;
        }
        .trend-indicator {
            display: inline-block;
            margin-left: 0.5rem;
        }
        .trend-up {
            color: #28a745;
        }
        .trend-down {
            color: #dc3545;
        }
        .trend-neutral {
            color: #6c757d;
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
                                    <i class="fas fa-chart-bar"></i> Yearly Statement Statistics
                                </h1>
                                <a href="{{ route('yearly_statements.index') }}" class="btn btn-secondary shadow-sm">
                                    <i class="fa fa-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overall Statistics -->
                <div class="col-md-12">
                    <div class="stats-card">
                        <h3>Overall Statistics</h3>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <span class="stat-value">{{ $yearlyTotals->count() }}</span>
                                <span class="stat-label">Total Years</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyTotals->sum('total_amount'), 0) }}</span>
                                <span class="stat-label">Total Amount (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyTotals->sum('total_charges'), 0) }}</span>
                                <span class="stat-label">Total Charges (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ number_format($yearlyTotals->sum('total_grand_total'), 0) }}</span>
                                <span class="stat-label">Grand Total (BDT)</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ $yearlyTotals->sum('total_students') }}</span>
                                <span class="stat-label">Total Students</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">{{ $yearlyTotals->sum('total_statements') }}</span>
                                <span class="stat-label">Total Statements</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Year Comparison -->
                <div class="col-md-12">
                    <div class="chart-container">
                        <h4><i class="fas fa-chart-line"></i> Year-over-Year Comparison</h4>
                        <div class="year-comparison">
                            @if($yearlyTotals->count() > 0)
                                @foreach($yearlyTotals as $index => $year)
                                    @php
                                        $previousYear = $yearlyTotals->get($index + 1);
                                        $amountChange = $previousYear ? $year->total_amount - $previousYear->total_amount : 0;
                                        $studentsChange = $previousYear ? $year->total_students - $previousYear->total_students : 0;
                                        
                                        $amountTrend = $amountChange > 0 ? 'trend-up' : ($amountChange < 0 ? 'trend-down' : 'trend-neutral');
                                        $studentsTrend = $studentsChange > 0 ? 'trend-up' : ($studentsChange < 0 ? 'trend-down' : 'trend-neutral');
                                    @endphp
                                    <div class="year-item">
                                        <div class="year-name">{{ $year->year }}</div>
                                        <div class="year-stats">
                                            <div class="year-stat">
                                                <div class="year-stat-value">{{ number_format($year->total_amount, 0) }}</div>
                                                <div class="year-stat-label">Amount (BDT)</div>
                                                @if($previousYear)
                                                    <span class="trend-indicator {{ $amountTrend }}">
                                                        <i class="fas fa-arrow-{{ $amountChange > 0 ? 'up' : ($amountChange < 0 ? 'down' : 'right') }}"></i>
                                                        {{ abs($amountChange) > 0 ? number_format(abs($amountChange), 0) : '' }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="year-stat">
                                                <div class="year-stat-value">{{ $year->total_students }}</div>
                                                <div class="year-stat-label">Students</div>
                                                @if($previousYear)
                                                    <span class="trend-indicator {{ $studentsTrend }}">
                                                        <i class="fas fa-arrow-{{ $studentsChange > 0 ? 'up' : ($studentsChange < 0 ? 'down' : 'right') }}"></i>
                                                        {{ abs($studentsChange) > 0 ? abs($studentsChange) : '' }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="year-stat">
                                                <div class="year-stat-value">{{ $year->total_statements }}</div>
                                                <div class="year-stat-label">Statements</div>
                                            </div>
                                            <div class="year-stat">
                                                <div class="year-stat-value">{{ number_format($year->total_grand_total, 0) }}</div>
                                                <div class="year-stat-label">Grand Total (BDT)</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-muted py-5">
                                    <i class="fas fa-chart-line fa-3x mb-3"></i>
                                    <h5>No Data Available</h5>
                                    <p>No yearly statements found to display statistics.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Growth Analysis -->
                @if($yearlyTotals->count() > 1)
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h4><i class="fas fa-percentage"></i> Growth Analysis</h4>
                            @php
                                $latestYear = $yearlyTotals->first();
                                $previousYear = $yearlyTotals->get(1);
                                
                                if ($previousYear) {
                                    $amountGrowth = (($latestYear->total_amount - $previousYear->total_amount) / $previousYear->total_amount) * 100;
                                    $studentsGrowth = (($latestYear->total_students - $previousYear->total_students) / $previousYear->total_students) * 100;
                                    $statementsGrowth = (($latestYear->total_statements - $previousYear->total_statements) / $previousYear->total_statements) * 100;
                                }
                            @endphp
                            
                            @if($previousYear)
                                <div class="row">
                                    <div class="col-4">
                                        <div class="text-center">
                                            <h5 class="{{ $amountGrowth > 0 ? 'text-success' : ($amountGrowth < 0 ? 'text-danger' : 'text-muted') }}">
                                                {{ number_format($amountGrowth, 1) }}%
                                            </h5>
                                            <small class="text-muted">Amount Growth</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <h5 class="{{ $studentsGrowth > 0 ? 'text-success' : ($studentsGrowth < 0 ? 'text-danger' : 'text-muted') }}">
                                                {{ number_format($studentsGrowth, 1) }}%
                                            </h5>
                                            <small class="text-muted">Students Growth</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <h5 class="{{ $statementsGrowth > 0 ? 'text-success' : ($statementsGrowth < 0 ? 'text-danger' : 'text-muted') }}">
                                                {{ number_format($statementsGrowth, 1) }}%
                                            </h5>
                                            <small class="text-muted">Statements Growth</small>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Average Statistics -->
                @if($yearlyTotals->count() > 0)
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h4><i class="fas fa-calculator"></i> Average Statistics</h4>
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h5 class="text-primary">{{ number_format($yearlyTotals->avg('total_amount'), 0) }}</h5>
                                        <small class="text-muted">Avg Amount/Year (BDT)</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h5 class="text-success">{{ number_format($yearlyTotals->avg('total_students'), 0) }}</h5>
                                        <small class="text-muted">Avg Students/Year</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Activity -->
                <div class="col-md-12">
                    <div class="chart-container">
                        <h4><i class="fas fa-history"></i> Recent Activity</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr style="background: linear-gradient(to right, #17a2b8, #138496); color: white;">
                                        <th>Year</th>
                                        <th>Amount (BDT)</th>
                                        <th>Students</th>
                                        <th>Statements</th>
                                        <th>Growth Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($yearlyTotals as $index => $year)
                                        @php
                                            $previousYear = $yearlyTotals->get($index + 1);
                                            $growthRate = $previousYear ? (($year->total_amount - $previousYear->total_amount) / $previousYear->total_amount) * 100 : 0;
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $year->year }}</strong></td>
                                            <td>{{ number_format($year->total_amount, 2) }}</td>
                                            <td>{{ $year->total_students }}</td>
                                            <td>{{ $year->total_statements }}</td>
                                            <td>
                                                <span class="badge badge-{{ $growthRate > 0 ? 'success' : ($growthRate < 0 ? 'danger' : 'secondary') }}">
                                                    {{ $growthRate > 0 ? '+' : '' }}{{ number_format($growthRate, 1) }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('extra_js')
    <script>
        $(document).ready(function() {
            // Add any additional JavaScript for charts or interactions here
            console.log('Yearly Statistics page loaded');
        });
    </script>
@endsection
