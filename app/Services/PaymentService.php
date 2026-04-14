<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly PakasirGateway $gateway,
        private readonly OrderCodeService $codeService,
        private readonly OrderService $orderService,
    ) {
    }

    public function createCashPayment(Order $order): Payment
    {
        $payment = $order->payments()->create([
            'payment_code' => $this->codeService->makePaymentCode(),
            'method' => Payment::METHOD_CASH,
            'provider' => Payment::PROVIDER_MANUAL,
            'status' => Payment::STATUS_UNPAID,
            'amount' => $order->total_amount,
        ]);

        $this->logEvent($payment, 'manual_mark_unpaid', 'internal', ['order_code' => $order->order_code], 'Payment cash dibuat.');
        $this->orderService->syncPaymentStatus($order->fresh(), $payment);

        return $payment->fresh();
    }

    public function createQrisPayment(Order $order): Payment
    {
        $payment = DB::transaction(function () use ($order): Payment {
            $payment = $order->payments()->create([
                'payment_code' => $this->codeService->makePaymentCode(),
                'method' => Payment::METHOD_QRIS,
                'provider' => Payment::PROVIDER_PAKASIR,
                'status' => Payment::STATUS_PENDING,
                'amount' => $order->total_amount,
            ]);

            $payload = $this->gateway->createQrisPayment($order, $payment);

            $payment->update([
                'provider_reference' => $payload['provider_reference'] ?? null,
                'provider_invoice_id' => $payload['provider_invoice_id'] ?? null,
                'provider_qr_string' => $payload['provider_qr_string'] ?? null,
                'payment_url' => $payload['payment_url'] ?? null,
                'expired_at' => $payload['expired_at'] ?? null,
            ]);

            $this->logEvent($payment, 'create_response', 'outbound', $payload['raw_payload'] ?? $payload, 'Payment QRIS stub dibuat.');

            $this->orderService->syncPaymentStatus($order->fresh(), $payment->fresh());

            return $payment->fresh();
        });

        return $payment;
    }

    public function refreshPayment(Payment $payment): Payment
    {
        $payment = $payment->fresh();

        if (! $payment || $payment->method !== Payment::METHOD_QRIS) {
            return $payment;
        }

        if (in_array($payment->status, [Payment::STATUS_PAID, Payment::STATUS_FAILED, Payment::STATUS_EXPIRED], true)) {
            return $payment;
        }

        $statusPayload = $this->gateway->fetchPaymentStatus($payment);

        if (($statusPayload['status'] ?? null) === Payment::STATUS_EXPIRED) {
            $payment = $this->markExpired($payment, $statusPayload);
        }

        return $payment->fresh();
    }

    public function retryQrisPayment(Order $order): Payment
    {
        $current = $order->payments()->latest('id')->first();

        if ($current && $current->status === Payment::STATUS_PENDING) {
            $this->markExpired($current, ['event_id' => 'manual-retry-'.$current->id]);
        }

        return $this->createQrisPayment($order->fresh());
    }

    public function applyProviderStatus(Payment $payment, string $status, array $payload = [], ?bool $signatureValid = null): Payment
    {
        return match ($status) {
            Payment::STATUS_PAID => $this->markPaid($payment, $payload, $signatureValid),
            Payment::STATUS_FAILED => $this->markFailed($payment, $payload, $signatureValid),
            Payment::STATUS_EXPIRED => $this->markExpired($payment, $payload, $signatureValid),
            default => $payment,
        };
    }

    public function logEvent(Payment $payment, string $eventType, string $direction, array $payload = [], ?string $notes = null, ?bool $signatureValid = null, ?int $httpStatus = null): void
    {
        $payment->logs()->create([
            'event_type' => $eventType,
            'direction' => $direction,
            'provider_reference' => $payload['provider_reference'] ?? $payment->provider_reference,
            'provider_event_id' => $payload['event_id'] ?? null,
            'http_status' => $httpStatus,
            'signature_valid' => $signatureValid,
            'payload' => $payload === [] ? null : json_encode($payload, JSON_PRETTY_PRINT),
            'notes' => $notes,
        ]);
    }

    private function markPaid(Payment $payment, array $payload = [], ?bool $signatureValid = null): Payment
    {
        if ($payment->status === Payment::STATUS_PAID) {
            return $payment;
        }

        $payment->forceFill([
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
        ])->save();

        $this->logEvent($payment, 'callback_processed', 'inbound', $payload, 'Payment ditandai paid.', $signatureValid);
        $this->orderService->syncPaymentStatus($payment->order->fresh(), $payment->fresh());

        return $payment->fresh();
    }

    private function markFailed(Payment $payment, array $payload = [], ?bool $signatureValid = null): Payment
    {
        if ($payment->status === Payment::STATUS_FAILED) {
            return $payment;
        }

        $payment->forceFill([
            'status' => Payment::STATUS_FAILED,
            'failed_at' => now(),
        ])->save();

        $this->logEvent($payment, 'callback_processed', 'inbound', $payload, 'Payment ditandai failed.', $signatureValid);
        $this->orderService->syncPaymentStatus($payment->order->fresh(), $payment->fresh());

        return $payment->fresh();
    }

    private function markExpired(Payment $payment, array $payload = [], ?bool $signatureValid = null): Payment
    {
        if ($payment->status === Payment::STATUS_EXPIRED) {
            return $payment;
        }

        $payment->forceFill([
            'status' => Payment::STATUS_EXPIRED,
            'expired_at' => $payment->expired_at ?? now(),
        ])->save();

        $this->logEvent($payment, 'status_check_response', 'internal', $payload, 'Payment ditandai expired.', $signatureValid);
        $this->orderService->syncPaymentStatus($payment->order->fresh(), $payment->fresh());
        $this->orderService->markExpired($payment->order->fresh());

        return $payment->fresh();
    }
}
