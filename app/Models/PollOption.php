<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PollOption extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'poll_id',
        'option_text',
        'votes_count',
    ];

    /**
     * @return BelongsTo<Poll, PollOption>
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * @return HasMany<PollVote>
     */
    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    /**
     * Calculate percentage of total votes
     */
    public function getPercentageAttribute(): float
    {
        $total = $this->poll->total_votes;
        if ($total === 0) {
            return 0.0;
        }

        return round(($this->votes()->count() / $total) * 100, 1);
    }
}
