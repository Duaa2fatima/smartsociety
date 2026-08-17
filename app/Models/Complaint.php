<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ticket_number',
        'resident_id',
        'flat_id',
        'category',
        'title',
        'description',
        'priority',
        'photo_path',
        'status',
        'assigned_to',
        'sla_hours',
        'sla_due_at',
        'resolution_notes',
        'resolved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sla_due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, Complaint>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resident_id');
    }

    /**
     * @return BelongsTo<Flat, Complaint>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /**
     * @return BelongsTo<User, Complaint>
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Determine SLA status: 'ontime', 'warning', 'breached'
     */
    public function getSlaStatusAttribute(): string
    {
        if ($this->status === 'resolved' || $this->status === 'closed') {
            return 'resolved';
        }

        if (! $this->sla_due_at) {
            return 'normal';
        }

        if (now()->greaterThan($this->sla_due_at)) {
            return 'breached';
        }

        if (now()->diffInHours($this->sla_due_at, false) <= 4) {
            return 'warning';
        }

        return 'ontime';
    }
}
