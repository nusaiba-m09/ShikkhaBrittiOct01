<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $table = 'achievements';
    
    protected $fillable = [
        'student_id', 'achievement_title', 'achievement_description', 'achievement_date'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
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
