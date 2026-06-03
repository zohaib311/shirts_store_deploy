@extends('admin.layout.adminLayout')

@section('title')
    <title>Dashboard - Admin Panel</title>
@endsection

@section('content')
    @php
        $totalOrdersCollection = $manageDashStatsOrders ?: collect($manageDashStatsOrders);
        $totalUsersCollection = $manageDashStatsUsers ?: collect($manageDashStatsUsers);
        $totalProductsCollection = $manageDashStatsProducts ?: collect($manageDashStatsProducts);

        $stats = [
            'orders' => $totalOrdersCollection->count(),
            'revenue' => $totalOrdersCollection->sum(fn($row) => (float) ($row->total_amount ?? 0)),
            'users' => $totalUsersCollection->count(),
            'products' => $totalProductsCollection->count(),
            'processing' => $totalOrdersCollection
                ->where('order_status', \App\Models\Order::STATUS_PROCESSING)
                ->count(),
            'delivered' => $totalOrdersCollection->where('order_status', \App\Models\Order::STATUS_DELIVERED)->count(),
        ];

        $maxOrders = max(collect($monthlyPerformance)->max('orders') ?? 0, 1);
        $maxRevenue = max(collect($monthlyPerformance)->max('revenue') ?? 0, 1);
        $chartHeight = 220;
        $chartWidth = 560;
        $pointGap = count($monthlyPerformance) > 1 ? $chartWidth / (count($monthlyPerformance) - 1) : $chartWidth;

        $orderLinePoints = collect($monthlyPerformance)
            ->values()
            ->map(function ($item, $index) use ($chartHeight, $pointGap, $maxOrders) {
                $x = $index * $pointGap;
                $y = $chartHeight - ($item['orders'] / $maxOrders) * ($chartHeight - 24) - 12;
                return round($x, 2) . ',' . round($y, 2);
            })
            ->implode(' ');

        $revenueBars = collect($monthlyPerformance)->values();
        $statusTotal = max(collect($statusBreakdown)->sum('count'), 1);
        $statusColors = [
            'pending' => '#f59e0b',
            'processing' => '#06b6d4',
            'shipped' => '#3b82f6',
            'delivered' => '#10b981',
            'canceled' => '#ef4444',
        ];

        $gradientStops = [];
        $offset = 0;
        foreach ($statusBreakdown as $slice) {
            $percentage = ($slice['count'] / $statusTotal) * 100;
            $color = $statusColors[$slice['status']] ?? '#94a3b8';
            $gradientStops[] = $color . ' ' . round($offset, 2) . '% ' . round($offset + $percentage, 2) . '%';
            $offset += $percentage;
        }
        $donutGradient = count($gradientStops) > 0 ? implode(', ', $gradientStops) : '#cbd5e1 0% 100%';
    @endphp

    <div class="space-y-6">
        <section
            class="relative overflow-hidden rounded-[28px] bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.35),_transparent_30%),linear-gradient(135deg,_#0f172a,_#1e293b_45%,_#312e81)] p-6 text-white shadow-xl">
            <div
                class="absolute inset-0 bg-[linear-gradient(120deg,transparent_0%,rgba(255,255,255,0.06)_35%,transparent_70%)]">
            </div>
            <div class="relative grid gap-6 lg:grid-cols-[1.4fr_0.9fr] lg:items-end">
                <div>
                    <p
                        class="inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-sky-100">
                        Admin Intelligence
                    </p>
                    <h2 class="mt-4 max-w-2xl text-2xl font-bold leading-tight sm:text-3xl">
                        Store performance at a glance, with order momentum and revenue signals in one place.
                    </h2>
                    <p class="mt-4 max-w-2xl text-sm text-slate-200 sm:text-base">
                        Watch delivery flow, customer growth, and product activity without bouncing between screens.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Orders</p>
                            <p class="mt-2 text-3xl font-bold">{{ number_format((int) $stats['orders']) }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Revenue</p>
                            <p class="mt-2 text-3xl font-bold">${{ number_format((float) $stats['revenue'], 2) }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Delivered</p>
                            <p class="mt-2 text-3xl font-bold">{{ number_format((int) $stats['delivered']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                        <p class="text-sm text-slate-300">Active Fulfillment</p>
                        <p class="mt-2 text-4xl font-bold text-cyan-200">{{ number_format((int) $stats['processing']) }}</p>
                        <p class="mt-3 text-sm text-slate-200">Orders currently moving through the pipeline.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                        <p class="text-sm text-slate-300">Catalog Depth</p>
                        <p class="mt-2 text-4xl font-bold text-amber-200">{{ number_format((int) $stats['products']) }}</p>
                        <p class="mt-3 text-sm text-slate-200">Products available for conversion and growth.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Products</p>
                <h3 class="mt-3 text-3xl font-bold text-slate-900">{{ number_format((int) $stats['products']) }}</h3>
                <p class="mt-3 text-sm text-slate-500">Current catalog footprint across all categories.</p>
            </article>

            <article class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <p class="text-sm text-amber-700">Total Orders</p>
                <h3 class="mt-3 text-3xl font-bold text-amber-900">{{ number_format((int) $stats['orders']) }}</h3>
                <p class="mt-3 text-sm text-amber-700">All customer orders recorded in the system.</p>
            </article>

            <article class="rounded-3xl border border-cyan-200 bg-cyan-50 p-5 shadow-sm">
                <p class="text-sm text-cyan-700">Registered Users</p>
                <h3 class="mt-3 text-3xl font-bold text-cyan-900">{{ number_format((int) $stats['users']) }}</h3>
                <p class="mt-3 text-sm text-cyan-700">Customers available for retention and repeat buying.</p>
            </article>

            <article class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <p class="text-sm text-emerald-700">Total Revenue</p>
                <h3 class="mt-3 text-3xl font-bold text-emerald-900">${{ number_format((float) $stats['revenue'], 2) }}</h3>
                <p class="mt-3 text-sm text-emerald-700">Gross revenue captured from all recorded orders.</p>
            </article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.45fr_0.95fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Monthly Orders Trend</h3>
                        <p class="text-sm text-slate-500">Six-month order velocity across the store.</p>
                    </div>
                    <div
                        class="rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">
                        Last 6 Months
                    </div>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight + 36 }}" class="h-72 min-w-[560px] w-full">
                        @for ($row = 0; $row <= 4; $row++)
                            @php
                                $y = 12 + $row * (($chartHeight - 24) / 4);
                            @endphp
                            <line x1="0" y1="{{ $y }}" x2="{{ $chartWidth }}"
                                y2="{{ $y }}" stroke="#e2e8f0" stroke-dasharray="6 6" />
                        @endfor

                        <polyline fill="none" stroke="#0f172a" stroke-width="4" stroke-linecap="round"
                            stroke-linejoin="round" points="{{ $orderLinePoints }}" />

                        @foreach ($monthlyPerformance as $index => $item)
                            @php
                                $x = $index * $pointGap;
                                $y = $chartHeight - ($item['orders'] / $maxOrders) * ($chartHeight - 24) - 12;
                            @endphp
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="6" fill="#ffffff"
                                stroke="#0f172a" stroke-width="4" />
                            <text x="{{ $x }}" y="{{ $chartHeight + 24 }}" text-anchor="middle" fill="#64748b"
                                font-size="12" font-weight="600">
                                {{ $item['label'] }}
                            </text>
                            <text x="{{ $x }}" y="{{ max($y - 14, 12) }}" text-anchor="middle" fill="#0f172a"
                                font-size="12" font-weight="700">
                                {{ $item['orders'] }}
                            </text>
                        @endforeach
                    </svg>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Order Status Mix</h3>
                    <p class="text-sm text-slate-500">Distribution of the current order pipeline.</p>
                </div>

                <div class="mt-8 flex flex-col items-center gap-8">
                    <div class="relative h-52 w-52 rounded-full" style="background:conic-gradient({{ $donutGradient }});">
                        <div class="absolute inset-7 rounded-full bg-white shadow-inner"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center">
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Orders</p>
                                <p class="mt-2 text-4xl font-bold text-slate-900">{{ $stats['orders'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full space-y-3">
                        @foreach ($statusBreakdown as $item)
                            @php
                                $barWidth = $statusTotal > 0 ? max(($item['count'] / $statusTotal) * 100, 6) : 0;
                                $barColor = $statusColors[$item['status']] ?? '#94a3b8';
                            @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-700">{{ $item['label'] }}</span>
                                    <span class="text-slate-500">{{ $item['count'] }}</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-slate-100">
                                    <div class="h-2.5 rounded-full"
                                        style="width: {{ $barWidth }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Revenue Snapshot</h3>
                        <p class="text-sm text-slate-500">Month-by-month revenue comparison.</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Gross</p>
                        <p class="text-lg font-bold text-emerald-700">${{ number_format((float) $stats['revenue'], 2) }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
                    @foreach ($revenueBars as $item)
                        @php
                            $height = max(($item['revenue'] / $maxRevenue) * 140, 12);
                        @endphp
                        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex h-36 items-end">
                                <div class="w-full rounded-t-2xl bg-gradient-to-t from-emerald-500 via-cyan-400 to-sky-300"
                                    style="height: {{ $height }}px;"></div>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-slate-700">{{ $item['label'] }}</span>
                                <span
                                    class="text-xs text-slate-500">${{ number_format((float) $item['revenue'], 0) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900">Payment Methods</h3>
                    <p class="mt-1 text-sm text-slate-500">How customers are choosing to pay.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($paymentBreakdown as $item)
                            @php
                                $maxPaymentCount = max(collect($paymentBreakdown)->max('count') ?? 0, 1);
                                $width = ($item['count'] / $maxPaymentCount) * 100;
                            @endphp
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-700">{{ $item['label'] }}</span>
                                    <span class="text-slate-500">{{ $item['count'] }}</span>
                                </div>
                                <div class="h-3 rounded-full bg-slate-100">
                                    <div class="h-3 rounded-full bg-gradient-to-r from-indigo-500 to-cyan-400"
                                        style="width: {{ $width }}%;"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No payment activity available yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900">Top Product Categories</h3>
                    <p class="mt-1 text-sm text-slate-500">Largest product clusters in the catalog.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($categoryBreakdown as $item)
                            @php
                                $maxCategoryCount = max(collect($categoryBreakdown)->max('count') ?? 0, 1);
                                $width = ($item['count'] / $maxCategoryCount) * 100;
                            @endphp
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-700">{{ $item['category'] }}</span>
                                    <span class="text-slate-500">{{ $item['count'] }}</span>
                                </div>
                                <div class="h-3 rounded-full bg-slate-100">
                                    <div class="h-3 rounded-full bg-gradient-to-r from-amber-400 to-orange-500"
                                        style="width: {{ $width }}%;"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No category data available yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Recent Orders</h3>
                    <p class="text-sm text-slate-500">Latest customer activity coming into the store.</p>
                </div>
                <a href="{{ route('product.manageOrders') }}" wire:navigate
                    class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Manage Orders
                </a>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="border-b border-slate-100 text-xs uppercase tracking-[0.25em] text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Items</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Placed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentOrders as $order)
                            @php
                                $status = strtolower((string) ($order->order_status ?? 'pending'));
                                $statusClass = match ($status) {
                                    'delivered' => 'bg-emerald-100 text-emerald-700',
                                    'shipped' => 'bg-blue-100 text-blue-700',
                                    'processing' => 'bg-cyan-100 text-cyan-700',
                                    'canceled' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-4 font-semibold text-slate-900">{{ $order->order_number }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $order->full_name }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $order->items_count }}</td>
                                <td class="px-4 py-4 font-semibold text-slate-800">
                                    ${{ number_format((float) $order->total_amount, 2) }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-slate-500">{{ $order->created_at?->diffForHumans() ?? '--' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                    No recent orders available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
