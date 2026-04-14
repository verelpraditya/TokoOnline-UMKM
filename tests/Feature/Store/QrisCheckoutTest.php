<?php

namespace Tests\Feature\Store;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrisCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_checkout_with_qris_and_see_qris_page(): void
    {
        $variant = $this->createVariant();

        $response = $this
            ->withSession(['guest_cart' => [$variant->id => 1]])
            ->post(route('store.checkout.store'), [
                'customer_name' => 'Sari',
                'customer_phone' => '081111111111',
                'payment_method' => 'qris_pakasir',
                'fulfillment_method' => 'pickup',
            ]);

        $order = Order::query()->first();
        $payment = Payment::query()->first();

        $response->assertRedirect(route('store.payments.qris.show', [
            'order' => $order->order_code,
            'token' => $order->access_token,
            'payment' => $payment->id,
        ]));

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'method' => 'qris_pakasir',
            'provider' => 'pakasir',
            'status' => 'pending',
        ]);

        $this->assertNotNull($payment->provider_qr_string);

        $page = $this->get(route('store.payments.qris.show', [
            'order' => $order->order_code,
            'token' => $order->access_token,
            'payment' => $payment->id,
        ]));

        $page->assertOk();
        $page->assertSee('Pembayaran QRIS');
        $page->assertSee($payment->provider_reference);
    }

    public function test_polling_endpoint_marks_expired_qris_payment(): void
    {
        [$order, $payment] = $this->createPendingQrisOrder(expired: true);

        $response = $this->getJson(route('store.payments.status', [
            'order' => $order->order_code,
            'token' => $order->access_token,
            'payment' => $payment->id,
        ]));

        $response->assertOk();
        $response->assertJsonPath('payment.status', 'expired');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'expired',
        ]);
    }

    public function test_retry_creates_new_qris_payment_attempt(): void
    {
        [$order, $payment] = $this->createPendingQrisOrder(expired: false);

        $payment->update([
            'status' => 'expired',
            'expired_at' => now()->subMinute(),
        ]);
        $order->update(['payment_status' => 'expired']);

        $response = $this->post(route('store.payments.retry', [
            'order' => $order->order_code,
            'token' => $order->access_token,
        ]));

        $response->assertRedirect();
        $this->assertDatabaseCount('payments', 2);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => 'pending',
            'method' => 'qris_pakasir',
        ]);
    }

    private function createPendingQrisOrder(bool $expired): array
    {
        $category = Category::query()->create([
            'name' => 'Minyak',
            'slug' => 'minyak',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Minyak Goreng',
            'slug' => 'minyak-goreng-1',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'product_id' => $product->id,
            'variant_label' => '2 Liter',
            'sku' => 'MNYK-2L',
            'price_amount' => 36000,
            'is_default' => true,
            'is_in_stock' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $order = Order::query()->create([
            'order_code' => 'ABJ-TEST-QR1',
            'access_token' => str_repeat('a', 64),
            'customer_name' => 'Test',
            'customer_phone' => '081200000000',
            'fulfillment_method' => 'pickup',
            'payment_method' => 'qris_pakasir',
            'payment_status' => 'pending',
            'status' => 'placed',
            'subtotal_amount' => 36000,
            'discount_amount' => 0,
            'delivery_fee_amount' => 0,
            'total_amount' => 36000,
            'placed_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name_snapshot' => $product->name,
            'variant_label_snapshot' => $variant->variant_label,
            'sku_snapshot' => $variant->sku,
            'unit_price_amount' => 36000,
            'qty' => 1,
            'line_total_amount' => 36000,
        ]);

        $payment = $order->payments()->create([
            'payment_code' => 'PAY-TEST-QR1',
            'method' => 'qris_pakasir',
            'provider' => 'pakasir',
            'status' => 'pending',
            'amount' => 36000,
            'provider_reference' => 'PKS-TEST-QR1',
            'provider_invoice_id' => 'INV-PAY-TEST-QR1',
            'provider_qr_string' => 'data:image/svg+xml;base64,PHN2Zy8+',
            'expired_at' => $expired ? now()->subMinute() : now()->addMinutes(10),
        ]);

        return [$order, $payment];
    }

    private function createVariant(): ProductVariant
    {
        $category = Category::query()->create([
            'name' => 'Bumbu',
            'slug' => 'bumbu',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Kecap Manis',
            'slug' => 'kecap-manis',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return ProductVariant::query()->create([
            'product_id' => $product->id,
            'variant_label' => '600 ml',
            'sku' => 'KCP-600',
            'price_amount' => 22000,
            'is_default' => true,
            'is_in_stock' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }
}
