@extends('layouts.web')

@section('content')
<section class="page-title title-bg8">
    <div class="d-table">
        <div class="d-table-cell">
            <h2>Apply for Renewal</h2>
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
                <li>Apply for Renewal</li>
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
                        <h3><i class='bx bx-refresh'></i> Scholarship Renewal Application</h3>
                        <p>Submit your renewal application for continued scholarship support</p>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5><i class='bx bx-info-circle'></i> Application Guidelines</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li><i class='bx bx-check text-success'></i> Ensure all academic information is accurate and up-to-date</li>
                                <li><i class='bx bx-check text-success'></i> Provide detailed achievements and financial need information</li>
                                <li><i class='bx bx-check text-success'></i> You can apply for renewal of current scholarship or upgrade to higher level</li>
                                <li><i class='bx bx-check text-success'></i> Only one active renewal application per scholarship is allowed</li>
                            </ul>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('student.renewals.store') }}" class="mt-4">
                        @csrf
                        
                        <div class="card">
                            <div class="card-header">
                                <h5><i class='bx bx-book-open'></i> Scholarship Selection</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="scholarship_id">Select Scholarship *</label>
                                    <select name="scholarship_id" id="scholarship_id" class="form-control @error('scholarship_id') is-invalid @enderror" required>
                                        <option value="">Choose a scholarship...</option>
                                        
                                        @if($currentScholarships->count() > 0)
                                            <optgroup label="Current Scholarships (Renewal)">
                                                @foreach($currentScholarships as $scholarship)
                                                    <option value="{{ $scholarship->scholarship_id }}" 
                                                            data-amount="{{ $scholarship->amount }}"
                                                            data-level="{{ $scholarship->level }}">
                                                        {{ $scholarship->scholarship_title }} - {{ $scholarship->level }} ({{ number_format($scholarship->amount, 2) }} BDT)
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                        
                                        @if($availableScholarships->count() > 0)
                                            <optgroup label="Available Upgrades">
                                                @foreach($availableScholarships as $scholarship)
                                                    <option value="{{ $scholarship->id }}" 
                                                            data-amount="{{ $scholarship->amount }}"
                                                            data-level="{{ $scholarship->level }}">
                                                        {{ $scholarship->scholarship_title }} - {{ $scholarship->level }} ({{ number_format($scholarship->amount, 2) }} BDT)
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                    @error('scholarship_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="level">Academic Level *</label>
                                            <input type="text" name="level" id="level" class="form-control @error('level') is-invalid @enderror" 
                                                   placeholder="e.g., Class 10, HSC, Undergraduate" required>
                                            @error('level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="class_degree">Class/Degree *</label>
                                            <input type="text" name="class_degree" id="class_degree" class="form-control @error('class_degree') is-invalid @enderror" 
                                                   placeholder="e.g., Science, Commerce, BSc" required>
                                            @error('class_degree')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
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
                                        <div class="form-group">
                                            <label for="marks_cgpa1">Latest Marks/CGPA *</label>
                                            <input type="text" name="marks_cgpa1" id="marks_cgpa1" class="form-control @error('marks_cgpa1') is-invalid @enderror" 
                                                   placeholder="e.g., 4.50 or 85%" required>
                                            @error('marks_cgpa1')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="date1">Date of Latest Result *</label>
                                            <input type="date" name="date1" id="date1" class="form-control @error('date1') is-invalid @enderror" required>
                                            @error('date1')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="marks_cgpa2">Previous Marks/CGPA (Optional)</label>
                                            <input type="text" name="marks_cgpa2" id="marks_cgpa2" class="form-control @error('marks_cgpa2') is-invalid @enderror" 
                                                   placeholder="e.g., 4.25 or 80%">
                                            @error('marks_cgpa2')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="date2">Date of Previous Result (Optional)</label>
                                            <input type="date" name="date2" id="date2" class="form-control @error('date2') is-invalid @enderror">
                                            @error('date2')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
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
                                    <label for="achievement">Academic Achievements & Activities *</label>
                                    <textarea name="achievement" id="achievement" rows="4" class="form-control @error('achievement') is-invalid @enderror" 
                                              placeholder="Describe your academic achievements, extracurricular activities, awards, competitions, etc." required></textarea>
                                    @error('achievement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="financial">Financial Need & Family Situation *</label>
                                    <textarea name="financial" id="financial" rows="4" class="form-control @error('financial') is-invalid @enderror" 
                                              placeholder="Describe your family's financial situation, why you need continued support, etc." required></textarea>
                                    @error('financial')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="opinion">Why Should You Receive This Renewal? *</label>
                                    <textarea name="opinion" id="opinion" rows="4" class="form-control @error('opinion') is-invalid @enderror" 
                                              placeholder="Explain why you deserve this renewal, your future goals, how you'll use the scholarship, etc." required></textarea>
                                    @error('opinion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class='bx bx-send'></i> Submit Renewal Application
                            </button>
                            <a href="{{ route('student.renewals.index') }}" class="btn btn-secondary btn-lg ml-2">
                                <i class='bx bx-arrow-back'></i> Back to Renewals
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scholarshipSelect = document.getElementById('scholarship_id');
    const levelInput = document.getElementById('level');
    const classDegreeInput = document.getElementById('class_degree');
    
    scholarshipSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const level = selectedOption.getAttribute('data-level');
            if (level) {
                levelInput.value = level;
            }
        }
    });
});
</script>
@endsection


