<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'subject',
        'status',
        'deadline',
        'reminder_hours',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Check if the task is overdue (past deadline and not completed).
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->deadline->isPast() && $this->status !== 'completed';
    }

    /**
     * Check if the task is approaching its deadline (within reminder_hours and not completed).
     */
    public function getIsDueSoonAttribute(): bool
    {
        if ($this->status === 'completed' || $this->deadline->isPast()) {
            return false;
        }

        $hoursRemaining = now()->diffInHours($this->deadline, false);
        return $hoursRemaining >= 0 && $hoursRemaining <= $this->reminder_hours;
    }
}
