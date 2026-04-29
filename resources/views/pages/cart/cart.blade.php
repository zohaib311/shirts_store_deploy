@extends('layout.app')

@section('title')
    <title>Cart</title>
@endsection()

@section('content')
    <section class="relative overflow-hidden text-white">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.avif') }}" alt="Cart hero background" class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-indigo-950/75 to-slate-900/80"></div>
        <div class="absolute -top-16 -right-16 h-64 w-64 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute -bottom-20 left-10 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-16 md:py-20">
            <p class="inline-block rounded-full bg-white/10 px-4 py-1.5 text-xs md:text-sm uppercase tracking-[0.2em] text-indigo-200">
                Shopping Cart
            </p>
            <h1 class="mt-4 text-4xl md:text-5xl font-bold">Your Cart</h1>
            <p class="mt-3 text-indigo-100 max-w-2xl">
                Review your selected items, adjust quantities, and continue to checkout.
            </p>
            <a href="{{ route('shopPage') }}" wire:navigate
                class="mt-7 inline-flex items-center justify-center rounded-lg border border-white/40 bg-white/10 text-white px-6 py-2.5 font-semibold backdrop-blur hover:bg-white/20 transition">
                Continue Shopping
            </a>
        </div>
    </section>

    <section class="py-14 bg-gray-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-6">
            <div id="cart-empty"
                class="hidden rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
                Your cart is empty. Add some products from the shop.
            </div>

            <div id="cart-wrapper" class="hidden grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-gray-900">Cart Items</h2>
                    </div>

                    <div id="cart-items" class="divide-y divide-gray-100"></div>
                </div>

                <aside class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 h-fit lg:sticky lg:top-24">
                    <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>

                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Items</span>
                            <span id="cart-items-count">0</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="cart-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between text-base font-bold text-gray-900">
                            <span>Total</span>
                            <span id="cart-total">$0.00</span>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <button type="button" id="update-cart"
                            class="w-full rounded-lg border border-indigo-600 text-indigo-700 font-semibold py-2.5 hover:bg-indigo-50 transition">
                            Update Cart
                        </button>
                        <button type="button" id="checkout-cart" data-checkout-url="{{ route('checkoutPage') }}"
                            class="w-full rounded-lg bg-indigo-600 text-white font-semibold py-2.5 hover:bg-indigo-700 transition">
                            Checkout
                        </button>
                    </div>

                    <p id="cart-message" class="mt-4 text-sm text-emerald-600 hidden"></p>
                </aside>
            </div>
        </div>
    </section>
@endsection
