<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;

class OrderService
{
    public function syncPaymentStatus(Order $order, Payment $payment): void
    {
        $attributes = [
            'payment_status' => $this->mapPaymentStatus($payment->status),
        ];

        if ($payment->status === Payment::STATUS_PENDING && $order->status === Order::STATUS_EXPIRED) {
            $attributes['status'] = Order::STATUS_PLACED;
            $attributes['expired_at'] = null;
        }

        if ($payment->status === Payment::STATUS_PAID && $payment->paid_at) {
            $attributes['paid_at'] = $payment->paid_at;
        }

        if ($payment->status === Payment::STATUS_EXPIRED && $payment->expired_at) {
            $attributes['expired_at'] = $payment->expired_at;
        }

        $order->forceFill($attributes)->save();
    }

    public function markExpired(Order $order): void
    {
        if ($order->status === Order::STATUS_COMPLETED) {
            return;
        }

        $order->forceFill([
            'status' => Order::STATUS_EXPIRED,
            'expired_at' => $order->expired_at ?? now(),
        ])->save();
    }

    private function mapPaymentStatus(string $paymentStatus): string
    {
        return match ($paymentStatus) {
            Payment::STATUS_PENDING => Order::PAYMENT_STATUS_PENDING,
            Payment::STATUS_PAID => Order::PAYMENT_STATUS_PAID,
            Payment::STATUS_FAILED => Order::PAYMENT_STATUS_FAILED,
            Payment::STATUS_EXPIRED => Order::PAYMENT_STATUS_EXPIRED,
            default => Order::PAYMENT_STATUS_UNPAID,
        };
    }
}
