@extends('layouts.dashboard_layout')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Billing Configurations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Billing Configurations</li>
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
                                <i class="fas fa-cog"></i> Monthly Billing Settings
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('billing.configurations.update') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="office_rent_monthly">
                                                <i class="fas fa-building"></i> Monthly Office Rent (BDT)
                                            </label>
                                            <input type="number" 
                                                   class="form-control @error('office_rent_monthly') is-invalid @enderror" 
                                                   id="office_rent_monthly" 
                                                   name="office_rent_monthly" 
                                                   value="{{ old('office_rent_monthly', $configurations->where('config_key', 'office_rent_monthly')->first()->config_value ?? 0) }}" 
                                                   step="0.01" 
                                                   min="0" 
                                                   required>
                                            @error('office_rent_monthly')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Enter the monthly office rent amount in Bangladesh
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="coordinator_salary_monthly">
                                                <i class="fas fa-user-tie"></i> Monthly Coordinator Salary (BDT)
                                            </label>
                                            <input type="number" 
                                                   class="form-control @error('coordinator_salary_monthly') is-invalid @enderror" 
                                                   id="coordinator_salary_monthly" 
                                                   name="coordinator_salary_monthly" 
                                                   value="{{ old('coordinator_salary_monthly', $configurations->where('config_key', 'coordinator_salary_monthly')->first()->config_value ?? 0) }}" 
                                                   step="0.01" 
                                                   min="0" 
                                                   required>
                                            @error('coordinator_salary_monthly')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Enter the monthly coordinator salary amount
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Billing Settings
                                    </button>
                                    <a href="{{ route('enhanced.billing.index') }}" class="btn btn-info ml-2">
                                        <i class="fas fa-file-invoice-dollar"></i> View Enhanced Billing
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
                                <i class="fas fa-info-circle"></i> Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-calculator"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Monthly Fixed Costs</span>
                                    <span class="info-box-number">
                                        {{ number_format(($configurations->where('config_key', 'office_rent_monthly')->first()->config_value ?? 0) + ($configurations->where('config_key', 'coordinator_salary_monthly')->first()->config_value ?? 0), 2) }} BDT
                                    </span>
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h5><i class="fas fa-lightbulb"></i> How it works:</h5>
                                <ul class="mb-0">
                                    <li>Office rent and coordinator salary are allocated across all mentors</li>
                                    <li>Each mentor pays a proportional share based on their students</li>
                                    <li>Bills are generated monthly with all costs included</li>
                                    <li>Settings can be updated anytime for future bills</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection