@php
    $currentFilter = $currentFilter ?? 'all';
@endphp

<div class="  rounded-2xl border border-gray-200 bg-white shadow-sm p-3">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('customer.dashboard') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.dashboard') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Dashboard
        </a>
        <a href="{{ route('customer.orders') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders') && $currentFilter === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Orders
        </a>
        <a href="{{ route('customer.orders.status', 'pending') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders.status') && $currentFilter === 'pending' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Pending
        </a>
        <a href="{{ route('customer.orders.status', 'processing') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders.status') && $currentFilter === 'processing' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Processing
        </a>
        <a href="{{ route('customer.orders.status', 'shipped') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders.status') && $currentFilter === 'shipped' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Shipped
        </a>
        <a href="{{ route('customer.orders.status', 'delivered') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders.status') && $currentFilter === 'delivered' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Delivered
        </a>
        <a href="{{ route('customer.orders.status', 'canceled') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.orders.status') && $currentFilter === 'canceled' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Canceled
        </a>
        <a href="{{ route('customer.settings') }}" wire:navigate
            class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.settings') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Settings
        </a>
    </div>
</div>
