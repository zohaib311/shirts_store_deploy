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
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Products</p>
            <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ number_format((int) $stats['products']) }}</h3>
        </div>


        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm text-amber-700">Total Orders</p>
            <h3 class="mt-2 text-3xl font-bold text-amber-800">{{ number_format((int) $stats['orders']) }}</h3>
        </div>


        <div class="rounded-2xl border border-cyan-200 bg-cyan-50 p-5 shadow-sm">
            <p class="text-sm text-cyan-700">Total Active Users </p>
            <h3 class="mt-2 text-3xl font-bold text-cyan-800">{{ number_format((int) $stats['users']) }}</h3>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <p class="text-sm text-emerald-700">Total Revenue</p>
            <h3 class="mt-2 text-3xl font-bold text-emerald-800">${{ number_format((float) $stats['revenue'], 2) }}</h3>
        </div>

    </div>
@endsection
