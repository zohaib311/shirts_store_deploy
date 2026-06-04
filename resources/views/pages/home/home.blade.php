@extends('layout.app')

@section('title')
    <title>Home</title>
@endsection()

@section('content')
    <!-- HERO SECTION -->
    <section class="relative bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-12 md:py-20 grid md:grid-cols-2 gap-8 md:gap-10 items-center">

            <div class="text-center md:text-left">
                <h1 class="text-4xl md:text-6xl font-bold text-gray-900 leading-tight">
                    Elevate Your <span class="text-indigo-600">Style</span>
                </h1>
                <p class="mt-5 text-gray-600 text-base md:text-lg">
                    Discover premium shirts crafted for comfort, confidence, and class.
                </p>

                <div class="mt-8 flex flex-wrap justify-center md:justify-start gap-3">
                    <a href="{{ route('shopPage') }}" wire:navigate
                        class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                        Shop Now
                    </a>
                    <a href="{{ route('aboutPage') }}" wire:navigate
                        class="border border-gray-300 px-6 py-3 rounded-lg hover:bg-gray-200 transition font-semibold">
                        Explore
                    </a>
                </div>
            </div>

            <div>
                <img src="{{ asset('images/hero.avif') }}"
                    class="rounded-xl shadow-lg w-full object-cover h-56 sm:h-80 md:h-[500px] lg:h-[600px]"
                    alt="Hero image">
            </div>

        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-12">Shop by Category</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1598033129183-c4f50c736f10"
                        class="rounded-xl h-80 w-full object-cover" alt="Casual Shirts">
                    <div
                        class="absolute inset-0 bg-black bg-opacity-40 rounded-xl flex items-center justify-center opacity-60 md:opacity-0 md:group-hover:opacity-100 transition">
                        <h3 class="text-white text-2xl font-semibold">Casual Shirts</h3>
                    </div>
                </div>

                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246"
                        class="rounded-xl h-80 w-full object-cover" alt="Formal Shirts">
                    <div
                        class="absolute inset-0 bg-black bg-opacity-40 rounded-xl flex items-center justify-center opacity-60 md:opacity-0 md:group-hover:opacity-100 transition">
                        <h3 class="text-white text-2xl font-semibold">Formal Shirts</h3>
                    </div>
                </div>

                <div class="relative group">
                    <img src="{{ asset('images/product_1.jfif') }}" class="rounded-xl h-80 w-full object-cover"
                        alt="New Arrivals">
                    <div
                        class="absolute inset-0 bg-black bg-opacity-40 rounded-xl flex items-center justify-center opacity-60 md:opacity-0 md:group-hover:opacity-100 transition">
                        <h3 class="text-white text-2xl font-semibold">New Arrivals</h3>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TRENDING PRODUCTS -->
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
                <div>
                    <p class="text-sm font-semibold tracking-wide text-indigo-600 uppercase">Trending Picks</p>
                    <h2 class="text-3xl font-bold text-gray-900">Fresh Drops From Our Collection</h2>
                </div>
                <a href="{{ route('shopPage') }}" wire:navigate
                    class="inline-flex items-center justify-center rounded-lg border border-indigo-600 px-5 py-2.5 text-sm font-semibold text-indigo-600 hover:bg-indigo-600 hover:text-white transition">
                    View All Products
                </a>
            </div>

            @if ($shirtsData->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
                    No products available yet.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                    @foreach ($shirtsData as $shirt)
                        @php
                            $price = (float) $shirt->price;
                            $discount = $shirt->discount_price !== null ? (float) $shirt->discount_price : null;
                            $finalPrice = $discount !== null ? $discount : $price;
                        @endphp

                        <article
                            class="group rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                            <div class="relative h-72 bg-gray-100 overflow-hidden">
                                <img src="{{ asset('storage/' . $shirt->image) }}" alt="{{ $shirt->name }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">

                                <span
                                    class="absolute left-3 top-3 rounded-full bg-white/90 backdrop-blur px-3 py-1 text-xs font-semibold text-gray-800">
                                    {{ $shirt->category }}
                                </span>

                                <span
                                    class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold {{ $shirt->in_stock ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                    {{ $shirt->in_stock ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>

                            <div class="p-5">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $shirt->name }}</h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    {{ \Illuminate\Support\Str::limit($shirt->description, 70) }}</p>

                                <div class="mt-4 flex items-end gap-3">
                                    <span
                                        class="text-2xl font-bold text-gray-900">${{ number_format($finalPrice, 2) }}</span>
                                    @if ($discount !== null)
                                        <span
                                            class="text-sm text-gray-400 line-through">${{ number_format($price, 2) }}</span>
                                    @endif
                                </div>

                                <button type="button"
                                    class="mt-5 w-full rounded-lg bg-indigo-600 text-white py-2.5 font-semibold hover:bg-indigo-700 transition disabled:cursor-not-allowed disabled:bg-gray-300"
                                    data-add-to-cart data-id="{{ $shirt->id }}" data-name="{{ $shirt->name }}"
                                    data-price="{{ $finalPrice }}" data-image="{{ asset('storage/' . $shirt->image) }}"
                                    data-category="{{ $shirt->category }}"
                                    @if (!$shirt->in_stock) disabled @endif>
                                    {{ $shirt->in_stock ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- PROMO BANNER -->
    <section class="bg-indigo-600 py-16">
        <div class="max-w-7xl mx-auto px-6 text-center text-white">

            <h2 class="text-3xl md:text-4xl font-bold">
                Summer Sale 50% OFF
            </h2>
            <p class="mt-4 text-lg">
                Limited time offer on selected collections.
            </p>

            <a href="{{ route('shopPage') }}" wire:navigate
                class="inline-block mt-6 bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Shop Sale
            </a>

        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-4">Why Choose Us?</h2>
            <p class="text-center text-gray-500 mb-12 max-w-2xl mx-auto">
                We combine quality materials, reliable service, and modern designs to deliver shirts you can trust every
                day.
            </p>

            <div class="grid md:grid-cols-3 gap-10 text-center">

                <div>
                    <div class="text-4xl mb-4">&#128666;</div>
                    <h3 class="font-semibold text-xl">Free Shipping</h3>
                    <p class="text-gray-500 mt-2">On all orders above $100, delivered fast and safe.</p>
                </div>

                <div>
                    <div class="text-4xl mb-4">&#128179;</div>
                    <h3 class="font-semibold text-xl">Secure Payment</h3>
                    <p class="text-gray-500 mt-2">Protected checkout with trusted payment methods.</p>
                </div>

                <div>
                    <div class="text-4xl mb-4">&#11088;</div>
                    <h3 class="font-semibold text-xl">Premium Quality</h3>
                    <p class="text-gray-500 mt-2">Expertly stitched shirts made from premium fabrics.</p>
                </div>

            </div>
        </div>
    </section>
@endsection
