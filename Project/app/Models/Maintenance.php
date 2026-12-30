<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'maintenances';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'garden_id',
        'booking_id',
        'assigned_to',
        'title',
        'category',
        'due_date',
        'priority',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * The garden associated with this maintenance task.
     */
    public function garden(): BelongsTo
    {
        return $this->belongsTo(Garden::class);
    }

    /**
     * Customer booking associated with this maintenance task (if scheduled from a booking).
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Staff/Gardener user assigned to execute this maintenance task.
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Priority badge CSS helper.
     */
    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'High' => 'bg-danger-subtle text-danger border border-danger-subtle',
            'Medium' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            default => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        };
    }

    /**
     * Status badge CSS helper.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Completed' => 'status-pill-active',
            'In Progress' => 'status-pill-active',
            default => 'status-pill-inactive',
        };
    }
}
