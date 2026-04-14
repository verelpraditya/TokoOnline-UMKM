<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function showQris(Order $order, string $token, Payment $payment): View
    {
        $this->ensureOrderAccess($order, $token, $payment);

        $payment = $this->paymentService->refreshPayment($payment);
        $order->refresh()->load('items');

        return view('store.payments.qris', [
            'order' => $order,
            'payment' => $payment,
        ]);
    }

    public function pollStatus(Order $order, string $token, Payment $payment): JsonResponse
    {
        $this->ensureOrderAccess($order, $token, $payment);

        $payment = $this->paymentService->refreshPayment($payment);
        $order->refresh();

        return response()->json([
            'payment' => [
                'id' => $payment->id,
                'status' => $payment->status,
                'amount' => $payment->amount,
                'expired_at' => optional($payment->expired_at)->toIso8601String(),
                'reference' => $payment->provider_reference,
            ],
            'order' => [
                'code' => $order->order_code,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
            ],
            'redirect_url' => route('store.orders.success', [
                'order' => $order->order_code,
                'token' => $order->access_token,
            ]),
        ]);
    }

    public function retry(Request $request, Order $order, string $token): RedirectResponse
    {
        abort_unless(hash_equals($order->access_token, $token), 404);
        abort_unless($order->payment_method === Order::PAYMENT_METHOD_QRIS, 404);
        abort_if($order->payment_status === Order::PAYMENT_STATUS_PAID, 422);

        $payment = $this->paymentService->retryQrisPayment($order);

        return redirect()->route('store.payments.qris.show', [
            'order' => $order->order_code,
            'token' => $order->access_token,
            'payment' => $payment->id,
        ])->with('status', 'Pembayaran QRIS berhasil dibuat ulang.');
    }

    private function ensureOrderAccess(Order $order, string $token, Payment $payment): void
    {
        abort_unless(hash_equals($order->access_token, $token), 404);
        abort_unless($payment->order_id === $order->id, 404);
    }
}
