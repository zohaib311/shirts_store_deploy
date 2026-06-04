@extends('customer.layout.customerLayout')

@section('title')
    <title>{{ $pageTitle ?? 'My Orders' }}</title>
@endsection

@section('customerContent')
    @php
        $statusClass = [
            'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
            'processing' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'shipped'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'delivered'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'canceled'   => 'bg-rose-50 text-rose-700 border-rose-200',
        ];
    @endphp

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table header --}}
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="text-lg font-bold text-slate-900">{{ $pageTitle ?? 'All Orders' }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">Your order history and live status updates.</p>
        </div>

        @if ($orders->isEmpty())
            <div class="flex flex-col items-center gap-3 py-16 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <p class="font-semibold text-slate-700">No orders found</p>
                <p class="text-sm text-slate-500">Orders in this status will appear here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Order #</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Date</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Items</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Total</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Payment</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            @php
                                $badge = $statusClass[$order->order_status] ?? $statusClass['pending'];
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/60">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $order->order_number }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $order->created_at?->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $order->items_count }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $badge }}">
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

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        (() => { setTimeout(() => { window.location.reload(); }, 30000); })();
    </script>
@endsection
