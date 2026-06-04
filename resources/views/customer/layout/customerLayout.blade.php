@extends('layout.app')

@section('content')
    {{-- Greeting Banner --}}
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900">
        <div class="mx-auto max-w-7xl px-6 py-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-300">My Account</p>
                    <h1 class="mt-1.5 text-2xl font-bold text-white">
                        Welcome back, {{ Auth::user()->name ?? 'Customer' }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-400">Manage your orders, track deliveries, and update your account.</p>
                </div>
                <a href="{{ route('shopPage') }}" wire:navigate
                    class="inline-flex items-center gap-2 self-start rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>

    {{-- Content wrapper --}}
    <div class="bg-slate-50 min-h-[60vh]">
        <div class="mx-auto max-w-7xl px-6 py-8 space-y-6">
            @include('customer.partials.nav')
            @yield('customerContent')
        </div>
    </div>
@endsection
