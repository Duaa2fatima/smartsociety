<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Flat extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'block',
        'floor',
        'flat_number',
        'type',
        'square_feet',
        'occupancy_status',
        'owner_name',
        'owner_phone',
        'owner_email',
        'notes',
    ];

    /**
     * @return HasMany<User>
     */
    public function residents(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasOne<User>
     */
    public function primaryResident(): HasOne
    {
        return $this->hasOne(User::class)->where('role', 'resident')->latestOfMany();
    }

    /**
     * @return HasMany<Vehicle>
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    /**
     * @return HasMany<MaintenanceInvoice>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(MaintenanceInvoice::class);
    }

    /**
     * @return HasMany<VisitorPass>
     */
    public function visitorPasses(): HasMany
    {
        return $this->hasMany(VisitorPass::class);
    }

    /**
     * @return HasMany<VisitorLog>
     */
    public function visitorLogs(): HasMany
    {
        return $this->hasMany(VisitorLog::class);
    }

    /**
     * @return HasMany<Complaint>
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    /**
     * @return HasMany<AmenityBooking>
     */
    public function amenityBookings(): HasMany
    {
        return $this->hasMany(AmenityBooking::class);
    }
}
