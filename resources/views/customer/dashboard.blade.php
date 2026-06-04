@extends('customer.layout.customerLayout')

@section('title')
    <title>My Dashboard</title>
@endsection

@section('customerContent')
    <div class="space-y-6">

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-start gap-4">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Orders</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900">{{ $stats['total_orders'] }}</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-start gap-4">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-violet-50">
                    <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Items</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900">{{ $stats['total_items'] }}</p>
                </div>
            </article>

            <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm flex items-start gap-4">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-emerald-700">Delivered</p>
                    <p class="mt-1 text-3xl font-bold text-emerald-900">{{ $stats['delivered_orders'] }}</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-start gap-4">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-amber-50">
                    <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Spent</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">${{ number_format($stats['total_spent'], 2) }}</p>
                </div>
            </article>
        </div>

        {{-- Status breakdown --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-medium text-amber-700">Pending</span>
                <span class="text-2xl font-bold text-amber-900">{{ $stats['pending_orders'] }}</span>
            </div>
            <div class="rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-medium text-cyan-700">Processing</span>
                <span class="text-2xl font-bold text-cyan-900">{{ $stats['processing_orders'] }}</span>
            </div>
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-medium text-blue-700">Shipped</span>
                <span class="text-2xl font-bold text-blue-900">{{ $stats['shipped_orders'] }}</span>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-medium text-rose-700">Canceled</span>
                <span class="text-2xl font-bold text-rose-900">{{ $stats['canceled_orders'] }}</span>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Recent Orders</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Your 5 most recent purchases.</p>
                </div>
                <a href="{{ route('customer.orders') }}" wire:navigate
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    View All
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="flex flex-col items-center gap-3 py-16 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                        <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-slate-700">No orders yet</p>
                    <p class="text-sm text-slate-500">Start shopping to see your orders here.</p>
                    <a href="{{ route('shopPage') }}" wire:navigate
                        class="mt-1 rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                        Shop Now
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead class="border-b border-slate-100 bg-slate-50">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Order #</th>
                                <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Items</th>
                                <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Total</th>
                                <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentOrders as $order)
                                @php
                                    $statusClass = match ($order->order_status) {
                                        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'shipped'   => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'processing'=> 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                        'canceled'  => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default     => 'bg-amber-50 text-amber-700 border-amber-200',
                                    };
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50/60">
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $order->order_number }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $order->items_count }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $order->total_amount, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('customer.orders.show', $order->id) }}" wire:navigate
                                            class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                                            Details
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
