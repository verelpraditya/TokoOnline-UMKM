<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductImageService $imageService)
    {
    }

    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()
                ->with(['category', 'variants'])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product([
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'variantsPayload' => [[
                'id' => null,
                'variant_label' => null,
                'sku' => null,
                'barcode' => null,
                'price_amount' => null,
                'compare_at_amount' => null,
                'is_default' => true,
                'is_in_stock' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]],
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data): void {
            $product = Product::query()->create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->makeUniqueSlug($data['slug'] ?: $data['name']),
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? false,
                'sort_order' => $data['sort_order'] ?? 0,
                'image_path' => $request->hasFile('image') ? $this->imageService->store($request->file('image'), 'products') : null,
            ]);

            $product->variants()->createMany($this->buildVariantsPayload($data['variants']));
        });

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product): View
    {
        $product->load('variants');

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'variantsPayload' => $product->variants->map(fn ($variant) => [
                'id' => $variant->id,
                'variant_label' => $variant->variant_label,
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'price_amount' => $variant->price_amount,
                'compare_at_amount' => $variant->compare_at_amount,
                'is_default' => $variant->is_default,
                'is_in_stock' => $variant->is_in_stock,
                'is_active' => $variant->is_active,
                'sort_order' => $variant->sort_order,
            ])->values()->all(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data, $product): void {
            $attributes = [
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->makeUniqueSlug($data['slug'] ?: $data['name'], $product->id),
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? false,
                'sort_order' => $data['sort_order'] ?? 0,
            ];

            if ($request->boolean('remove_image')) {
                $this->imageService->delete($product->image_path);
                $attributes['image_path'] = null;
            }

            if ($request->hasFile('image')) {
                $this->imageService->delete($product->image_path);
                $attributes['image_path'] = $this->imageService->store($request->file('image'), 'products');
            }

            $product->update($attributes);

            $product->variants()->delete();
            $product->variants()->createMany($this->buildVariantsPayload($data['variants']));
        });

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    private function buildVariantsPayload(array $variants): array
    {
        $defaultIndex = collect($variants)->search(fn ($variant) => ! empty($variant['is_default']));

        return collect($variants)
            ->values()
            ->map(function (array $variant, int $index) use ($defaultIndex): array {
                return [
                    'variant_label' => $variant['variant_label'] ?: null,
                    'sku' => $variant['sku'],
                    'barcode' => $variant['barcode'] ?: null,
                    'price_amount' => (int) $variant['price_amount'],
                    'compare_at_amount' => $variant['compare_at_amount'] !== null && $variant['compare_at_amount'] !== '' ? (int) $variant['compare_at_amount'] : null,
                    'is_default' => $defaultIndex !== false ? $index === $defaultIndex : $index === 0,
                    'is_in_stock' => ! empty($variant['is_in_stock']),
                    'is_active' => ! empty($variant['is_active']),
                    'sort_order' => (int) ($variant['sort_order'] ?? $index),
                ];
            })
            ->all();
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'produk';
        $slug = $base;
        $suffix = 2;

        while (Product::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
