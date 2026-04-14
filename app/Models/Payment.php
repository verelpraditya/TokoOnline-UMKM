<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    public const METHOD_CASH = 'cash_outlet';
    public const METHOD_QRIS = 'qris_pakasir';

    public const PROVIDER_MANUAL = 'manual';
    public const PROVIDER_PAKASIR = 'pakasir';

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'order_id',
        'payment_code',
        'method',
        'provider',
        'status',
        'amount',
        'provider_reference',
        'provider_invoice_id',
        'provider_qr_string',
        'payment_url',
        'expired_at',
        'paid_at',
        'failed_at',
        'cash_received_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
            'failed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentLog::class)->latest('id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cash_received_by_user_id');
    }
}
