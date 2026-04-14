<?php

namespace App\Services;

use DomainException;

class CheckoutPricingService
{
    public function fromCart(array $cartSummary): array
    {
        if (($cartSummary['item_count'] ?? 0) <= 0 || empty($cartSummary['items'])) {
            throw new DomainException('Keranjang belanja masih kosong.');
        }

        $unavailable = collect($cartSummary['items'])->firstWhere('is_available', false);

        if ($unavailable) {
            throw new DomainException('Ada produk yang sudah tidak tersedia. Silakan perbarui keranjang Anda.');
        }

        $subtotal = (int) ($cartSummary['subtotal_amount'] ?? 0);
        $discount = 0;
        $deliveryFee = 0;

        return [
            'subtotal_amount' => $subtotal,
            'discount_amount' => $discount,
            'delivery_fee_amount' => $deliveryFee,
            'total_amount' => $subtotal - $discount + $deliveryFee,
            'items' => $cartSummary['items'],
            'item_count' => $cartSummary['item_count'],
        ];
    }
}
