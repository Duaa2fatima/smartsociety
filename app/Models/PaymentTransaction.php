<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'maintenance_invoice_id',
        'user_id',
        'transaction_id',
        'amount',
        'payment_method',
        'status',
        'gateway_response',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
        ];
    }

    /**
     * @return BelongsTo<MaintenanceInvoice, PaymentTransaction>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(MaintenanceInvoice::class, 'maintenance_invoice_id');
    }

    /**
     * @return BelongsTo<User, PaymentTransaction>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
