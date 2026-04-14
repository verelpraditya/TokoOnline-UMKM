<?php

namespace Tests\Feature\Store;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_update_and_remove_cart_items_in_session(): void
    {
        $variant = $this->createVariant();

        $addResponse = $this->postJson(route('store.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $addResponse->assertOk();
        $addResponse->assertJsonPath('cart.item_count', 1);
        $this->assertEquals([strval($variant->id) => 1], session('guest_cart'));

        $updateResponse = $this->patchJson(route('store.cart.items.update', $variant), [
            'quantity' => 3,
        ]);

        $updateResponse->assertOk();
        $updateResponse->assertJsonPath('cart.item_count', 3);
        $updateResponse->assertJsonPath('cart.subtotal_amount', $variant->price_amount * 3);

        $removeResponse = $this->deleteJson(route('store.cart.items.destroy', $variant));

        $removeResponse->assertOk();
        $removeResponse->assertJsonPath('cart.item_count', 0);
        $this->assertEquals([], session('guest_cart', []));
    }

    public function test_unavailable_variant_cannot_be_added_to_cart(): void
    {
        $variant = $this->createVariant(isInStock: false);

        $response = $this->postJson(route('store.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Produk ini sedang tidak tersedia.');
    }

    private function createVariant(bool $isInStock = true): ProductVariant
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
            'slug' => 'minyak-goreng',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return ProductVariant::query()->create([
            'product_id' => $product->id,
            'variant_label' => '1 Liter',
            'sku' => 'MNYK-1L',
            'price_amount' => 18500,
            'is_default' => true,
            'is_in_stock' => $isInStock,
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }
}
