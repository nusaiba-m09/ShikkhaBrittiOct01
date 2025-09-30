@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice-dollar"></i>
                        Generate Consolidated Monthly Bill
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('manage_statement_search') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Monthly Statements
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> What is a Consolidated Monthly Bill?</h5>
                                <p class="mb-0">
                                    This feature generates a comprehensive bill that includes <strong>ALL scholarship types and recipients</strong> 
                                    for a specific month. Perfect for printing and sending to supervisors or for financial reporting.
                                </p>
                            </div>

                            <form action="{{ route('consolidated_bill_generate') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="month_year" class="form-label">
                                        <strong>Select Month & Year *</strong>
                                    </label>
                                    <select name="month_year" id="month_year" class="form-control @error('month_year') is-invalid @enderror" required>
                                        <option value="">-- Select Month & Year --</option>
                                        @php
                                            $currentYear = date('Y');
                                            $currentMonth = date('m');
                                            
                                            // Generate options for current year and next year
                                            for ($year = $currentYear; $year <= $currentYear + 1; $year++) {
                                                for ($month = 1; $month <= 12; $month++) {
                                                    $monthName = date('F', mktime(0, 0, 0, $month, 1));
                                                    $value = $monthName . '-' . $year;
                                                    $selected = ($year == $currentYear && $month == $currentMonth) ? 'selected' : '';
                                                    echo "<option value='{$value}' {$selected}>{$monthName} {$year}</option>";
                                                }
                                            }
                                        @endphp
                                    </select>
                                    @error('month_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                        <i class="fas fa-file-pdf"></i> Generate Consolidated Bill
                                    </button>
                                </div>
                            </form>

                            <div class="mt-4">
                                <h5><i class="fas fa-list"></i> What's Included in the Bill:</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success"></i>
                                        <strong>All Scholarship Types:</strong> School, College, Undergraduate, Masters, Diploma, etc.
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success"></i>
                                        <strong>All Recipients:</strong> Complete list of students receiving scholarships
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success"></i>
                                        <strong>Financial Details:</strong> Scholarship amounts, charges, and grand totals
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success"></i>
                                        <strong>Account Information:</strong> Payment methods (bKash, Nagad, DBBL Bank, etc.)
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success"></i>
                                        <strong>Summary Totals:</strong> Overall financial summary for the month
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto-select current month and year
    const currentDate = new Date();
    const currentMonth = currentDate.toLocaleString('default', { month: 'long' });
    const currentYear = currentDate.getFullYear();
    const currentMonthYear = `${currentMonth}-${currentYear}`;
    
    if (!$('#month_year').val()) {
        $('#month_year').val(currentMonthYear);
    }
});
</script>
@endsection
