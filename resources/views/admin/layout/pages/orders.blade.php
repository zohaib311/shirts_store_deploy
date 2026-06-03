@extends('admin.layout.adminLayout')

@section('title')
    <title>Orders - Admin Panel</title>
@endsection

@section('content')

    @php
        $ordersCollection = $manageOrders ? $manageOrders->getCollection() : collect($manageOrders);
        $statusOptions = \App\Models\Order::ORDER_STATUSES;

        $stats = [
            'total' => $ordersCollection->count(),
            'pending' => $ordersCollection->where('order_status', \App\Models\Order::STATUS_PENDING)->count(),
            'processing' => $ordersCollection->where('order_status', \App\Models\Order::STATUS_PROCESSING)->count(),
            'shipped' => $ordersCollection->where('order_status', \App\Models\Order::STATUS_SHIPPED)->count(),
            'delivered' => $ordersCollection->where('order_status', \App\Models\Order::STATUS_DELIVERED)->count(),
            'revenue' => $ordersCollection->sum(fn($row) => (float) ($row->total_amount ?? 0)),
        ];
    @endphp

    <div class="space-y-6">
        @if (session('order_status_message'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                {{ session('order_status_message') }}
            </div>
        @endif

        <div
            class="overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900 p-6 text-white shadow-lg">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold sm:text-3xl">Order Management</h2>
                    <p class="mt-2 text-sm text-slate-200 sm:text-base">
                        Track orders, monitor payment status, and keep fulfillment on time.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="#"
                        class="rounded-xl bg-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/30">
                        Export Orders
                    </a>

                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Orders</p>
                <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ number_format((int) $stats['total']) }}</h3>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <p class="text-sm text-amber-700">Pending</p>
                <h3 class="mt-2 text-3xl font-bold text-amber-800">{{ number_format((int) $stats['pending']) }}</h3>
            </div>

            <div class="rounded-2xl border border-cyan-200 bg-cyan-50 p-5 shadow-sm">
                <p class="text-sm text-cyan-700">Processing</p>
                <h3 class="mt-2 text-3xl font-bold text-cyan-800">{{ number_format((int) $stats['processing']) }}</h3>
            </div>

            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
                <p class="text-sm text-blue-700">Shipped</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-800">{{ number_format((int) $stats['shipped']) }}</h3>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <p class="text-sm text-emerald-700">Delivered</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-800">{{ number_format((int) $stats['delivered']) }}</h3>
            </div>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <p class="text-sm text-emerald-700">Revenue</p>
            <h3 class="mt-2 text-3xl font-bold text-emerald-800">${{ number_format((float) $stats['revenue'], 2) }}</h3>
        </div>

        <div class="rounded-2xl bg-white p-4 shadow-sm">
            <form method="GET" action="" class="grid grid-cols-1 gap-3 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by order id or customer..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>

                <div class="lg:col-span-2">
                    <select name="status"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing
                        </option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered
                        </option>
                        <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="payment"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        <option value="">All Payments</option>
                        <option value="paid" {{ request('payment') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="pending" {{ request('payment') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('payment') === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="canceled" {{ request('payment') === 'canceled' ? 'selected' : '' }}>Canceled
                        </option>
                        <option value="refunded" {{ request('payment') === 'refunded' ? 'selected' : '' }}>Refunded
                        </option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>

                <div class="lg:col-span-2 flex gap-3">
                    <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Filter
                    </button>
                    <a href="{{ url()->current() }}"
                        class="w-full rounded-xl bg-slate-100 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-5 py-4">Order #</th>
                            <th class="px-5 py-4">Customer</th>
                            <th class="px-5 py-4">Date</th>
                            <th class="px-5 py-4">Items</th>
                            <th class="px-5 py-4">Payment</th>
                            <th class="px-5 py-4">Total</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($manageOrders as $order)
                            @php
                                $status = strtolower((string) ($order->order_status ?? 'pending'));
                                $paymentStatus = strtolower((string) ($order->payment_status ?? 'pending'));

                                $statusBadge = match ($status) {
                                    'delivered' => 'bg-emerald-100 text-emerald-700',
                                    'shipped' => 'bg-blue-100 text-blue-700',
                                    'processing' => 'bg-cyan-100 text-cyan-700',
                                    'canceled' => 'bg-red-100 text-red-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };

                                $paymentBadge = match ($paymentStatus) {
                                    'paid' => 'bg-emerald-100 text-emerald-700',
                                    'refunded' => 'bg-violet-100 text-violet-700',
                                    'canceled' => 'bg-rose-100 text-rose-700',
                                    'failed' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-rose-100 text-rose-700',
                                };

                                $orderNo =
                                    $order->order_number ??
                                    'ORD-' . str_pad((string) ($order->id ?? 0), 6, '0', STR_PAD_LEFT);
                                $customerName =
                                    $order->customer_name ?? (optional($order->user)->name ?? 'Guest Customer');
                                $itemsCount =
                                    $order->items_count ??
                                    (isset($order->items) && is_countable($order->items) ? count($order->items) : 0);
                                $paymentMethod = ucwords(
                                    str_replace('_', ' ', (string) ($order->payment_method ?? 'cash_on_delivery')),
                                );
                            @endphp

                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-900">{{ $orderNo }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $order->full_name ?? $customerName }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $order->created_at?->format('M d, Y') ?? '--' }}
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $itemsCount }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-slate-700">{{ $paymentMethod }}</span>
                                        <span
                                            class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $paymentBadge }}">
                                            {{ ucfirst($paymentStatus) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-800">
                                    ${{ number_format((float) ($order->total_amount ?? 0), 2) }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                                        {{ ucfirst($status) }}
                                    </span>

                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ Route('product.orderDetails', $order->id) }}" wire:navigate
                                            class="rounded-lg bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-200">
                                            View
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                                    No orders found. Orders will appear here once customers place them.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (isset($manageOrders) && is_object($manageOrders) && method_exists($manageOrders, 'links'))
                <div class="border-t border-slate-100 p-5">
                    {{ $manageOrders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
