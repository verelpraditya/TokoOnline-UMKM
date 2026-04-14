<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Session\Store;

class CartService
{
    private const SESSION_KEY = 'guest_cart';

    public function __construct(private readonly Store $session)
    {
    }

    public function getCart(): array
    {
        return collect($this->session->get(self::SESSION_KEY, []))
            ->map(fn ($qty) => max(0, (int) $qty))
            ->filter(fn ($qty) => $qty > 0)
            ->all();
    }

    public function setQuantity(ProductVariant $variant, int $quantity): array
    {
        $cart = $this->getCart();

        if ($quantity <= 0) {
            unset($cart[$variant->id]);
        } else {
            $cart[$variant->id] = $quantity;
        }

        $this->session->put(self::SESSION_KEY, $cart);

        return $cart;
    }

    public function add(ProductVariant $variant, int $quantity = 1): array
    {
        $current = $this->quantityForVariant($variant->id);

        return $this->setQuantity($variant, $current + max(1, $quantity));
    }

    public function remove(ProductVariant $variant): array
    {
        return $this->setQuantity($variant, 0);
    }

    public function quantityForVariant(int $variantId): int
    {
        return (int) ($this->getCart()[$variantId] ?? 0);
    }

    public function quantityMap(): array
    {
        return $this->getCart();
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $cart = $this->getCart();

        if ($cart === []) {
            return [
                'items' => [],
                'item_count' => 0,
                'subtotal_amount' => 0,
                'quantity_map' => [],
            ];
        }

        $variants = ProductVariant::query()
            ->with('product')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $itemCount = 0;
        $subtotal = 0;
        $availableMap = [];

        foreach ($cart as $variantId => $qty) {
            $variant = $variants->get((int) $variantId);

            if (! $variant || ! $variant->product) {
                continue;
            }

            $product = $variant->product;
            $isAvailable = $this->isPurchasable($product, $variant);
            $lineTotal = $variant->price_amount * $qty;

            $items[] = [
                'variant_id' => $variant->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'variant_label' => $variant->variant_label,
                'sku' => $variant->sku,
                'unit_price_amount' => $variant->price_amount,
                'line_total_amount' => $lineTotal,
                'qty' => $qty,
                'image_url' => $product->image_path ? asset($product->image_path) : null,
                'is_available' => $isAvailable,
            ];

            $availableMap[$variant->id] = $qty;
            $itemCount += $qty;
            $subtotal += $lineTotal;
        }

        return [
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal_amount' => $subtotal,
            'quantity_map' => $availableMap,
        ];
    }

    public function productCardQuantity(Product $product): int
    {
        $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();

        if (! $defaultVariant) {
            return 0;
        }

        return $this->quantityForVariant($defaultVariant->id);
    }

    public function defaultVariantForProduct(Product $product): ?ProductVariant
    {
        return $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    }

    public function isPurchasable(Product $product, ProductVariant $variant): bool
    {
        return $product->is_active && $variant->is_active && $variant->is_in_stock;
    }
}
