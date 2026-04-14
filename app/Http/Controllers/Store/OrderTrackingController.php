<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function show(Order $order, string $token): View
    {
        abort_unless(hash_equals($order->access_token, $token), 404);

        $order->load(['items', 'payments']);

        if ($latestPayment = $order->payments->first()) {
            $this->paymentService->refreshPayment($latestPayment);
        }

        $order->refresh()->load(['items', 'payments']);

        return view('store.orders.show', [
            'order' => $order,
            'payment' => $order->payments->first(),
        ]);
    }

    public function success(Order $order, string $token): View|RedirectResponse
    {
        abort_unless(hash_equals($order->access_token, $token), 404);

        $order->load(['items', 'payments']);

        /** @var Payment|null $payment */
        $payment = $order->payments->first();

        if ($payment !== null) {
            $payment = $this->paymentService->refreshPayment($payment);
            $order->refresh()->load(['items', 'payments']);
            $payment = $order->payments->first();
        }

        if ($order->payment_method === Order::PAYMENT_METHOD_QRIS && $order->payment_status !== Order::PAYMENT_STATUS_PAID) {
            if ($payment !== null) {
                return redirect()->route('store.payments.qris.show', [
                    'order' => $order->order_code,
                    'token' => $order->access_token,
                    'payment' => $payment->id,
                ]);
            }

            return redirect()->route('store.orders.show', [
                'order' => $order->order_code,
                'token' => $order->access_token,
            ]);
        }

        return view('store.orders.success', [
            'order' => $order,
            'payment' => $payment,
        ]);
    }

    public function history(Request $request): View
    {
        $phone = preg_replace('/[^0-9+]/', '', (string) $request->query('phone', ''));
        $orderCode = trim((string) $request->query('order_code', ''));

        $orders = collect();

        if ($phone !== '') {
            $orders = Order::query()
                ->with(['items', 'payments'])
                ->where('customer_phone', $phone)
                ->when($orderCode !== '', fn ($query) => $query->where('order_code', $orderCode))
                ->latest('id')
                ->limit(10)
                ->get();
        }

        return view('store.orders.history', [
            'phone' => $phone,
            'orderCode' => $orderCode,
            'orders' => $orders,
            'hasSearched' => $request->has('phone') || $request->has('order_code'),
        ]);
    }
}
