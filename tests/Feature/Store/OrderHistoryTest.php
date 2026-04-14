<?php

namespace Tests\Feature\Store;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_open_order_history_page(): void
    {
        $response = $this->get(route('store.orders.history'));

        $response->assertOk();
        $response->assertSee('Riwayat Pesanan');
    }

    public function test_order_history_filters_by_phone(): void
    {
        Order::query()->create([
            'order_code' => 'ABJ-HISTORY-1',
            'access_token' => str_repeat('c', 64),
            'customer_name' => 'Rina',
            'customer_phone' => '081111111111',
            'fulfillment_method' => 'pickup',
            'payment_method' => 'cash_outlet',
            'payment_status' => 'unpaid',
            'status' => 'placed',
            'subtotal_amount' => 25000,
            'discount_amount' => 0,
            'delivery_fee_amount' => 0,
            'total_amount' => 25000,
            'placed_at' => now(),
        ]);

        Order::query()->create([
            'order_code' => 'ABJ-HISTORY-2',
            'access_token' => str_repeat('d', 64),
            'customer_name' => 'Sinta',
            'customer_phone' => '082222222222',
            'fulfillment_method' => 'pickup',
            'payment_method' => 'cash_outlet',
            'payment_status' => 'unpaid',
            'status' => 'placed',
            'subtotal_amount' => 32000,
            'discount_amount' => 0,
            'delivery_fee_amount' => 0,
            'total_amount' => 32000,
            'placed_at' => now(),
        ]);

        $response = $this->get(route('store.orders.history', ['phone' => '081111111111']));

        $response->assertOk();
        $response->assertSee('ABJ-HISTORY-1');
        $response->assertDontSee('ABJ-HISTORY-2');
    }
}
