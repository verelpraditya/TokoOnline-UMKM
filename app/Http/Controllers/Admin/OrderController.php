<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $fulfillment = $request->query('fulfillment');
        $search = $request->query('search');

        $orders = Order::with(['items', 'payments'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($fulfillment, fn ($q) => $q->where('fulfillment_method', $fulfillment))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('order_code', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhere('customer_phone', 'like', '%'.$search.'%');
                });
            })
            ->latest('placed_at')
            ->paginate(25)
            ->withQueryString();

        $statusCounts = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'statusCounts', 'status', 'fulfillment', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'payments.logs']);

        $nextStatuses = $this->nextAllowedStatuses($order);

        return view('admin.orders.show', compact('order', 'nextStatuses'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = $request->validated('status');
        $timestampField = $this->timestampField($newStatus);

        $order->status = $newStatus;

        if ($timestampField) {
            $order->$timestampField = now();
        }

        if ($newStatus === Order::STATUS_CANCELLED) {
            $order->cancel_reason = $request->validated('cancel_reason');
        }

        $order->save();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    public function markCashPaid(Order $order): RedirectResponse
    {
        if ($order->payment_method !== Order::PAYMENT_METHOD_CASH) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Hanya order cash yang bisa ditandai lunas manual.');
        }

        $payment = $order->payments()->where('method', Payment::METHOD_CASH)->latest('id')->first();

        if (! $payment) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Data payment tidak ditemukan.');
        }

        if ($payment->status === Payment::STATUS_PAID) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Payment sudah tercatat lunas sebelumnya.');
        }

        $payment->status = Payment::STATUS_PAID;
        $payment->paid_at = now();
        $payment->cash_received_by_user_id = auth()->id();
        $payment->save();

        $order->payment_status = Order::PAYMENT_STATUS_PAID;
        $order->paid_at = now();

        if ($order->status === Order::STATUS_PLACED) {
            $order->status = Order::STATUS_PROCESSING;
            $order->processing_at = now();
        }

        $order->save();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Payment cash berhasil ditandai lunas.');
    }

    private function nextAllowedStatuses(Order $order): array
    {
        return match ($order->status) {
            Order::STATUS_PLACED => [
                Order::STATUS_PROCESSING,
                Order::STATUS_CANCELLED,
            ],
            Order::STATUS_PROCESSING => $order->fulfillment_method === 'delivery'
                ? [Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_CANCELLED]
                : [Order::STATUS_READY_FOR_PICKUP, Order::STATUS_CANCELLED],
            Order::STATUS_READY_FOR_PICKUP => [
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ],
            Order::STATUS_OUT_FOR_DELIVERY => [
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ],
            default => [],
        };
    }

    private function timestampField(string $status): ?string
    {
        return match ($status) {
            Order::STATUS_PROCESSING => 'processing_at',
            Order::STATUS_READY_FOR_PICKUP => 'ready_at',
            Order::STATUS_OUT_FOR_DELIVERY => 'out_for_delivery_at',
            Order::STATUS_COMPLETED => 'completed_at',
            Order::STATUS_CANCELLED => 'cancelled_at',
            default => null,
        };
    }
}
