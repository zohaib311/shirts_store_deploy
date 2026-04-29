@extends('layout.app')

@section('title')
    <title>Checkout</title>
@endsection()

@section('content')
    <section class="relative overflow-hidden text-white">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.avif') }}" alt="Checkout hero background" class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-indigo-950/75 to-slate-900/80"></div>
        <div class="absolute -top-16 -right-16 h-64 w-64 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute -bottom-20 left-10 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-16 md:py-20">
            <p
                class="inline-block rounded-full bg-white/10 px-4 py-1.5 text-xs md:text-sm uppercase tracking-[0.2em] text-indigo-200">
                Secure Checkout
            </p>
            <h1 class="mt-4 text-4xl md:text-5xl font-bold">Checkout</h1>
            <p class="mt-3 text-indigo-100 max-w-2xl">
                Fill in your delivery details and choose a payment method to continue.
            </p>
            <a href="{{ route('cartPage') }}" wire:navigate
                class="mt-7 inline-flex items-center justify-center rounded-lg border border-white/40 bg-white/10 text-white px-6 py-2.5 font-semibold backdrop-blur hover:bg-white/20 transition">
                Back To Cart
            </a>
        </div>
    </section>

    <section class="py-14 bg-gray-50 min-h-[60vh]" id="checkout-page" data-shop-url="{{ route('shopPage') }}"
        data-order-placed="{{ session('order_placed') ? '1' : '0' }}">

        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">


                <h2 class="text-2xl font-bold text-gray-900">Billing Details</h2>

                @if (session('checkout_status'))
                    <div class="mt-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm">
                        {{ session('checkout_status') }}
                    </div>
                @endif

                @if (session('checkout_error'))
                    <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                        {{ session('checkout_error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="checkout-form" action="{{ route('checkoutSubmit') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="cart_payload" id="cart-payload-input" value="">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="full_name"
                                value="{{ old('full_name', auth()->user()->name ?? '') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" value="{{ old('address') }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Country</label>
                            <input type="text" name="country" value="{{ old('country') }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Order Notes (Optional)</label>
                        <textarea name="notes" rows="4"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                    </div>
                </form>

            </div>

            <aside class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 h-fit lg:sticky lg:top-24">
                <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>
                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Items</span>
                        <span id="checkout-items-count">0</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="checkout-subtotal">$0.00</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="border-t border-gray-100 pt-3 flex justify-between text-base font-bold text-gray-900">
                        <span>Total</span>
                        <span id="checkout-total">$0.00</span>
                    </div>
                </div>

                @php
                    $methods = [
                        'cash_on_delivery' => 'Cash on Delivery',
                        'stripe' => 'Stripe',
                        'bank_transfer' => 'Bank Transfer',
                        'jazzcash' => 'JazzCash',
                        'easypaisa' => 'EasyPaisa',
                    ];
                    $selectedMethod = old('payment_method', 'cash_on_delivery');
                @endphp

                <div class="mt-6">
                    <label for="payment_method" class="block text-lg font-semibold text-gray-800 mb-2">
                        Select Payment Method
                    </label>
                    <select id="payment_method" name="payment_method" form="checkout-form"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected($selectedMethod === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-gray-500">
                        Stripe will redirect customers to a secure hosted payment page for card payments.
                    </p>
                </div>

                <div class="flex justify-end">
                    <button type="submit" form="checkout-form"
                        class=" mt-6 inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 text-white px-7 py-3 font-semibold hover:bg-indigo-700 transition">
                        Confirm Order
                    </button>
                </div>
            </aside>
        </div>
    </section>
@endsection
