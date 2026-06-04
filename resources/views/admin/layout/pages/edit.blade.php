@extends('admin.layout.adminLayout')

@section('title')
    <title>Edit Product - Admin Panel</title>
@endsection

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900 p-6 text-white shadow-lg">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold sm:text-3xl">Edit Product</h2>
                    <p class="mt-1.5 text-sm text-slate-300">Update the details for <span class="font-semibold text-white">{{ $shirt->name }}</span>.</p>
                </div>
                <a href="{{ route('products') }}" wire:navigate
                    class="inline-flex items-center gap-2 self-start rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Products
                </a>
            </div>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-xl bg-rose-100">
                        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-rose-700">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <form action="{{ route('product.update', $shirt->id) }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $shirt->name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors"
                            required>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Category</label>
                        <select name="category"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                            <option value="Casual" {{ old('category', $shirt->category) == 'Casual' ? 'selected' : '' }}>Casual</option>
                            <option value="Formal" {{ old('category', $shirt->category) == 'Formal' ? 'selected' : '' }}>Formal</option>
                            <option value="New Arrival" {{ old('category', $shirt->category) == 'New Arrival' ? 'selected' : '' }}>New Arrival</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Price</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-4 flex items-center text-sm text-slate-400">$</span>
                            <input type="number" name="price" min="0" step="0.01"
                                value="{{ old('price', $shirt->price) }}"
                                class="w-full rounded-xl border border-slate-200 pl-8 pr-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors"
                                required>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Sale Price
                            <span class="ml-1 text-xs font-normal text-slate-400">(optional)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-4 flex items-center text-sm text-slate-400">$</span>
                            <input type="number" name="discount_price" min="0" step="0.01"
                                value="{{ old('discount_price', $shirt->discount_price) }}"
                                class="w-full rounded-xl border border-slate-200 pl-8 pr-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">In Stock</label>
                        <select name="stock"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                            <option value="1" {{ old('stock', $shirt->in_stock) ? 'selected' : '' }}>Yes — In Stock</option>
                            <option value="0" {{ !old('stock', $shirt->in_stock) ? 'selected' : '' }}>No — Out of Stock</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Replace Image</label>
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('storage/' . $shirt->image) }}" alt="{{ $shirt->name }}"
                                class="h-14 w-14 flex-shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                            <input type="file" name="myfile" accept="image/*"
                                class="block w-full cursor-pointer rounded-xl border border-slate-200 text-sm text-slate-500
                                file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-indigo-50
                                file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700
                                hover:file:bg-indigo-100 focus:outline-none">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-400">Leave empty to keep the current image.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Description</label>
                        <textarea name="description" rows="4"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors resize-none">{{ old('description', $shirt->description) }}</textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('products') }}" wire:navigate
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
