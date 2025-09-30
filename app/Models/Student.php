<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // use HasFactory;
    
    protected $table = 'students';
    
    protected $fillable = [
        'user_id', 'sid', 'name', 'email', 'phone', 'dob', 'gender',
        'father_name', 'father_profession', 'mother_name', 'mother_profession',
        'siblings', 'family_income', 'income_source', 'other_scholarship',
        'reason', 'reference_name', 'reference_profession', 'reference_phone',
        'current_academic_level', 'scholarship_status', 'same_as_parmanent'
    ];

    public function address()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function present_address()
    {
        return $this->morphOne(Address::class, 'addressable')->where('address_type', 'PRESENT');
    }

    public function permanent_address()
    {
        return $this->morphOne(Address::class, 'addressable')->where('address_type', 'PERMANENT');
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function student_documents()
    {
        return  $this->documents();
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }

    public function degree_information()
    {
        return $this->hasOne(Degree::class);
    }

    public function scholarships()
    {
        return $this->belongsToMany(Scholarship::class, 'scholarship_student')->withoutGlobalScopes()->withPivot('is_approve');
    }

    public function student_accounts()
    {
        return $this->morphMany(Account::class, 'accountable');
    }

    public function student_active_account()
    {
        return $this->morphMany(Account::class, 'accountable')->where('account_status','ACTIVE');

    }

    public function monthly_statements()
    {
        return $this->hasMany(MonthlyStatement::class);
    }

    public function approvedApplications()
    {
        return $this->hasMany(ApprovedApplication::class);
    }

    public function academic_milestones()
    {
        return $this->hasMany(AcademicMilestone::class);
    }

    public function coordinator()
    {
        return $this->belongsTo(Coordinator::class);
    }


    //    protected static function booted()
    //    {
    //        static::addGlobalScope(new TenantScope);
    //
    //        static::creating(function ($model){
    //            if (session()->has('tenant_id')) {
    //                $model->tenant_id = session()->get('tenant_id');
    //            }
    //        });
    //    }
}
