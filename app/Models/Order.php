<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PLACED = 'placed';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY_FOR_PICKUP = 'ready_for_pickup';
    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';

    public const PAYMENT_METHOD_CASH = 'cash_outlet';
    public const PAYMENT_METHOD_QRIS = 'qris_pakasir';

    public const PAYMENT_STATUS_UNPAID = 'unpaid';
    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_FAILED = 'failed';
    public const PAYMENT_STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'order_code',
        'access_token',
        'customer_name',
        'customer_phone',
        'customer_note',
        'fulfillment_method',
        'payment_method',
        'payment_status',
        'status',
        'subtotal_amount',
        'discount_amount',
        'delivery_fee_amount',
        'total_amount',
        'placed_at',
        'paid_at',
        'processing_at',
        'ready_at',
        'out_for_delivery_at',
        'completed_at',
        'cancelled_at',
        'expired_at',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_amount' => 'integer',
            'discount_amount' => 'integer',
            'delivery_fee_amount' => 'integer',
            'total_amount' => 'integer',
            'placed_at' => 'datetime',
            'paid_at' => 'datetime',
            'processing_at' => 'datetime',
            'ready_at' => 'datetime',
            'out_for_delivery_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    public function latestPayment(): ?Payment
    {
        return $this->payments->first();
    }
}
