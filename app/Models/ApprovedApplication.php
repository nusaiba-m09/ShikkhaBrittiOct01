<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApprovedApplication extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tenant_id', 'student_id', 'scholarship_id', 'approved_amount',
        'approved_cost', 'approval_cost', 'from_date', 'to_date', 'approval_date', 'approved_by', 'account_id'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model){
            if (session()->has('tenant_id')) {
                $model->tenant_id = session()->get('tenant_id');
            }
        });
    }
}
