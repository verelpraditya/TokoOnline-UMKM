<?php

namespace Tests\Feature\Store;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_checkout_with_cash(): void
    {
        $variant = $this->createVariant();

        $response = $this
            ->withSession(['guest_cart' => [$variant->id => 2]])
            ->post(route('store.checkout.store'), [
                'customer_name' => 'Budi',
                'customer_phone' => '081234567890',
                'customer_note' => 'Tolong siapkan cepat.',
                'payment_method' => 'cash_outlet',
                'fulfillment_method' => 'pickup',
            ]);

        $order = Order::query()->first();
        $payment = Payment::query()->first();

        $response->assertRedirect(route('store.orders.show', [
            'order' => $order->order_code,
            'token' => $order->access_token,
        ]));

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'payment_method' => 'cash_outlet',
            'payment_status' => 'unpaid',
            'total_amount' => $variant->price_amount * 2,
        ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'method' => 'cash_outlet',
            'provider' => 'manual',
            'status' => 'unpaid',
        ]);

        $this->assertDatabaseCount('order_items', 1);
        $this->assertSame([], session('guest_cart', []));
    }

    private function createVariant(): ProductVariant
    {
        $category = Category::query()->create([
            'name' => 'Gula',
            'slug' => 'gula',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Gula Pasir',
            'slug' => 'gula-pasir',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return ProductVariant::query()->create([
            'product_id' => $product->id,
            'variant_label' => '1 Kg',
            'sku' => 'GLA-1KG',
            'price_amount' => 17500,
            'is_default' => true,
            'is_in_stock' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }
}
