<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitorPass extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pass_code',
        'resident_id',
        'flat_id',
        'visitor_name',
        'visitor_phone',
        'visitor_type',
        'company_name',
        'vehicle_number',
        'valid_from',
        'valid_to',
        'pass_type',
        'status',
        'checked_in_at',
        'checked_out_at',
        'checked_in_by',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valid_from' => 'datetime',
            'valid_to' => 'datetime',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, VisitorPass>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resident_id');
    }

    /**
     * @return BelongsTo<Flat, VisitorPass>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /**
     * @return BelongsTo<User, VisitorPass>
     */
    public function securityGuard(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    /**
     * @return HasMany<VisitorLog>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(VisitorLog::class, 'pass_id');
    }

    /**
     * Check if pass is currently valid in time window
     */
    public function isCurrentlyValid(): bool
    {
        $now = now();

        return $this->status === 'approved' && $now->between($this->valid_from, $this->valid_to);
    }
}
