<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Amenity extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'icon',
        'description',
        'capacity',
        'open_time',
        'close_time',
        'slot_duration_minutes',
        'fee_per_hour',
        'rules',
        'image',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fee_per_hour' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<AmenityBooking>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(AmenityBooking::class);
    }
}
