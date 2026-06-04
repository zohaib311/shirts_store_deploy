@php $currentFilter = $currentFilter ?? 'all'; @endphp

<nav class="overflow-x-auto rounded-2xl border border-slate-200 bg-white px-3 py-3 shadow-sm">
    <div class="flex items-center gap-1.5 min-w-max">

        <a href="{{ route('customer.dashboard') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
            </svg>
            Dashboard
        </a>

        <div class="h-5 w-px bg-slate-200 mx-1"></div>

        <a href="{{ route('customer.orders') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders') && $currentFilter === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            All Orders
        </a>

        <a href="{{ route('customer.orders.status', 'pending') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders.status') && $currentFilter === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Pending
        </a>

        <a href="{{ route('customer.orders.status', 'processing') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders.status') && $currentFilter === 'processing' ? 'bg-cyan-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Processing
        </a>

        <a href="{{ route('customer.orders.status', 'shipped') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders.status') && $currentFilter === 'shipped' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Shipped
        </a>

        <a href="{{ route('customer.orders.status', 'delivered') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders.status') && $currentFilter === 'delivered' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Delivered
        </a>

        <a href="{{ route('customer.orders.status', 'canceled') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.orders.status') && $currentFilter === 'canceled' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            Canceled
        </a>

        <div class="h-5 w-px bg-slate-200 mx-1"></div>

        <a href="{{ route('customer.settings') }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition-colors
            {{ request()->routeIs('customer.settings') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Settings
        </a>
    </div>
</nav>
