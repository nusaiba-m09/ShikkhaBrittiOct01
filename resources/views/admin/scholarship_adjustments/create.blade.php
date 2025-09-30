@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create Scholarship Adjustment</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('scholarship-adjustments.index') }}">Scholarship Adjustments</a>
                        </li>
                        <li class="breadcrumb-item active">Create Adjustment</li>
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
                                <i class="fas fa-adjust"></i> Adjust Student Scholarship Amount
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Note:</strong> This feature allows you to reduce or increase a student's scholarship amount based on their performance. 
                                The adjusted amount will automatically update in monthly statements and charges will be recalculated accordingly.
                            </div>

                            <form method="POST" action="{{ route('scholarship-adjustments.store') }}">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="scholarship_id">Select Scholarship *</label>
                                            <select name="scholarship_id" id="scholarship_id" class="form-control @error('scholarship_id') is-invalid @enderror" required>
                                                <option value="">Choose a scholarship...</option>
                                                @foreach($scholarships as $scholarship)
                                                    <option value="{{ $scholarship->id }}" data-amount="{{ $scholarship->amount }}"
                                                        @if($selectedScholarshipId == $scholarship->id) selected @endif>
                                                        {{ $scholarship->scholarship_title }} - {{ $scholarship->level }} ({{ number_format($scholarship->amount, 2) }} BDT)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('scholarship_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="student_id">Select Student *</label>
                                            <select name="student_id" id="student_id" class="form-control @error('student_id') is-invalid @enderror" required 
                                                @if(!$selectedScholarshipId) disabled @endif>
                                                <option value="">@if($selectedScholarshipId) Choose a student... @else First select a scholarship... @endif</option>
                                                @if($selectedStudent && $selectedScholarship)
                                                    <option value="{{ $selectedStudent->id }}" selected data-current-amount="{{ $originalAmount }}">
                                                        {{ $selectedStudent->name }} ({{ $selectedStudent->sid }}) - Current: {{ number_format($originalAmount, 2) }} BDT
                                                    </option>
                                                @endif
                                            </select>
                                            @error('student_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Original Scholarship Amount</label>
                                            <div class="input-group">
                                                <input type="text" id="original_amount" class="form-control" readonly 
                                                    value="@if($originalAmount){{ number_format($originalAmount, 2) }}@endif">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">BDT</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="adjusted_amount">New Amount *</label>
                                            <div class="input-group">
                                                <input type="number" name="adjusted_amount" id="adjusted_amount" 
                                                       class="form-control @error('adjusted_amount') is-invalid @enderror" 
                                                       step="0.01" min="0" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">BDT</span>
                                                </div>
                                            </div>
                                            @error('adjusted_amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Difference</label>
                                            <div class="input-group">
                                                <input type="text" id="difference" class="form-control" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">BDT</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="adjustment_reason">Reason for Adjustment *</label>
                                    <textarea name="adjustment_reason" id="adjustment_reason" rows="4" 
                                              class="form-control @error('adjustment_reason') is-invalid @enderror" 
                                              placeholder="Explain why you are adjusting this student's scholarship amount (e.g., poor academic performance, disciplinary issues, etc.)" required></textarea>
                                    @error('adjustment_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Create Adjustment
                                    </button>
                                    <a href="{{ route('scholarship-adjustments.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fas fa-arrow-left"></i> Back to Adjustments
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scholarshipSelect = document.getElementById('scholarship_id');
    const studentSelect = document.getElementById('student_id');
    const originalAmountInput = document.getElementById('original_amount');
    const adjustedAmountInput = document.getElementById('adjusted_amount');
    const differenceInput = document.getElementById('difference');

    // Check if we have pre-selected values
    const selectedScholarshipId = '{{ $selectedScholarshipId }}';
    const selectedStudentId = '{{ $selectedStudentId }}';
    const preSelectedOriginalAmount = '{{ $originalAmount }}';

    // If we have pre-selected values, load students and set up the form
    if (selectedScholarshipId && selectedStudentId) {
        loadStudentsForScholarship(selectedScholarshipId, selectedStudentId);
        if (preSelectedOriginalAmount) {
            originalAmountInput.value = parseFloat(preSelectedOriginalAmount).toFixed(2);
        }
    }

    // When scholarship is selected, load students
    scholarshipSelect.addEventListener('change', function() {
        const scholarshipId = this.value;
        if (scholarshipId) {
            loadStudentsForScholarship(scholarshipId);
            updateOriginalAmount();
        } else {
            studentSelect.innerHTML = '<option value="">First select a scholarship...</option>';
            studentSelect.disabled = true;
            originalAmountInput.value = '';
            adjustedAmountInput.value = '';
            differenceInput.value = '';
        }
    });

    // When student is selected, update original amount
    studentSelect.addEventListener('change', function() {
        updateOriginalAmount();
    });

    // When adjusted amount changes, calculate difference
    adjustedAmountInput.addEventListener('input', function() {
        calculateDifference();
    });

    function loadStudentsForScholarship(scholarshipId, preSelectedStudentId = null) {
        fetch(`/admin/scholarship-adjustments/${scholarshipId}/students`)
            .then(response => response.json())
            .then(students => {
                studentSelect.innerHTML = '<option value="">Choose a student...</option>';
                students.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = `${student.name} (${student.sid}) - Current: ${student.current_amount} BDT`;
                    option.dataset.currentAmount = student.current_amount;
                    
                    // Pre-select the student if specified
                    if (preSelectedStudentId && student.id == preSelectedStudentId) {
                        option.selected = true;
                    }
                    
                    studentSelect.appendChild(option);
                });
                studentSelect.disabled = false;
                
                // If we have a pre-selected student, update the original amount
                if (preSelectedStudentId) {
                    updateOriginalAmount();
                }
            })
            .catch(error => {
                console.error('Error loading students:', error);
                studentSelect.innerHTML = '<option value="">Error loading students</option>';
            });
    }

    function updateOriginalAmount() {
        const selectedStudent = studentSelect.options[studentSelect.selectedIndex];
        if (selectedStudent && selectedStudent.dataset.currentAmount) {
            originalAmountInput.value = selectedStudent.dataset.currentAmount;
            calculateDifference();
        }
    }

    function calculateDifference() {
        const originalAmount = parseFloat(originalAmountInput.value) || 0;
        const adjustedAmount = parseFloat(adjustedAmountInput.value) || 0;
        const difference = adjustedAmount - originalAmount;
        
        differenceInput.value = difference.toFixed(2);
        
        if (difference < 0) {
            differenceInput.classList.add('text-danger');
            differenceInput.classList.remove('text-success');
        } else if (difference > 0) {
            differenceInput.classList.add('text-success');
            differenceInput.classList.remove('text-danger');
        } else {
            differenceInput.classList.remove('text-danger', 'text-success');
        }
    }
});
</script>
@endsection

