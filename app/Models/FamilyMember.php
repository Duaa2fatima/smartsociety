<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'flat_id',
        'name',
        'relation',
        'phone',
    ];

    /**
     * @return BelongsTo<User, FamilyMember>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Flat, FamilyMember>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }
}
