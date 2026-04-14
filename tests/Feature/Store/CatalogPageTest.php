<?php

namespace Tests\Feature\Store;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_page_displays_active_categories_and_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Beras',
            'slug' => 'beras',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Beras Ramos',
            'slug' => 'beras-ramos',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductVariant::query()->create([
            'product_id' => $product->id,
            'variant_label' => '5 Kg',
            'sku' => 'BRS-RAMOS-5',
            'price_amount' => 78000,
            'is_default' => true,
            'is_in_stock' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->get(route('store.home'));

        $response->assertOk();
        $response->assertSee('Beras');
        $response->assertSee('Beras Ramos');
        $response->assertSee('Rp78.000');
    }
}
