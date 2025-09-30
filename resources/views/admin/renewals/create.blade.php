@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create Renewal Application</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('renewals.index') }}">Renewals</a></li>
                        <li class="breadcrumb-item active">Create Application</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-plus"></i> New Renewal Application
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('renewals.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="student_id">Student <span class="text-danger">*</span></label>
                                            <select name="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                                                <option value="">Select Student...</option>
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }} - {{ $student->scholarship_title }} ({{ $student->level }}) - {{ number_format($student->approved_amount, 2) }} BDT
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('student_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="current_scholarship_id">Current Scholarship <span class="text-danger">*</span></label>
                                            <select name="current_scholarship_id" class="form-control @error('current_scholarship_id') is-invalid @enderror" required>
                                                <option value="">Select Current Scholarship...</option>
                                                @foreach($scholarships as $scholarship)
                                                    <option value="{{ $scholarship->id }}" 
                                                            data-amount="{{ $scholarship->amount }}"
                                                            {{ old('current_scholarship_id') == $scholarship->id ? 'selected' : '' }}>
                                                        {{ $scholarship->scholarship_title }} ({{ number_format($scholarship->amount, 2) }} BDT)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('current_scholarship_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="renewal_type">Renewal Type <span class="text-danger">*</span></label>
                                            <select name="renewal_type" class="form-control @error('renewal_type') is-invalid @enderror" required>
                                                <option value="">Select Renewal Type...</option>
                                                <option value="SAME_LEVEL" {{ old('renewal_type') == 'SAME_LEVEL' ? 'selected' : '' }}>Same Level Renewal</option>
                                                <option value="LEVEL_UPGRADE" {{ old('renewal_type') == 'LEVEL_UPGRADE' ? 'selected' : '' }}>Level Upgrade</option>
                                                <option value="AMOUNT_CHANGE" {{ old('renewal_type') == 'AMOUNT_CHANGE' ? 'selected' : '' }}>Amount Change</option>
                                            </select>
                                            @error('renewal_type')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="requested_scholarship_id">Requested Scholarship (Optional)</label>
                                            <select name="requested_scholarship_id" class="form-control @error('requested_scholarship_id') is-invalid @enderror">
                                                <option value="">Same as Current (No Change)</option>
                                                @foreach($scholarships as $scholarship)
                                                    <option value="{{ $scholarship->id }}" 
                                                            data-amount="{{ $scholarship->amount }}"
                                                            {{ old('requested_scholarship_id') == $scholarship->id ? 'selected' : '' }}>
                                                        {{ $scholarship->scholarship_title }} ({{ number_format($scholarship->amount, 2) }} BDT)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('requested_scholarship_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <small class="form-text text-muted">Only select if requesting a different scholarship</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="requested_amount">Requested Amount (BDT) <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   name="requested_amount" 
                                                   class="form-control @error('requested_amount') is-invalid @enderror" 
                                                   value="{{ old('requested_amount') }}" 
                                                   step="0.01" 
                                                   min="0" 
                                                   placeholder="Enter requested amount"
                                                   required>
                                            @error('requested_amount')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="review_deadline">Review Deadline <span class="text-danger">*</span></label>
                                            <input type="date" 
                                                   name="review_deadline" 
                                                   class="form-control @error('review_deadline') is-invalid @enderror" 
                                                   value="{{ old('review_deadline', date('Y-m-d', strtotime('+30 days'))) }}" 
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                   required>
                                            @error('review_deadline')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <small class="form-text text-muted">Deadline for reviewing this renewal application</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Create Renewal Application
                                    </button>
                                    <a href="{{ route('renewals.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle"></i> Renewal Guidelines
                            </h3>
                        </div>
                        <div class="card-body">
                            <h6><strong>Renewal Types:</strong></h6>
                            <ul class="list-unstyled">
                                <li><span class="badge badge-info">SAME LEVEL</span> - Continue same scholarship and amount</li>
                                <li><span class="badge badge-warning">LEVEL UPGRADE</span> - Student moving to higher education level</li>
                                <li><span class="badge badge-success">AMOUNT CHANGE</span> - Same scholarship, different amount</li>
                            </ul>

                            <h6><strong>Important Notes:</strong></h6>
                            <ul class="small">
                                <li>Students must have <strong>ACTIVE</strong> status to be eligible for renewal</li>
                                <li>Review deadline should allow sufficient time for document verification</li>
                                <li>Amount changes require admin approval based on academic performance</li>
                                <li>Level upgrades maintain scholarship amounts unless justified</li>
                            </ul>

                            <div class="alert alert-warning">
                                <strong>Policy Reminder:</strong> All renewal decisions are admin-controlled. No automatic approvals or terminations.
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calculator"></i> Amount Calculator
                            </h3>
                        </div>
                        <div class="card-body">
                            <div id="amount_info">
                                <p><strong>Current Amount:</strong> <span id="current_amount">-</span></p>
                                <p><strong>Requested Amount:</strong> <span id="requested_amount_display">-</span></p>
                                <p><strong>Difference:</strong> <span id="amount_difference">-</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentScholarshipSelect = document.querySelector('select[name="current_scholarship_id"]');
    const requestedScholarshipSelect = document.querySelector('select[name="requested_scholarship_id"]');
    const requestedAmountInput = document.querySelector('input[name="requested_amount"]');
    const renewalTypeSelect = document.querySelector('select[name="renewal_type"]');
    
    function updateAmountDisplay() {
        const currentOption = currentScholarshipSelect.options[currentScholarshipSelect.selectedIndex];
        const currentAmount = currentOption ? parseFloat(currentOption.dataset.amount) || 0 : 0;
        const requestedAmount = parseFloat(requestedAmountInput.value) || 0;
        const difference = requestedAmount - currentAmount;
        
        document.getElementById('current_amount').textContent = currentAmount.toLocaleString('en-BD', {
            style: 'currency',
            currency: 'BDT',
            minimumFractionDigits: 2
        }).replace('BDT', '') + ' BDT';
        
        document.getElementById('requested_amount_display').textContent = requestedAmount.toLocaleString('en-BD', {
            style: 'currency',
            currency: 'BDT',
            minimumFractionDigits: 2
        }).replace('BDT', '') + ' BDT';
        
        const differenceElement = document.getElementById('amount_difference');
        if (difference > 0) {
            differenceElement.innerHTML = '<span class="text-success">+' + difference.toLocaleString('en-BD', {
                style: 'currency',
                currency: 'BDT',
                minimumFractionDigits: 2
            }).replace('BDT', '') + ' BDT</span>';
        } else if (difference < 0) {
            differenceElement.innerHTML = '<span class="text-danger">' + difference.toLocaleString('en-BD', {
                style: 'currency',
                currency: 'BDT',
                minimumFractionDigits: 2
            }).replace('BDT', '') + ' BDT</span>';
        } else {
            differenceElement.innerHTML = '<span class="text-muted">No change</span>';
        }
    }
    
    currentScholarshipSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.dataset.amount) {
            requestedAmountInput.value = selectedOption.dataset.amount;
            updateAmountDisplay();
        }
    });
    
    requestedScholarshipSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.dataset.amount) {
            requestedAmountInput.value = selectedOption.dataset.amount;
            updateAmountDisplay();
        }
    });
    
    requestedAmountInput.addEventListener('input', updateAmountDisplay);
    
    renewalTypeSelect.addEventListener('change', function() {
        if (this.value === 'SAME_LEVEL') {
            requestedScholarshipSelect.value = '';
            const currentOption = currentScholarshipSelect.options[currentScholarshipSelect.selectedIndex];
            if (currentOption && currentOption.dataset.amount) {
                requestedAmountInput.value = currentOption.dataset.amount;
            }
        }
        updateAmountDisplay();
    });
});
</script>
@endsection