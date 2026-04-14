<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_variants(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $category = Category::query()->create([
            'name' => 'Minyak',
            'slug' => 'minyak',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Minyak Goreng Premium',
            'slug' => '',
            'description' => 'Minyak goreng kemasan premium.',
            'sort_order' => 2,
            'is_active' => 1,
            'variants' => [
                [
                    'variant_label' => '1 Liter',
                    'sku' => 'MGP-1L',
                    'barcode' => '',
                    'price_amount' => 18000,
                    'compare_at_amount' => '',
                    'is_default' => 1,
                    'is_in_stock' => 1,
                    'is_active' => 1,
                    'sort_order' => 0,
                ],
                [
                    'variant_label' => '2 Liter',
                    'sku' => 'MGP-2L',
                    'barcode' => '',
                    'price_amount' => 35000,
                    'compare_at_amount' => 38000,
                    'is_default' => 0,
                    'is_in_stock' => 1,
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Minyak Goreng Premium',
            'slug' => 'minyak-goreng-premium',
            'category_id' => $category->id,
        ]);

        $this->assertDatabaseHas('product_variants', [
            'sku' => 'MGP-1L',
            'variant_label' => '1 Liter',
            'is_default' => 1,
            'is_in_stock' => 1,
        ]);

        $this->assertDatabaseHas('product_variants', [
            'sku' => 'MGP-2L',
            'price_amount' => 35000,
            'compare_at_amount' => 38000,
        ]);
    }
}
