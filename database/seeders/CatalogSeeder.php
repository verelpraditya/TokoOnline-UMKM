<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\PromoBanner;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = User::query()
            ->where('phone', '081234567890')
            ->value('id');

        $catalog = [
            [
                'category' => [
                    'name' => 'Beras',
                    'slug' => 'beras',
                    'description' => 'Pilihan beras harian untuk kebutuhan rumah tangga.',
                    'sort_order' => 1,
                ],
                'products' => [
                    [
                        'name' => 'Beras Ramos Premium',
                        'slug' => 'beras-ramos-premium',
                        'description' => 'Beras pulen untuk makan harian keluarga.',
                        'sort_order' => 1,
                        'variants' => [
                            ['label' => '2.5 Kg', 'sku' => 'BRS-RMS-25', 'price' => 39500, 'default' => true],
                            ['label' => '5 Kg', 'sku' => 'BRS-RMS-50', 'price' => 77500],
                            ['label' => '10 Kg', 'sku' => 'BRS-RMS-100', 'price' => 151000],
                        ],
                    ],
                    [
                        'name' => 'Beras Pandan Wangi',
                        'slug' => 'beras-pandan-wangi',
                        'description' => 'Aroma wangi dan tekstur lembut.',
                        'sort_order' => 2,
                        'variants' => [
                            ['label' => '5 Kg', 'sku' => 'BRS-PDW-50', 'price' => 89500, 'default' => true],
                            ['label' => '10 Kg', 'sku' => 'BRS-PDW-100', 'price' => 175000],
                        ],
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Minyak',
                    'slug' => 'minyak',
                    'description' => 'Minyak goreng kemasan praktis untuk kebutuhan dapur.',
                    'sort_order' => 2,
                ],
                'products' => [
                    [
                        'name' => 'Minyak Goreng Premium',
                        'slug' => 'minyak-goreng-premium',
                        'description' => 'Minyak goreng jernih dan praktis untuk stok rumah.',
                        'sort_order' => 1,
                        'variants' => [
                            ['label' => '1 Liter', 'sku' => 'MNY-PRM-1L', 'price' => 19800, 'default' => true],
                            ['label' => '2 Liter', 'sku' => 'MNY-PRM-2L', 'price' => 38800],
                        ],
                    ],
                    [
                        'name' => 'Minyak Goreng Ekonomis',
                        'slug' => 'minyak-goreng-ekonomis',
                        'description' => 'Pilihan hemat untuk masak sehari-hari.',
                        'sort_order' => 2,
                        'variants' => [
                            ['label' => '900 ml', 'sku' => 'MNY-EKO-900', 'price' => 16500, 'default' => true],
                            ['label' => '2 Liter', 'sku' => 'MNY-EKO-2L', 'price' => 35900],
                        ],
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Gula & Tepung',
                    'slug' => 'gula-tepung',
                    'description' => 'Bahan pokok dapur untuk stok rumah dan usaha kecil.',
                    'sort_order' => 3,
                ],
                'products' => [
                    [
                        'name' => 'Gula Pasir Putih',
                        'slug' => 'gula-pasir-putih',
                        'description' => 'Gula pasir putih untuk minuman dan masakan.',
                        'sort_order' => 1,
                        'variants' => [
                            ['label' => '1 Kg', 'sku' => 'GLA-PSR-1K', 'price' => 18200, 'default' => true],
                        ],
                    ],
                    [
                        'name' => 'Tepung Terigu Serbaguna',
                        'slug' => 'tepung-terigu-serbaguna',
                        'description' => 'Tepung terigu untuk gorengan, kue, dan masakan rumahan.',
                        'sort_order' => 2,
                        'variants' => [
                            ['label' => '1 Kg', 'sku' => 'TPG-SBG-1K', 'price' => 14800, 'default' => true],
                            ['label' => '500 gr', 'sku' => 'TPG-SBG-500', 'price' => 8200],
                        ],
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Mie & Instan',
                    'slug' => 'mie-instan',
                    'description' => 'Produk cepat saji untuk stok darurat dan kebutuhan harian.',
                    'sort_order' => 4,
                ],
                'products' => [
                    [
                        'name' => 'Mie Instan Goreng',
                        'slug' => 'mie-instan-goreng',
                        'description' => 'Mie instan favorit keluarga, praktis dan ekonomis.',
                        'sort_order' => 1,
                        'variants' => [
                            ['label' => '1 pcs', 'sku' => 'MIG-PCS', 'price' => 3500, 'default' => true],
                            ['label' => '1 dus', 'sku' => 'MIG-DUS', 'price' => 124000],
                        ],
                    ],
                    [
                        'name' => 'Mie Instan Kuah Ayam Bawang',
                        'slug' => 'mie-instan-kuah-ayam-bawang',
                        'description' => 'Mie kuah hangat untuk stok rumah.',
                        'sort_order' => 2,
                        'variants' => [
                            ['label' => '1 pcs', 'sku' => 'MIK-PCS', 'price' => 3400, 'default' => true],
                            ['label' => '1 dus', 'sku' => 'MIK-DUS', 'price' => 119000, 'is_in_stock' => false],
                        ],
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Minuman',
                    'slug' => 'minuman',
                    'description' => 'Kopi, teh, dan minuman sachet untuk stok harian.',
                    'sort_order' => 5,
                ],
                'products' => [
                    [
                        'name' => 'Teh Celup',
                        'slug' => 'teh-celup',
                        'description' => 'Teh celup praktis untuk pagi dan sore hari.',
                        'sort_order' => 1,
                        'variants' => [
                            ['label' => 'Isi 25', 'sku' => 'TEH-25', 'price' => 11200, 'default' => true],
                        ],
                    ],
                    [
                        'name' => 'Kopi Sachet Mix',
                        'slug' => 'kopi-sachet-mix',
                        'description' => 'Kopi sachet praktis untuk warung dan rumah.',
                        'sort_order' => 2,
                        'variants' => [
                            ['label' => '10 sachet', 'sku' => 'KOP-MIX-10', 'price' => 13800, 'default' => true],
                            ['label' => '20 sachet', 'sku' => 'KOP-MIX-20', 'price' => 26800],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($catalog as $categoryPayload) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $categoryPayload['category']['slug']],
                [
                    'name' => $categoryPayload['category']['name'],
                    'description' => $categoryPayload['category']['description'],
                    'sort_order' => $categoryPayload['category']['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($categoryPayload['products'] as $productIndex => $productPayload) {
                $product = Product::query()->updateOrCreate(
                    ['slug' => $productPayload['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $productPayload['name'],
                        'description' => $productPayload['description'],
                        'image_path' => null,
                        'is_active' => true,
                        'sort_order' => $productPayload['sort_order'] ?? ($productIndex + 1),
                    ],
                );

                foreach ($productPayload['variants'] as $variantIndex => $variantPayload) {
                    $product->variants()->updateOrCreate(
                        ['sku' => $variantPayload['sku']],
                        [
                            'variant_label' => $variantPayload['label'] ?? null,
                            'barcode' => null,
                            'price_amount' => $variantPayload['price'],
                            'compare_at_amount' => $variantPayload['compare_at_amount'] ?? null,
                            'is_default' => $variantPayload['default'] ?? false,
                            'is_in_stock' => $variantPayload['is_in_stock'] ?? true,
                            'is_active' => $variantPayload['is_active'] ?? true,
                            'sort_order' => $variantPayload['sort_order'] ?? $variantIndex,
                        ],
                    );
                }
            }
        }

        $banners = [
            [
                'title' => 'Belanja harian makin cepat',
                'subtitle' => 'Tambahkan produk favorit langsung dari HP Anda.',
                'link_type' => 'category',
                'link_target' => 'beras',
                'sort_order' => 1,
            ],
            [
                'title' => 'QRIS siap dipakai',
                'subtitle' => 'Checkout guest cepat dengan cash atau QRIS.',
                'link_type' => 'none',
                'link_target' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            PromoBanner::query()->updateOrCreate(
                ['title' => $banner['title']],
                [
                    'subtitle' => $banner['subtitle'],
                    'image_path' => null,
                    'link_type' => $banner['link_type'],
                    'link_target' => $banner['link_target'],
                    'sort_order' => $banner['sort_order'],
                    'is_active' => true,
                    'starts_at' => now()->subDay(),
                    'ends_at' => now()->addMonths(6),
                    'created_by_user_id' => $ownerId,
                ],
            );
        }
    }
}
