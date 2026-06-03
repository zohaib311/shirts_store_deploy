@extends('customer.layout.customerLayout')

@section('title')
    <title>{{ $pageTitle ?? 'My Orders' }}</title>
@endsection()

@section('customerContent')
    @php
        $statusClasses = [
            'pending' => 'bg-amber-100 text-amber-700',
            'processing' => 'bg-cyan-100 text-cyan-700',
            'shipped' => 'bg-blue-100 text-blue-700',
            'delivered' => 'bg-emerald-100 text-emerald-700',
            'canceled' => 'bg-rose-100 text-rose-700',
        ];
    @endphp

    <section class="py-12 bg-gray-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-6 space-y-8">


            <div class="rounded-2xl bg-white border border-gray-200 shadow-sm overflow-hidden">
                @if ($orders->isEmpty())
                    <div class="p-8 text-gray-500">No orders available.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 text-left">Order #</th>
                                    <th class="px-6 py-3 text-left">Date</th>
                                    <th class="px-6 py-3 text-left">Items</th>
                                    <th class="px-6 py-3 text-left">Amount</th>
                                    <th class="px-6 py-3 text-left">Payment</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($orders as $order)
                                    @php
                                        $statusClass =
                                            $statusClasses[$order->order_status] ?? $statusClasses['pending'];
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $order->order_number }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $order->created_at?->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $order->items_count }}</td>
                                        <td class="px-6 py-4 text-gray-700">
                                            ${{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td class="px-6 py-4 text-gray-600">
                                            {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</td>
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

                    <div class="p-6 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                @endif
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
