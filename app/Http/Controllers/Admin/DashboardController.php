<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'placed' => Order::where('status', Order::STATUS_PLACED)->count(),
            'processing' => Order::where('status', Order::STATUS_PROCESSING)->count(),
            'ready_or_delivery' => Order::whereIn('status', [
                Order::STATUS_READY_FOR_PICKUP,
                Order::STATUS_OUT_FOR_DELIVERY,
            ])->count(),
            'today_completed' => Order::where('status', Order::STATUS_COMPLETED)
                ->whereDate('completed_at', today())
                ->count(),
            'today_revenue' => Order::where('status', Order::STATUS_COMPLETED)
                ->where('payment_status', Order::PAYMENT_STATUS_PAID)
                ->whereDate('completed_at', today())
                ->sum('total_amount'),
            'unpaid_cash' => Order::where('payment_method', Order::PAYMENT_METHOD_CASH)
                ->where('payment_status', Order::PAYMENT_STATUS_UNPAID)
                ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_EXPIRED])
                ->count(),
        ];

        $recentOrders = Order::with('payments')
            ->latest('placed_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
