<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddToCartRequest;
use App\Http\Requests\Store\UpdateCartItemRequest;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function summary(): JsonResponse
    {
        return response()->json([
            'message' => null,
            'cart' => $this->cartService->summary(),
        ]);
    }

    public function store(AddToCartRequest $request): JsonResponse
    {
        $variant = ProductVariant::query()->with('product')->findOrFail($request->integer('variant_id'));

        if (! $variant->product || ! $this->cartService->isPurchasable($variant->product, $variant)) {
            return response()->json([
                'message' => 'Produk ini sedang tidak tersedia.',
                'cart' => $this->cartService->summary(),
            ], 422);
        }

        $this->cartService->add($variant, $request->integer('quantity', 1));

        return response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'cart' => $this->cartService->summary(),
        ]);
    }

    public function update(UpdateCartItemRequest $request, ProductVariant $variant): JsonResponse
    {
        $variant->load('product');

        $quantity = $request->integer('quantity');

        if ($quantity > 0 && (! $variant->product || ! $this->cartService->isPurchasable($variant->product, $variant))) {
            return response()->json([
                'message' => 'Produk ini sedang tidak tersedia.',
                'cart' => $this->cartService->summary(),
            ], 422);
        }

        $this->cartService->setQuantity($variant, $quantity);

        return response()->json([
            'message' => $quantity > 0 ? 'Jumlah produk berhasil diperbarui.' : 'Produk dihapus dari keranjang.',
            'cart' => $this->cartService->summary(),
        ]);
    }

    public function destroy(ProductVariant $variant): JsonResponse
    {
        $this->cartService->remove($variant);

        return response()->json([
            'message' => 'Produk dihapus dari keranjang.',
            'cart' => $this->cartService->summary(),
        ]);
    }
}
