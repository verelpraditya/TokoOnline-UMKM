<?php

namespace Tests\Feature\Webhooks;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PakasirWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_webhook_marks_payment_paid(): void
    {
        [$order, $payment] = $this->createPendingQrisOrder();

        $payload = [
            'reference' => $payment->provider_reference,
            'status' => 'paid',
            'event_id' => 'evt-001',
        ];

        $signature = hash_hmac('sha256', json_encode($payload, JSON_THROW_ON_ERROR), config('services.pakasir.webhook_secret'));

        $response = $this->withHeaders([
            'X-Pakasir-Signature' => $signature,
            'Content-Type' => 'application/json',
        ])->postJson(route('webhooks.pakasir'), $payload);

        $response->assertOk();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    private function createPendingQrisOrder(): array
    {
        $order = Order::query()->create([
            'order_code' => 'ABJ-WEBHOOK-1',
            'access_token' => str_repeat('b', 64),
            'customer_name' => 'Webhook',
            'customer_phone' => '081233333333',
            'fulfillment_method' => 'pickup',
            'payment_method' => 'qris_pakasir',
            'payment_status' => 'pending',
            'status' => 'placed',
            'subtotal_amount' => 50000,
            'discount_amount' => 0,
            'delivery_fee_amount' => 0,
            'total_amount' => 50000,
            'placed_at' => now(),
        ]);

        $payment = $order->payments()->create([
            'payment_code' => 'PAY-WEBHOOK-1',
            'method' => 'qris_pakasir',
            'provider' => 'pakasir',
            'status' => 'pending',
            'amount' => 50000,
            'provider_reference' => 'PKS-WEBHOOK-1',
            'provider_invoice_id' => 'INV-WEBHOOK-1',
            'provider_qr_string' => 'stub',
            'expired_at' => now()->addMinutes(10),
        ]);

        return [$order, $payment];
    }
}
