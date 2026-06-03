@extends('customer.layout.customerLayout')

@section('title')
    <title>Customer Dashboard</title>
@endsection()

@section('customerContent')


    <section class="py-12 bg-gray-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-6 space-y-8">


            <div class="grid sm:grid-cols-2 xl:grid-cols-6 gap-5">
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total Orders</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['total_orders'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total Items</p>
                    <h2 class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['total_items'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Pending</p>
                    <h2 class="mt-2 text-3xl font-bold text-amber-500">{{ $stats['pending_orders'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Processing</p>
                    <h2 class="mt-2 text-3xl font-bold text-cyan-600">{{ $stats['processing_orders'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Shipped</p>
                    <h2 class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['shipped_orders'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Delivered</p>
                    <h2 class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['delivered_orders'] }}</h2>
                </article>
                <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Canceled</p>
                    <h2 class="mt-2 text-3xl font-bold text-rose-600">{{ $stats['canceled_orders'] }}</h2>
                </article>
            </div>

            <article class="rounded-2xl bg-white border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Spent</p>
                <h2 class="mt-2 text-3xl font-bold text-gray-900">${{ number_format($stats['total_spent'], 2) }}</h2>
            </article>

            <div class=" mt-3 rounded-2xl bg-white border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-900">Recent Orders</h3>
                    <a href="{{ route('customer.orders') }}" wire:navigate
                        class="text-indigo-600 font-semibold hover:text-indigo-700">View All</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="p-6 text-gray-500">No orders found yet.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 text-left">Order #</th>
                                    <th class="px-6 py-3 text-left">Items</th>
                                    <th class="px-6 py-3 text-left">Total</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentOrders as $order)
                                    @php
                                        $statusClass = match ($order->order_status) {
                                            'delivered' => 'bg-emerald-100 text-emerald-700',
                                            'shipped' => 'bg-blue-100 text-blue-700',
                                            'processing' => 'bg-cyan-100 text-cyan-700',
                                            'canceled' => 'bg-rose-100 text-rose-700',
                                            default => 'bg-amber-100 text-amber-700',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $order->order_number }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $order->items_count }}</td>
                                        <td class="px-6 py-4 text-gray-700">
                                            ${{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('customer.orders.show', $order->id) }}" wire:navigate
                                                class="text-indigo-600 font-semibold hover:text-indigo-700">Details</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
