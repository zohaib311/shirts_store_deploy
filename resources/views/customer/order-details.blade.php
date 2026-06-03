@extends('customer.layout.customerLayout')

@section('title')
    <title>Order Details</title>
@endsection()

@section('customerContent')
    @php
        $statusClasses = [
            'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
            'processing' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
            'shipped' => 'bg-blue-100 text-blue-700 border-blue-200',
            'delivered' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'canceled' => 'bg-rose-100 text-rose-700 border-rose-200',
        ];
        $statusClass = $statusClasses[$order->order_status] ?? $statusClasses['pending'];
        $statusFlow = ['pending', 'processing', 'shipped', 'delivered'];
        $currentStatusIndex = array_search($order->order_status, $statusFlow, true);
    @endphp

    <section class="py-12 bg-gray-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-6 space-y-8">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-indigo-600">Live Order Status</p>
                        <h2 class="mt-1 text-2xl font-bold text-gray-900">{{ $order->order_number }}</h2>
                        <p class="mt-2 text-sm text-gray-500">This page refreshes automatically every 30 seconds.</p>
                    </div>

                    <span class="inline-flex items-center rounded-full border px-4 py-2 text-sm font-semibold {{ $statusClass }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </div>

                @if ($order->order_status !== 'canceled')
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
                        @foreach ($statusFlow as $index => $step)
                            @php
                                $isActive = $currentStatusIndex !== false && $index <= $currentStatusIndex;
                            @endphp
                            <div class="rounded-xl border px-4 py-4 {{ $isActive ? 'border-indigo-200 bg-indigo-50' : 'border-gray-200 bg-gray-50' }}">
                                <p class="text-xs uppercase tracking-wide {{ $isActive ? 'text-indigo-600' : 'text-gray-400' }}">
                                    Step {{ $index + 1 }}
                                </p>
                                <p class="mt-2 font-semibold {{ $isActive ? 'text-indigo-900' : 'text-gray-500' }}">
                                    {{ ucfirst($step) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900">Ordered Items</h2>

                    @php
                        $items = isset($order) && is_array($order->cart_payload) ? $order->cart_payload : [];
                    @endphp

                    @if (empty($items))
                        <p class="mt-4 text-gray-500">No item details found for this order.</p>
                    @else
                        <div class="mt-5 space-y-4">
                            @foreach ($items as $item)
                                <article class="flex items-center gap-4 border border-gray-100 rounded-xl p-3">
                                    <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['name'] ?? 'Item' }}"
                                        class="h-16 w-16 rounded-lg object-cover bg-gray-100">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $item['name'] ?? 'Item' }}</h3>
                                        <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] ?? 1 }}</p>
                                    </div>
                                    <p class="font-semibold text-gray-800">
                                        ${{ number_format((float) (($item['price'] ?? 0) * ($item['quantity'] ?? 1)), 2) }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside
                    class="rounded-2xl bg-white border border-gray-200 shadow-sm p-6 h-fit lg:sticky lg:top-24 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600"><span>Order
                                #</span><span>{{ $order->order_number }}</span></div>
                        <div class="flex justify-between text-gray-600">
                            <span>Date</span><span>{{ $order->created_at?->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Items</span><span>{{ $order->items_count }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Payment</span><span>{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600"><span>Payment
                                Status</span><span>{{ ucfirst($order->payment_status) }}</span></div>
                        <div class="flex justify-between text-gray-600">
                            <span>Order Status</span>
                            <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                        <div class="border-t border-gray-100 pt-2 flex justify-between text-base font-bold text-gray-900">
                            <span>Total</span><span>${{ number_format((float) $order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('customer.orders') }}" wire:navigate
                        class="inline-flex w-full items-center justify-center rounded-lg border border-indigo-600 text-indigo-700 font-semibold py-2.5 hover:bg-indigo-50 transition">
                        Back To Orders
                    </a>
                </aside>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (() => {
            setTimeout(() => {
                window.location.reload();
            }, 30000);
        })();
    </script>
@endsection
