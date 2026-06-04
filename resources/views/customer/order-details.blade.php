@extends('customer.layout.customerLayout')

@section('title')
    <title>Order {{ $order->order_number }}</title>
@endsection

@section('customerContent')
    @php
        $statusClasses = [
            'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
            'processing' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'shipped'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'delivered'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'canceled'   => 'bg-rose-50 text-rose-700 border-rose-200',
        ];
        $statusClass = $statusClasses[$order->order_status] ?? $statusClasses['pending'];
        $statusFlow  = ['pending', 'processing', 'shipped', 'delivered'];
        $currentIdx  = array_search($order->order_status, $statusFlow, true);
        $items       = is_array($order->cart_payload) ? $order->cart_payload : [];
    @endphp

    <div class="space-y-6">

        {{-- Status Header --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-indigo-600">Live Order Status</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $order->order_number }}</h2>
                    <p class="mt-1 text-xs text-slate-400">Refreshes automatically every 30 seconds.</p>
                </div>
                <span class="inline-flex items-center self-start rounded-full border px-4 py-1.5 text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($order->order_status) }}
                </span>
            </div>

            {{-- Progress tracker --}}
            @if ($order->order_status !== 'canceled')
                <div class="border-t border-slate-100 px-6 pb-6 pt-5">
                    <div class="flex items-start gap-0">
                        @foreach ($statusFlow as $idx => $step)
                            @php
                                $done   = $currentIdx !== false && $idx <= $currentIdx;
                                $active = $currentIdx !== false && $idx === $currentIdx;
                                $last   = $idx === count($statusFlow) - 1;
                            @endphp
                            <div class="flex flex-1 flex-col items-center">
                                {{-- Circle --}}
                                <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 transition-all
                                    {{ $done ? 'border-indigo-600 bg-indigo-600' : 'border-slate-200 bg-white' }}">
                                    @if ($done)
                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                    @endif
                                </div>
                                {{-- Label --}}
                                <p class="mt-2 text-xs font-semibold {{ $active ? 'text-indigo-600' : ($done ? 'text-slate-700' : 'text-slate-400') }}">
                                    {{ ucfirst($step) }}
                                </p>
                            </div>
                            {{-- Connector line --}}
                            @if (!$last)
                                <div class="mt-4 h-0.5 flex-1 {{ $currentIdx !== false && $idx < $currentIdx ? 'bg-indigo-600' : 'bg-slate-200' }}"></div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Items --}}
            <div class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-slate-900">Ordered Items</h3>
                </div>

                @if (empty($items))
                    <p class="px-6 py-8 text-sm text-slate-500">No item details found for this order.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <div class="flex items-center gap-4 px-6 py-4">
                                <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['name'] ?? 'Item' }}"
                                    class="h-14 w-14 flex-shrink-0 rounded-xl object-cover ring-1 ring-slate-100">
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-900">{{ $item['name'] ?? 'Item' }}</p>
                                    <p class="mt-0.5 text-sm text-slate-500">Qty: {{ $item['quantity'] ?? 1 }} &times; ${{ number_format((float) ($item['price'] ?? 0), 2) }}</p>
                                </div>
                                <p class="font-bold text-slate-900">
                                    ${{ number_format((float) (($item['price'] ?? 0) * ($item['quantity'] ?? 1)), 2) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <span class="text-sm font-semibold text-slate-700">Order Total</span>
                        <span class="text-lg font-bold text-indigo-700">${{ number_format((float) $order->total_amount, 2) }}</span>
                    </div>
                @endif
            </div>

            {{-- Summary Sidebar --}}
            <aside class="space-y-4 h-fit lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h3 class="text-lg font-bold text-slate-900">Order Summary</h3>
                    </div>
                    <div class="px-6 py-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Order #</span>
                            <span class="font-semibold text-slate-800 text-xs">{{ $order->order_number }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Date</span>
                            <span class="font-semibold text-slate-800">{{ $order->created_at?->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Items</span>
                            <span class="font-semibold text-slate-800">{{ $order->items_count }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Payment</span>
                            <span class="font-semibold text-slate-800">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Payment Status</span>
                            <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Order Status</span>
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                        <div class="border-t border-slate-100 pt-3 flex items-center justify-between">
                            <span class="font-bold text-slate-800">Total</span>
                            <span class="text-lg font-bold text-indigo-700">${{ number_format((float) $order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('customer.orders') }}" wire:navigate
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 transition-colors hover:bg-indigo-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Orders
                </a>
            </aside>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (() => { setTimeout(() => { window.location.reload(); }, 30000); })();
    </script>
@endsection
