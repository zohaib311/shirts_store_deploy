@extends('admin.layout.adminLayout')

@section('title')
    <title>Order Details - Admin Panel</title>
@endsection

@section('content')
    @php
        $order = $orderDetails;
        $statusOptions = \App\Models\Order::ORDER_STATUSES;

        $items = $order->cart_payload ?? [];
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            $items = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($items)) {
            $items = [];
        }

        $orderStatus = strtolower((string) ($order->order_status ?? 'pending'));
        $paymentStatus = strtolower((string) ($order->payment_status ?? 'pending'));

        $statusBadge = match ($orderStatus) {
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
                    <h2 class="text-2xl font-bold sm:text-3xl">Order {{ $order->order_number ?? '#' . $order->id }}</h2>
                    <p class="mt-2 text-sm text-slate-200 sm:text-base">
                        Review items, payment details, and customer information for this order.
                    </p>
                </div>
                <a href="{{ url('/admin/orders') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/30">
                    Back to Orders
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="xl:col-span-2 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Ordered Items</h3>

                    @if (empty($items))
                        <p class="mt-4 text-sm text-slate-500">No item details found in this order payload.</p>
                    @else
                        <div class="mt-5 space-y-4">
                            @foreach ($items as $item)
                                @php
                                    $name = $item['name'] ?? 'Product Item';
                                    $qty = (int) ($item['quantity'] ?? 1);
                                    $price = (float) ($item['price'] ?? 0);
                                    $lineTotal = $price * max($qty, 1);
                                @endphp

                                <article class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">
                                    <img src="{{ $item['image'] ?? '' }}" alt="{{ $name }}"
                                        class="h-16 w-16 rounded-lg bg-slate-100 object-cover">

                                    <div class="min-w-0 flex-1">
                                        <h4 class="truncate font-semibold text-slate-900">{{ $name }}</h4>
                                        <p class="text-sm text-slate-500">Qty: {{ $qty }}</p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm text-slate-500">${{ number_format($price, 2) }} each</p>
                                        <p class="font-semibold text-slate-900">${{ number_format($lineTotal, 2) }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Customer & Delivery</h3>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Customer Name</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $order->full_name ?? (optional($order->user)->name ?? 'Guest Customer') }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Email</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $order->email ?? (optional($order->user)->email ?? '--') }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Phone</p>
                            <p class="mt-1 font-semibold text-slate-800">{{ $order->phone ?? '--' }}</p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Shipping Address</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ collect([$order->address, $order->city, $order->country, $order->postal_code])->filter()->implode(', ') ?: '--' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Order Summary</h3>

                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Order Number</span>
                            <span class="font-semibold text-slate-800">{{ $order->order_number ?? '--' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Created At</span>
                            <span
                                class="font-semibold text-slate-800">{{ $order->created_at?->format('M d, Y h:i A') ?? '--' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Items</span>
                            <span class="font-semibold text-slate-800">{{ $order->items_count ?? count($items) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Payment Method</span>
                            <span class="font-semibold text-slate-800">
                                {{ ucwords(str_replace('_', ' ', (string) ($order->payment_method ?? 'cash_on_delivery'))) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Payment Status</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $paymentBadge }}">
                                {{ ucfirst($paymentStatus) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-4 text-slate-600">
                            <span>Gateway</span>
                            <span class="text-right font-semibold text-slate-800">
                                {{ strtoupper((string) ($order->payment_gateway ?? 'N/A')) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-4 text-slate-600">
                            <span>Stripe Session ID</span>
                            <span class="max-w-[210px] break-all text-right font-mono text-xs font-semibold text-slate-800">
                                {{ $order->payment_reference ?? 'N/A' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-4 text-slate-600">
                            <span>Stripe Payment ID</span>
                            <span class="max-w-[210px] break-all text-right font-mono text-xs font-semibold text-indigo-700">
                                {{ $order->gateway_transaction_id ?? 'N/A' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Order Status</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadge }}">
                                {{ ucfirst($orderStatus) }}
                            </span>
                        </div>
                        <div class="border-t border-slate-100 pt-3">
                            <div class="flex items-center justify-between">
                                <span class="text-base font-semibold text-slate-700">Total Amount</span>
                                <span class="text-lg font-bold text-slate-900">
                                    ${{ number_format((float) ($order->total_amount ?? 0), 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Admin Actions</h3>
                    <div class="mt-4 space-y-3">
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <select name="order_status"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                @foreach ($statusOptions as $option)
                                    <option value="{{ $option }}" {{ $orderStatus === $option ? 'selected' : '' }}>
                                        {{ \App\Models\Order::statusLabel($option) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit"
                                class="block w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">
                                Update Status
                            </button>
                        </form>
                        <a href="#"
                            class="block rounded-xl bg-slate-100 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                            Download Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
