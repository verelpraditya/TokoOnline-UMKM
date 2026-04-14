<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutPricingService;
use App\Services\CheckoutService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutPricingService $pricingService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function show(): View|RedirectResponse
    {
        $cartSummary = $this->cartService->summary();

        try {
            $pricing = $this->pricingService->fromCart($cartSummary);
        } catch (DomainException $exception) {
            return redirect()->route('store.home')->with('status', $exception->getMessage());
        }

        return view('store.checkout.show', [
            'cartSummary' => $cartSummary,
            'pricing' => $pricing,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $result = $this->checkoutService->createGuestOrder($request->validated());

        /** @var Order $order */
        $order = $result['order'];
        $payment = $result['payment'];

        if ($order->payment_method === Order::PAYMENT_METHOD_QRIS && $payment !== null) {
            return redirect()->route('store.payments.qris.show', [
                'order' => $order->order_code,
                'token' => $order->access_token,
                'payment' => $payment->id,
            ]);
        }

        return redirect()->route('store.orders.success', [
            'order' => $order->order_code,
            'token' => $order->access_token,
        ]);
    }
}
