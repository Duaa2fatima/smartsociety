<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'flat_id',
        'resident_type',
        'avatar',
        'emergency_contact',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'avatar_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get avatar URL with robust fallback to UI Avatars
     */
    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->avatar)) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }
            if (file_exists(public_path($this->avatar))) {
                return asset($this->avatar);
            }
        }

        $bg = match ($this->role) {
            'admin' => 'ef4444',
            'security' => 'f59e0b',
            'staff' => '06b6d4',
            default => '3b82f6',
        };
        $name = urlencode($this->name ?: 'User');

        return "https://ui-avatars.com/api/?name={$name}&background={$bg}&color=ffffff&bold=true&size=128";
    }

    /**
     * Check if user has admin role
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a resident
     */
    public function isResident(): bool
    {
        return $this->role === 'resident';
    }

    /**
     * Check if user is security guard
     */
    public function isSecurity(): bool
    {
        return $this->role === 'security';
    }

    /**
     * Check if user is staff/technician
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * @return BelongsTo<Flat, User>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /**
     * @return HasMany<Vehicle>
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    /**
     * @return HasMany<FamilyMember>
     */
    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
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
        return $this->hasMany(VisitorPass::class, 'resident_id');
    }

    /**
     * @return HasMany<Complaint>
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'resident_id');
    }

    /**
     * @return HasMany<Complaint>
     */
    public function assignedComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'assigned_to');
    }

    /**
     * @return HasMany<AmenityBooking>
     */
    public function amenityBookings(): HasMany
    {
        return $this->hasMany(AmenityBooking::class, 'resident_id');
    }

    /**
     * @return HasMany<PollVote>
     */
    public function pollVotes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    /**
     * @return HasMany<AuditLog>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
