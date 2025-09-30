<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Builder;


class MonthlyStatement extends Model
{

    protected $table = 'monthly_statements';
    
    protected $fillable = [
        'student_id', 'scholarship_id', 'approved_amount', 'approval_cost',
        'charges', 'grand_total', 'month_year', 'note', 'account_id', 'status'
    ];

    // protected $primaryKey = 'id';
    // public $incrementing = false;

    const payment_status = array('PENDING', 'PAID');

    /**
     * Get the charges for this statement
     */
    public function getChargesAttribute($value)
    {
        return $value ?? 0.00;
    }

    /**
     * Get the grand total for this statement
     */
    public function getGrandTotalAttribute($value)
    {
        return $value ?? $this->approved_amount;
    }

    /**
     * Calculate charges based on account type
     */
    public function calculateCharges()
    {
        if (!$this->account || !$this->approved_amount) {
            return 0.00;
        }

        return \App\Services\ChargingService::calculateCharges(
            $this->account->account_type, 
            $this->approved_amount
        );
    }

    /**
     * Calculate grand total
     */
    public function calculateGrandTotal()
    {
        $charges = $this->calculateCharges();
        return \App\Services\ChargingService::calculateGrandTotal(
            $this->approved_amount, 
            $charges
        );
    }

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
        static::creating(function ($model){
            $id = MonthlyStatement::max('id');
            if (!$id){
                $id = 1;
            }
            $model->id = $id+1;
        });
    }

    
}
