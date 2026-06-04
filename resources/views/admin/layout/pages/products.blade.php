@extends('admin.layout.adminLayout')

@section('title')
    <title>Products - Admin Panel</title>
@endsection

@section('content')

    {{-- Toast notification --}}
    @if (session('status'))
        @php
            $type = session('status.type');
            $message = session('status.message');
            $isSuccess = $type === 'success';
        @endphp
        <div id="status-toast"
            class="fixed top-5 right-5 z-50 flex translate-x-full items-center gap-3 rounded-2xl px-5 py-4 shadow-xl opacity-0 transition-all duration-300
            {{ $isSuccess ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-white' }}">
            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full {{ $isSuccess ? 'bg-white/20' : 'bg-white/10' }}">
                @if ($isSuccess)
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                @endif
            </div>
            <span class="text-sm font-semibold">{{ $message }}</span>
        </div>
        <script>
            (() => {
                const toast = document.getElementById('status-toast');
                if (!toast) return;
                setTimeout(() => { toast.classList.remove('translate-x-full', 'opacity-0'); toast.classList.add('translate-x-0', 'opacity-100'); }, 80);
                setTimeout(() => { toast.classList.add('translate-x-full', 'opacity-0'); }, 3500);
            })();
        </script>
    @endif

    <div class="space-y-6">

        {{-- Banner --}}
        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900 p-6 text-white shadow-lg">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold sm:text-3xl">Products</h2>
                    <p class="mt-1.5 text-sm text-slate-300">Manage your catalog — add, update, or remove shirts.</p>
                </div>
                <button data-modal="productModal"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Product
                </button>
            </div>
        </div>

        {{-- Products Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Product</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Category</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Price</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Sale Price</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Stock</th>
                            <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($shirtsData as $shirt)
                            <tr class="transition-colors hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $shirt->image) }}" alt="{{ $shirt->name }}"
                                            class="h-12 w-12 flex-shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">{{ $shirt->name }}</p>
                                            <p class="mt-0.5 truncate text-xs text-slate-400 max-w-[200px]"
                                                title="{{ $shirt->description }}">
                                                {{ Str::limit($shirt->description, 50) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                        {{ $shirt->category }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-800">${{ number_format((float) $shirt->price, 2) }}</td>
                                <td class="px-5 py-4">
                                    @if ($shirt->discount_price)
                                        <span class="font-semibold text-emerald-700">${{ number_format((float) $shirt->discount_price, 2) }}</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if ($shirt->in_stock)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            In Stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('product.edit', $shirt->id) }}" wire:navigate
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition-colors hover:bg-indigo-100">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <a href="{{ route('product.delete', $shirt->id) }}"
                                            onclick="return confirm('Delete {{ addslashes($shirt->name) }}? This cannot be undone.')"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-100">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                                            <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-slate-700">No products yet</p>
                                        <p class="text-sm text-slate-500">Click "Add Product" to add your first shirt.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Add Product Modal ── --}}
    <div id="productModal" class="modal fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm">
        <div class="flex min-h-screen items-end justify-center p-4 sm:items-center">
            <div class="modal-content w-full max-w-2xl transform rounded-t-2xl bg-white shadow-2xl transition-all duration-300 sm:rounded-2xl opacity-0 scale-95">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Add New Product</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Fill in the details to add a shirt to the catalog.</p>
                    </div>
                    <button data-close
                        class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="max-h-[70vh] overflow-y-auto px-6 py-6">
                    <form id="createProductForm" action="/product/item/insert" enctype="multipart/form-data"
                        method="post" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Product Name</label>
                                <input type="text" name="name" placeholder="e.g. Classic Oxford"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Category</label>
                                <select name="category"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                                    <option value="Casual">Casual</option>
                                    <option value="Formal">Formal</option>
                                    <option value="New Arrival">New Arrival</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Price</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-4 flex items-center text-sm text-slate-400">$</span>
                                    <input type="number" name="price" min="0" step="0.01" placeholder="0.00"
                                        class="w-full rounded-xl border border-slate-200 pl-8 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                    Sale Price
                                    <span class="ml-1 text-xs font-normal text-slate-400">(optional)</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-4 flex items-center text-sm text-slate-400">$</span>
                                    <input type="number" name="discount_price" min="0" step="0.01" placeholder="0.00"
                                        class="w-full rounded-xl border border-slate-200 pl-8 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">In Stock</label>
                                <select name="stock"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors">
                                    <option value="1">Yes — In Stock</option>
                                    <option value="0">No — Out of Stock</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Product Image</label>
                                <input type="file" name="myfile" accept="image/*"
                                    class="block w-full cursor-pointer rounded-xl border border-slate-200 text-sm text-slate-500 transition-colors
                                    file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-indigo-50
                                    file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700
                                    hover:file:bg-indigo-100 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Description</label>
                            <textarea name="description" rows="3" placeholder="Short product description..."
                                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-colors resize-none"></textarea>
                        </div>
                    </form>
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end rounded-b-2xl">
                    <button type="button" data-close
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" form="createProductForm"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Save Product
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            const content = modal.querySelector('.modal-content');
            if (!content) return;
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal(modal) {
            if (!modal) return;
            const content = modal.querySelector('.modal-content');
            if (!content) return;
            content.classList.add('scale-95', 'opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        document.querySelectorAll('[data-modal]').forEach(btn => {
            btn.addEventListener('click', () => openModal(btn.dataset.modal));
        });
        document.querySelectorAll('[data-close]').forEach(btn => {
            btn.addEventListener('click', () => closeModal(btn.closest('.modal')));
        });
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', e => { if (e.target === modal) closeModal(modal); });
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal:not(.hidden)').forEach(m => closeModal(m));
            }
        });
    </script>
@endsection
