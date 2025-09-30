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
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-adjust"></i> Scholarship Amount Adjustments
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
        </div>
    </section>
</div>
@endsection

