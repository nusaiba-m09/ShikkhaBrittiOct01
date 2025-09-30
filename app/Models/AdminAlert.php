<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'alert_type',
        'priority',
        'title',
        'message',
        'action_required',
        'status',
        'reviewed_by',
        'reviewed_at',
        'deadline',
        'admin_notes'
    ];

    protected $casts = [
        'action_required' => 'boolean',
        'reviewed_at' => 'datetime',
        'deadline' => 'date'
    ];

    // Alert types
    const TYPE_RENEWAL_DUE = 'RENEWAL_DUE';
    const TYPE_SSC_COMPLETED = 'SSC_COMPLETED';
    const TYPE_HSC_COMPLETED = 'HSC_COMPLETED';
    const TYPE_POOR_PERFORMANCE = 'POOR_PERFORMANCE';
    const TYPE_GRADUATION_COMPLETED = 'GRADUATION_COMPLETED';
    const TYPE_LEVEL_UPGRADE_REQUEST = 'LEVEL_UPGRADE_REQUEST';
    const TYPE_DOCUMENT_MISSING = 'DOCUMENT_MISSING';
    const TYPE_NEW_APPLICATION = 'NEW_APPLICATION';

    // Priority levels
    const PRIORITY_LOW = 'LOW';
    const PRIORITY_MEDIUM = 'MEDIUM';
    const PRIORITY_HIGH = 'HIGH';
    const PRIORITY_CRITICAL = 'CRITICAL';

    // Status types
    const STATUS_PENDING = 'PENDING';
    const STATUS_REVIEWED = 'REVIEWED';
    const STATUS_RESOLVED = 'RESOLVED';
    const STATUS_DISMISSED = 'DISMISSED';

    /**
     * Student relationship
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Reviewed by user relationship
     */
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope for pending alerts
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for high priority alerts
     */
    public function scopeHighPriority($query)
    {
        return $query->whereIn('priority', [self::PRIORITY_HIGH, self::PRIORITY_CRITICAL]);
    }

    /**
     * Scope for critical alerts
     */
    public function scopeCritical($query)
    {
        return $query->where('priority', self::PRIORITY_CRITICAL);
    }

    /**
     * Get priority badge class for UI
     */
    public function getPriorityBadgeClass()
    {
        return match($this->priority) {
            self::PRIORITY_CRITICAL => 'badge-danger',
            self::PRIORITY_HIGH => 'badge-warning',
            self::PRIORITY_MEDIUM => 'badge-info',
            self::PRIORITY_LOW => 'badge-secondary',
            default => 'badge-secondary'
        };
    }

    /**
     * Mark alert as reviewed
     */
    public function markAsReviewed($userId, $notes = null)
    {
        $this->update([
            'status' => self::STATUS_REVIEWED,
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
            'admin_notes' => $notes
        ]);
    }
}
