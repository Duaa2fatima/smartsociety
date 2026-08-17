<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceInvoice extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'invoice_number',
        'flat_id',
        'user_id',
        'billing_month',
        'base_maintenance',
        'water_charges',
        'security_charges',
        'sinking_fund',
        'repair_charges',
        'penalty_amount',
        'total_amount',
        'due_date',
        'status',
        'paid_at',
        'payment_method',
        'transaction_reference',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_maintenance' => 'decimal:2',
            'water_charges' => 'decimal:2',
            'security_charges' => 'decimal:2',
            'sinking_fund' => 'decimal:2',
            'repair_charges' => 'decimal:2',
            'penalty_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Flat, MaintenanceInvoice>
     */
    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /**
     * @return BelongsTo<User, MaintenanceInvoice>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<PaymentTransaction>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
