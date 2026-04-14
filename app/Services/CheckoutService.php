<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutPricingService $pricingService,
        private readonly OrderCodeService $codeService,
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * @return array{order: Order, payment: Payment}
     */
    public function createGuestOrder(array $payload): array
    {
        $cartSummary = $this->cartService->summary();

        try {
            $pricing = $this->pricingService->fromCart($cartSummary);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages([
                'cart' => $exception->getMessage(),
            ]);
        }

        $result = DB::transaction(function () use ($payload, $pricing): array {
            $isDelivery = ($payload['fulfillment_method'] ?? 'pickup') === 'delivery';

            $order = Order::query()->create([
                'order_code' => $this->codeService->makeOrderCode(),
                'access_token' => $this->codeService->makeAccessToken(),
                'customer_name' => $payload['customer_name'],
                'customer_phone' => $payload['customer_phone'],
                'customer_note' => $payload['customer_note'] ?? null,
                'fulfillment_method' => $payload['fulfillment_method'] ?? 'pickup',
                // Delivery fields — auto-copy customer data, address from form
                'delivery_recipient_name' => $isDelivery ? ($payload['customer_name'] ?? null) : null,
                'delivery_phone' => $isDelivery ? ($payload['customer_phone'] ?? null) : null,
                'delivery_address' => $isDelivery ? ($payload['delivery_address'] ?? null) : null,
                'delivery_city' => null,
                'delivery_notes' => $isDelivery ? ($payload['delivery_notes'] ?? null) : null,
                'payment_method' => $payload['payment_method'],
                'payment_status' => $payload['payment_method'] === Order::PAYMENT_METHOD_QRIS
                    ? Order::PAYMENT_STATUS_PENDING
                    : Order::PAYMENT_STATUS_UNPAID,
                'status' => Order::STATUS_PLACED,
                'subtotal_amount' => $pricing['subtotal_amount'],
                'discount_amount' => $pricing['discount_amount'],
                'delivery_fee_amount' => $pricing['delivery_fee_amount'],
                'total_amount' => $pricing['total_amount'],
                'placed_at' => now(),
            ]);

            $order->items()->createMany(collect($pricing['items'])->map(fn ($item) => [
                'product_id' => $item['product_id'],
                'product_variant_id' => $item['variant_id'],
                'product_name_snapshot' => $item['product_name'],
                'variant_label_snapshot' => $item['variant_label'],
                'sku_snapshot' => $item['sku'] ?? null,
                'unit_price_amount' => $item['unit_price_amount'],
                'qty' => $item['qty'],
                'line_total_amount' => $item['line_total_amount'],
            ])->all());

            $payment = $payload['payment_method'] === Order::PAYMENT_METHOD_QRIS
                ? $this->paymentService->createQrisPayment($order)
                : $this->paymentService->createCashPayment($order);

            return [
                'order' => $order->fresh(['items', 'payments']),
                'payment' => $payment,
            ];
        });

        $this->cartService->clear();

        return $result;
    }
}
