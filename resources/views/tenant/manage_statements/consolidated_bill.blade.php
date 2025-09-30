@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title mb-0">
                                <i class="fas fa-file-invoice-dollar text-primary"></i>
                                Consolidated Monthly Bill
                            </h2>
                            <p class="text-muted mb-0">Period: <strong>{{ $displayMonth }}</strong></p>
                        </div>
                        <div class="d-flex gap-2">
                            <button onclick="window.print()" class="btn btn-success">
                                <i class="fas fa-print"></i> Print Bill
                            </button>
                            <a href="{{ route('consolidated_bill_form') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Executive Summary -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-primary">
                                <h4 class="alert-heading">
                                    <i class="fas fa-chart-pie"></i> Executive Summary - {{ $displayMonth }}
                                </h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h3 class="text-primary mb-0">{{ number_format($statements->count()) }}</h3>
                                            <small class="text-muted">Total Recipients</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h3 class="text-success mb-0">{{ number_format($groupedStatements->count()) }}</h3>
                                            <small class="text-muted">Scholarship Types</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h3 class="text-info mb-0">{{ number_format($totalGrandTotal, 2) }} BDT</h3>
                                            <small class="text-muted">Total Disbursement</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-calculator"></i> Financial Summary
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="text-center p-3">
                                                <h4 class="text-success mb-1">{{ number_format($totalScholarshipAmount, 2) }} BDT</h4>
                                                <p class="text-muted mb-0">Total Scholarship Amount</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3">
                                                <h4 class="text-warning mb-1">{{ number_format($totalCharges, 2) }} BDT</h4>
                                                <p class="text-muted mb-0">Total Service Charges</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3">
                                                <h4 class="text-primary mb-1">{{ number_format($totalGrandTotal, 2) }} BDT</h4>
                                                <p class="text-muted mb-0">Grand Total</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Breakdown by Scholarship Type -->
                    @foreach($groupedStatements as $scholarshipId => $scholarshipStatements)
                        @php
                            $scholarship = $scholarships->get($scholarshipId);
                            $scholarshipTotal = $scholarshipStatements->sum('approved_amount');
                            $scholarshipCharges = $scholarshipStatements->sum('charges');
                            $scholarshipGrandTotal = $scholarshipStatements->sum('grand_total');
                        @endphp
                        
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <i class="fas fa-graduation-cap text-primary"></i>
                                        {{ $scholarship ? $scholarship->scholarship_title : 'Unknown Scholarship' }}
                                    </h5>
                                    <div class="text-right">
                                        <small class="text-muted">Level: {{ $scholarship ? $scholarship->level : 'N/A' }}</small><br>
                                        <span class="badge badge-info">{{ $scholarshipStatements->count() }} Recipients</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Scholarship Summary -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="alert alert-info mb-0">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <strong>Scholarship Amount:</strong> {{ number_format($scholarshipTotal, 2) }} BDT
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Service Charges:</strong> {{ number_format($scholarshipCharges, 2) }} BDT
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Total:</strong> {{ number_format($scholarshipGrandTotal, 2) }} BDT
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recipients Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="5%">SL#</th>
                                                <th width="20%">Student Name</th>
                                                <th width="12%">Student ID</th>
                                                <th width="12%">Phone</th>
                                                <th width="12%">Scholarship Amount</th>
                                                <th width="12%">Service Charges</th>
                                                <th width="12%">Grand Total</th>
                                                <th width="15%">Payment Method</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($scholarshipStatements as $index => $statement)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>
                                                        <strong>{{ $statement->student ? $statement->student->name : 'N/A' }}</strong>
                                                    </td>
                                                    <td class="text-center">{{ $statement->student ? $statement->student->student_id : 'N/A' }}</td>
                                                    <td class="text-center">{{ $statement->student ? $statement->student->phone : 'N/A' }}</td>
                                                    <td class="text-right">{{ number_format($statement->approved_amount, 2) }} BDT</td>
                                                    <td class="text-right">
                                                        {{ number_format($statement->charges, 2) }} BDT
                                                        @if($statement->charges > 0)
                                                            <br><small class="text-muted">({{ $statement->account ? $statement->account->account_type : 'N/A' }})</small>
                                                        @endif
                                                    </td>
                                                    <td class="text-right">
                                                        <strong>{{ number_format($statement->grand_total, 2) }} BDT</strong>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($statement->account)
                                                            <span class="badge badge-{{ $statement->account->account_type == 'DBBL Bank' ? 'success' : 'warning' }}">
                                                                {{ $statement->account->account_type }}
                                                            </span>
                                                        @else
                                                            <span class="badge badge-secondary">N/A</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-info">
                                            <tr>
                                                <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                                <td class="text-right"><strong>{{ number_format($scholarshipTotal, 2) }} BDT</strong></td>
                                                <td class="text-right"><strong>{{ number_format($scholarshipCharges, 2) }} BDT</strong></td>
                                                <td class="text-right"><strong>{{ number_format($scholarshipGrandTotal, 2) }} BDT</strong></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Final Summary -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="mb-0">
                                        <i class="fas fa-file-signature"></i> Final Summary & Authorization
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>Generated By:</h5>
                                            <p><strong>Name:</strong> {{ auth()->user()->name ?? 'System Administrator' }}</p>
                                            <p><strong>Role:</strong> {{ auth()->user()->user_type ?? 'Super Admin' }}</p>
                                            <p><strong>Date:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>Document Information:</h5>
                                            <p><strong>Report Period:</strong> {{ $displayMonth }}</p>
                                            <p><strong>Total Recipients:</strong> {{ number_format($statements->count()) }}</p>
                                            <p><strong>Total Disbursement:</strong> {{ number_format($totalGrandTotal, 2) }} BDT</p>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <div class="border-top border-dark pt-3" style="min-height: 80px;">
                                                <p class="text-center text-muted">Authorized Signature</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="border-top border-dark pt-3" style="min-height: 80px;">
                                                <p class="text-center text-muted">Supervisor Signature</p>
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
</div>
@endsection

@section('styles')
<style>
@media print {
    .btn, .card-tools, .alert-info {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background-color: white !important;
        color: black !important;
        border-bottom: 2px solid black !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    .badge {
        border: 1px solid black !important;
        color: black !important;
        background-color: white !important;
    }
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #bee5eb;
    color: #0c5460;
}

.table-responsive {
    overflow-x: auto;
}

.badge {
    font-size: 0.8em;
}

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}
</style>
@endsection
