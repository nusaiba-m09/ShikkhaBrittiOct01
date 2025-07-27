<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'milestone_type',
        'completion_date',
        'verification_status',
        'documents_submitted',
        'verified_by',
        'notes'
    ];

    protected $casts = [
        'completion_date' => 'date',
        'documents_submitted' => 'boolean'
    ];

    // Milestone types
    const MILESTONE_SSC_COMPLETED = 'SSC_COMPLETED';
    const MILESTONE_HSC_COMPLETED = 'HSC_COMPLETED';
    const MILESTONE_GRADUATED = 'GRADUATED';
    const MILESTONE_LEVEL_CHANGE = 'LEVEL_CHANGE';

    // Verification statuses
    const STATUS_PENDING = 'PENDING';
    const STATUS_VERIFIED = 'VERIFIED';
    const STATUS_REJECTED = 'REJECTED';

    /**
     * Student relationship
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Verified by user relationship
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope for pending milestones
     */
    public function scopePending($query)
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    /**
     * Scope for verified milestones
     */
    public function scopeVerified($query)
    {
        return $query->where('verification_status', self::STATUS_VERIFIED);
    }
}
