<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\auth\User;
use App\Models\Shirt;
use Illuminate\Support\Collection;

class AdminDashboardController extends Controller
{
    public function manageDashStats()
    {
        $manageDashStatsOrders = Order::query()->latest()->get();
        $manageDashStatsUsers = User::query()->latest()->get();
        $manageDashStatsProducts = Shirt::query()->latest()->get();

        $monthlyPerformance = collect(range(5, 0))
            ->map(function (int $monthsAgo) use ($manageDashStatsOrders) {
                $date = now()->subMonths($monthsAgo);
                $monthKey = $date->format('Y-m');
                $monthOrders = $manageDashStatsOrders->filter(
                    fn($order) => optional($order->created_at)->format('Y-m') === $monthKey
                );

                return [
                    'label' => $date->format('M'),
                    'orders' => $monthOrders->count(),
                    'revenue' => (float) $monthOrders->sum('total_amount'),
                ];
            })
            ->values();

        $statusBreakdown = collect(Order::ORDER_STATUSES)
            ->map(function (string $status) use ($manageDashStatsOrders) {
                return [
                    'status' => $status,
                    'label' => Order::statusLabel($status),
                    'count' => $manageDashStatsOrders->where('order_status', $status)->count(),
                ];
            })
            ->values();

        $paymentBreakdown = $manageDashStatsOrders
            ->groupBy(fn($order) => (string) ($order->payment_method ?? 'unknown'))
            ->map(fn(Collection $orders, string $paymentMethod) => [
                'method' => $paymentMethod,
                'label' => ucwords(str_replace('_', ' ', $paymentMethod)),
                'count' => $orders->count(),
            ])
            ->sortByDesc('count')
            ->values()
            ->take(5);

        $categoryBreakdown = $manageDashStatsProducts
            ->groupBy(fn($product) => (string) ($product->category ?? 'Uncategorized'))
            ->map(fn(Collection $products, string $category) => [
                'category' => $category,
                'count' => $products->count(),
            ])
            ->sortByDesc('count')
            ->values()
            ->take(5);

        $recentOrders = $manageDashStatsOrders->take(6);

        return view('admin.layout.pages.dashboard', compact(
            'manageDashStatsOrders',
            'manageDashStatsUsers',
            'manageDashStatsProducts',
            'monthlyPerformance',
            'statusBreakdown',
            'paymentBreakdown',
            'categoryBreakdown',
            'recentOrders'
        ));
    }
}
