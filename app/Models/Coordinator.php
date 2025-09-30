<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
{
    protected $fillable = [
        'coordinator_name',
        'user_id',
        'tenant_id',
        'coordinator_account_type',
        'coordinator_account_institution',
        'coordinator_account_number'
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model){
            if (session()->has('tenant_id')) {
                $model->tenant_id = session()->get('tenant_id');
            }
        });
    }

    public function student_accounts()
    {
        return $this->morphMany(Account::class, 'accountable');
    }
}
