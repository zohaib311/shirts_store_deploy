<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid grid-cols-2 gap-8 sm:grid-cols-2 md:grid-cols-4">

            <!-- Brand -->
            <div class="col-span-2 sm:col-span-2 md:col-span-1">
                <a href="{{ route('homePage') }}" wire:navigate>
                    <img class="mt-2 h-14 w-auto filter invert" src="{{ asset('images/logo/logo.png') }}" alt="ShirtStore">
                </a>
                <p class="mt-4 text-sm text-gray-400 leading-relaxed">
                    Premium quality shirts for every occasion. Style that speaks confidence.
                </p>

                <!-- Social Icons -->
                <div class="flex items-center gap-3 mt-6">
                    <a href="#" aria-label="Website"
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-800 text-gray-400 transition hover:bg-indigo-600 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
                            <path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Facebook"
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-800 text-gray-400 transition hover:bg-blue-600 hover:text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Instagram"
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-800 text-gray-400 transition hover:bg-pink-600 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Twitter / X"
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-800 text-gray-400 transition hover:bg-sky-500 hover:text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Quick Links</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('homePage') }}" wire:navigate class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">Shop</a></li>
                    <li><a href="{{ route('aboutPage') }}" wire:navigate class="hover:text-white transition">About Us</a></li>
                    <li><a href="{{ route('cartPage') }}" wire:navigate class="hover:text-white transition">Cart</a></li>
                    <li><a href="{{ route('checkoutPage') }}" wire:navigate class="hover:text-white transition">Checkout</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Categories</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">Casual Shirts</a></li>
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">Formal Shirts</a></li>
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">Printed Shirts</a></li>
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">Oversized</a></li>
                    <li><a href="{{ route('shopPage') }}" wire:navigate class="hover:text-white transition">New Arrivals</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-span-2 sm:col-span-1">
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Newsletter</h3>
                <p class="text-sm text-gray-400 mb-4 leading-relaxed">
                    Get updates on new arrivals and exclusive offers.
                </p>
                <form class="flex flex-col gap-2.5" onsubmit="return false;">
                    <input type="email" placeholder="your@email.com"
                        class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-2.5 text-sm text-white placeholder:text-gray-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="mt-12 border-t border-gray-800 pt-6 flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} ShirtStore. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xs text-gray-600">
                <a href="#" class="hover:text-gray-400 transition">Privacy Policy</a>
                <span>·</span>
                <a href="#" class="hover:text-gray-400 transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
