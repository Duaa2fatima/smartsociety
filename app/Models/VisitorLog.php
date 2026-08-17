<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorLog extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pass_id',
        'visitor_name',
        'phone',
        'visitor_type',
        'company',
        'vehicle_number',
        'flat_id',
        'security_guard_id',
        'entry_time',
        'exit_time',
        'status',
        'photo_path',
        'purpose',
        'gate_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'entry_time' => 'datetime',
            'exit_time' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<VisitorPass, VisitorLog>
     */
    public function pass(): BelongsTo
    {
        return $this->belongsTo(VisitorPass::class, 'pass_id');
    }

    /**
     * @return BelongsTo<Flat, VisitorLog>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /**
     * @return BelongsTo<User, VisitorLog>
     */
    public function securityGuard(): BelongsTo
    {
        return $this->belongsTo(User::class, 'security_guard_id');
    }

    /**
     * Check if this visitor is currently overstaying (> 45 min without checkout)
     */
    public function isOverstaying(): bool
    {
        if ($this->status === 'checked_out' || $this->exit_time !== null) {
            return false;
        }

        return $this->entry_time->diffInMinutes(now()) > 45;
    }
}
