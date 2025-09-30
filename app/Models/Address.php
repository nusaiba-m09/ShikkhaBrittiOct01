<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    // use HasFactory;
    
    protected $table = 'addresses';
    
    protected $fillable = [
        'addressable_id', 'addressable_type', 'division', 'district',
        'upazila', 'area', 'address_type', 'same_as_present', 'status'
    ];
    
    public function addressable()
    {
        return $this->morphTo();
    }


//    protected static function booted()
//    {
//        static::addGlobalScope(new TenantScope);
//
//        static::creating(function ($model) {
//            if (session()->has('tenant_id')) {
//                $model->tenant_id = session()->get('tenant_id');
//            }
//        });
//    }
}
