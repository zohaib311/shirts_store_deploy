@extends('layout.app')

@section('title')
    <title>Shop</title>
@endsection()

@section('content')
    @php
        $categories = collect($shirtsData->items())->pluck('category')->filter()->unique()->values();
    @endphp

    <section class="hero__section relative overflow-hidden text-white">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.avif') }}" alt="Shop hero background" class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/60 to-indigo-900/60"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-28 md:py-36 text-center">
            <p
                class="inline-block rounded-full bg-white/15 backdrop-blur px-4 py-1.5 text-xs md:text-sm uppercase tracking-[0.2em] text-indigo-200">
                Shop Collection
            </p>
            <h1 class="mt-5 text-4xl md:text-6xl font-extrabold leading-tight">
                Find Your Signature Shirt
            </h1>
            <p class="mt-5 max-w-3xl mx-auto text-base md:text-lg text-gray-200">
                Premium styles for daily wear and statement looks. Browse the latest pieces curated for comfort and edge.
            </p>

            <div class="mt-8 flex items-center justify-center gap-3">
                <a href="#product-grid"
                    class="rounded-lg bg-indigo-500 px-6 py-3 text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:bg-indigo-400 transition">
                    Explore Collection
                </a>
                <a href="{{ route('homePage') }}" wire:navigate
                    class="rounded-lg border border-white/40 bg-white/10 px-6 py-3 text-sm font-semibold backdrop-blur hover:bg-white/20 transition">
                    Back To Home
                </a>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-wrap gap-2">
                <span
                    class="rounded-full border border-indigo-600 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700">All</span>
                @foreach ($categories as $category)
                    <span
                        class="rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">{{ $category }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section id="product-grid" class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-6">
            @if ($shirtsData->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
                    No products found.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-7">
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
                                    class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-gray-800">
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
                                    {{ \Illuminate\Support\Str::limit($shirt->description, 80) }}</p>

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
                                    data-add-to-cart
                                    data-id="{{ $shirt->id }}"
                                    data-name="{{ $shirt->name }}"
                                    data-price="{{ $finalPrice }}"
                                    data-image="{{ asset('storage/' . $shirt->image) }}"
                                    data-category="{{ $shirt->category }}"
                                    @if (!$shirt->in_stock) disabled @endif>
                                    {{ $shirt->in_stock ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $shirtsData->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
