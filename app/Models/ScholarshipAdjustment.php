<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipAdjustment extends Model
{
    protected $fillable = [
        'student_id',
        'scholarship_id',
        'original_amount',
        'adjusted_amount',
        'adjustment_reason',
        'adjusted_by',
        'adjustment_date'
    ];

    protected $casts = [
        'adjustment_date' => 'datetime',
        'original_amount' => 'decimal:2',
        'adjusted_amount' => 'decimal:2'
    ];

    /**
     * Get the student that owns the adjustment
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the scholarship that was adjusted
     */
    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    /**
     * Get the admin who made the adjustment
     */
    public function adjustedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }

    /**
     * Get the adjustment amount (difference between original and adjusted)
     */
    public function getAdjustmentAmountAttribute()
    {
        return $this->original_amount - $this->adjusted_amount;
    }

    /**
     * Get the adjustment percentage
     */
    public function getAdjustmentPercentageAttribute()
    {
        if ($this->original_amount > 0) {
            return round((($this->original_amount - $this->adjusted_amount) / $this->original_amount) * 100, 2);
        }
        return 0;
    }

    /**
     * Check if this is a reduction
     */
    public function getIsReductionAttribute()
    {
        return $this->adjusted_amount < $this->original_amount;
    }

    /**
     * Check if this is an increase
     */
    public function getIsIncreaseAttribute()
    {
        return $this->adjusted_amount > $this->original_amount;
    }
}


