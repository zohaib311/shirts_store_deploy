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

        $dailyPerformance = collect(range(13, 0))
            ->map(function (int $daysAgo) use ($manageDashStatsOrders) {
                $date      = now()->subDays($daysAgo);
                $dayKey    = $date->format('Y-m-d');
                $dayOrders = $manageDashStatsOrders->filter(
                    fn($order) => optional($order->created_at)->format('Y-m-d') === $dayKey
                );

                return [
                    'label'   => $date->format('j'),
                    'tooltip' => $date->format('D, M j'),
                    'orders'  => $dayOrders->count(),
                    'revenue' => (float) $dayOrders->sum('total_amount'),
                ];
            })
            ->values();

        $weeklyPerformance = collect(range(7, 0))
            ->map(function (int $weeksAgo) use ($manageDashStatsOrders) {
                $weekStart  = now()->subWeeks($weeksAgo)->startOfWeek();
                $weekEnd    = now()->subWeeks($weeksAgo)->endOfWeek();
                $weekOrders = $manageDashStatsOrders->filter(
                    fn($order) => optional($order->created_at)?->between($weekStart, $weekEnd)
                );

                return [
                    'label'   => 'W' . $weekStart->isoWeek(),
                    'tooltip' => $weekStart->format('M d'),
                    'orders'  => $weekOrders->count(),
                    'revenue' => (float) $weekOrders->sum('total_amount'),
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
            'dailyPerformance',
            'weeklyPerformance',
            'statusBreakdown',
            'paymentBreakdown',
            'categoryBreakdown',
            'recentOrders'
        ));
    }
}
