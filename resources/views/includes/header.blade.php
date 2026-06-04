<header class="bg-white shadow-md sticky top-0 z-50">
    @php
        $activeDesktop = 'text-indigo-600 font-semibold border-b-2 border-indigo-600 pb-1';
        $activeMobile = 'text-indigo-600 font-semibold';
        $defaultDesktop = 'text-gray-700 hover:text-indigo-600 transition';
        $defaultMobile = 'block text-gray-700 hover:text-indigo-600';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-18">

            <!-- Logo -->
            <div class="">
                <a class=" my-5 " href="{{ route('homePage') }}" wire:navigate>
                    <img class=" mt-2 w-30 h-16" src="{{ asset('images/logo/logo.png') }}" alt="">
                </a>
            </div>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('homePage') }}" wire:navigate
                    class="{{ request()->routeIs('homePage') ? $activeDesktop : $defaultDesktop }}">Home</a>

                <div class="relative" data-shop-dropdown>
                    <button type="button" data-shop-trigger
                        class="{{ request()->routeIs('shopPage', 'cartPage', 'checkoutPage') ? $activeDesktop : $defaultDesktop }} inline-flex items-center gap-1">
                        Shop
                    </button>
                    <div class="absolute left-0 top-full pt-2 z-50">
                        <div data-shop-menu
                            class="hidden w-44 rounded-xl border border-gray-200 bg-white shadow-xl origin-top-left opacity-0 -translate-y-1 scale-95 transition-all duration-200 ease-out">
                            <a href="{{ route('shopPage') }}" wire:navigate
                                class="block px-4 py-2.5 text-sm {{ request()->routeIs('shopPage') ? 'text-indigo-700 font-semibold bg-indigo-50' : 'text-gray-700 hover:bg-gray-50' }}">
                                Shop
                            </a>
                            <a href="{{ route('cartPage') }}" wire:navigate
                                class="block px-4 py-2.5 text-sm {{ request()->routeIs('cartPage') ? 'text-indigo-700 font-semibold bg-indigo-50' : 'text-gray-700 hover:bg-gray-50' }}">
                                Cart
                            </a>
                            <a href="{{ route('checkoutPage') }}" wire:navigate
                                class="block px-4 py-2.5 text-sm rounded-b-xl {{ request()->routeIs('checkoutPage') ? 'text-indigo-700 font-semibold bg-indigo-50' : 'text-gray-700 hover:bg-gray-50' }}">
                                Checkout
                            </a>
                        </div>
                    </div>
                </div>


                <a href="#" class="text-gray-700 hover:text-indigo-600 transition">Categories</a>
                <a href="{{ route('aboutPage') }}" wire:navigate
                    class="{{ request()->routeIs('aboutPage') ? $activeDesktop : $defaultDesktop }}">About</a>
                <a href="#" class="text-gray-700 hover:text-indigo-600 transition">Contact</a>
            </nav>

            <!-- Right Side -->
            <div class="hidden md:flex items-center space-x-4">

                <!-- Cart -->
                <a href="{{ route('cartPage') }}" wire:navigate class="relative text-gray-700 hover:text-indigo-600">
                    🛒
                    <span data-cart-count
                        class="absolute -top-2 -right-2 min-w-[18px] text-center bg-red-500 text-white text-xs px-1 rounded-full">
                        0
                    </span>
                </a>

                <!-- Auth Buttons -->
                @auth
                    @php
                        $dashboardRoute = auth()->user()->role === 'admin' ? route('admin') : route('customer.dashboard');
                        $dashboardActive =
                            auth()->user()->role === 'admin'
                                ? request()->routeIs('admin', 'products', 'product.*')
                                : request()->routeIs('customer.*');
                    @endphp

                    <div class="relative" data-click-dropdown>
                        <button type="button" data-dropdown-toggle aria-expanded="false"
                            class="inline-flex items-center gap-2 rounded-md bg-indigo-600 text-white px-4 py-2 font-semibold hover:bg-indigo-700 transition">
                            {{ auth()->user()->name ?? 'Account' }}
                        </button>

                        <div data-dropdown-menu
                            class="hidden absolute right-0 mt-2 w-48 rounded-xl border border-gray-200 bg-white shadow-xl">
                            <a href="{{ $dashboardRoute }}" wire:navigate
                                class="block px-4 py-2.5 text-sm {{ $dashboardActive ? 'text-indigo-700 font-semibold bg-indigo-50' : 'text-gray-700 hover:bg-gray-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('logout') }}"
                                class="block px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 rounded-b-xl">
                                Logout
                            </a>
                        </div>
                    </div>
                @else
                    <a href="{{ route('loginPage') }}" wire:navigate
                        class="{{ request()->routeIs('loginPage') ? 'text-indigo-600 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">Login</a>
                    <a href="{{ route('registerPage') }}" wire:navigate
                        class="{{ request()->routeIs('registerPage') ? 'bg-indigo-700 text-white px-4 py-2 rounded-md font-semibold' : 'bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition' }}">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Button -->
            <div class="md:hidden flex items-center gap-3">
                <a href="{{ route('cartPage') }}" wire:navigate class="relative text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span data-cart-count
                        class="absolute -top-2 -right-2 min-w-[18px] text-center bg-red-500 text-white text-[10px] px-1 rounded-full leading-4">
                        0
                    </span>
                </a>
                <button id="menu-btn"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-gray-600 hover:bg-gray-100 transition-colors focus:outline-none"
                    type="button" aria-label="Open menu" aria-expanded="false">
                    <svg id="menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 pt-4 pb-4 space-y-3">
            <a href="{{ route('homePage') }}" wire:navigate
                class="{{ request()->routeIs('homePage') ? $activeMobile : $defaultMobile }}">Home</a>
            <a href="{{ route('shopPage') }}" wire:navigate
                class="{{ request()->routeIs('shopPage') ? $activeMobile : $defaultMobile }}">Shop</a>
            <a href="{{ route('checkoutPage') }}" wire:navigate
                class="{{ request()->routeIs('checkoutPage') ? $activeMobile : $defaultMobile }}">Checkout</a>
            <a href="{{ route('cartPage') }}" wire:navigate
                class="{{ request()->routeIs('cartPage') ? $activeMobile : $defaultMobile }}">Cart</a>
            <a href="#" class="block text-gray-700 hover:text-indigo-600">Categories</a>
            <a href="{{ route('aboutPage') }}" wire:navigate
                class="{{ request()->routeIs('aboutPage') ? $activeMobile : $defaultMobile }}">About</a>
            <a href="#" class="block text-gray-700 hover:text-indigo-600">Contact</a>
            <hr>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin') }}" wire:navigate
                        class="{{ request()->routeIs('admin', 'products', 'product.*') ? 'block bg-indigo-700 text-white px-4 py-2 rounded-md text-center font-semibold' : 'block bg-indigo-600 text-white px-4 py-2 rounded-md text-center hover:bg-indigo-700' }}">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" wire:navigate
                        class="{{ request()->routeIs('customer.*') ? 'block bg-indigo-700 text-white px-4 py-2 rounded-md text-center font-semibold' : 'block bg-indigo-600 text-white px-4 py-2 rounded-md text-center hover:bg-indigo-700' }}">
                        Dashboard
                    </a>
                @endif
                <a href="{{ route('logout') }}" class="block text-red-600 hover:text-red-700 font-medium">
                    Logout
                </a>
            @else
                <a href="{{ route('loginPage') }}" wire:navigate
                    class="{{ request()->routeIs('loginPage') ? $activeMobile : $defaultMobile }}">Login</a>
                <a href="{{ route('registerPage') }}" wire:navigate
                    class="{{ request()->routeIs('registerPage') ? 'block bg-indigo-700 text-white px-4 py-2 rounded-md text-center font-semibold' : 'block bg-indigo-600 text-white px-4 py-2 rounded-md text-center hover:bg-indigo-700' }}">
                    Register
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    (() => {
        // Shared close-menu utility — safe to call any time.
        const closeMobileMenu = () => {
            const menu      = document.getElementById('mobile-menu');
            const iconOpen  = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');
            const btn       = document.getElementById('menu-btn');
            menu?.classList.add('hidden');
            iconOpen?.classList.remove('hidden');
            iconClose?.classList.add('hidden');
            btn?.setAttribute('aria-expanded', 'false');
        };

        const initMobileMenu = () => {
            const btn       = document.getElementById('menu-btn');
            const menu      = document.getElementById('mobile-menu');
            const iconOpen  = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');
            if (!btn || !menu) return;
            // Guard: header persists across Livewire SPA navigations, so only bind once.
            if (btn.dataset.menuBound) return;
            btn.dataset.menuBound = '1';

            const openMenu = () => {
                menu.classList.remove('hidden');
                iconOpen?.classList.add('hidden');
                iconClose?.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
            };

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.classList.contains('hidden') ? openMenu() : closeMobileMenu();
            });

            // Close when clicking anywhere outside the header.
            document.addEventListener('click', (e) => {
                if (!btn.closest('header')?.contains(e.target)) closeMobileMenu();
            });

            // Close on Escape key.
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeMobileMenu();
            });
        };

        const initShopHoverDropdown = () => {
            const wrappers = document.querySelectorAll('[data-shop-dropdown]');
            if (!wrappers.length) return;

            wrappers.forEach((wrapper) => {
                if (wrapper.dataset.shopBound === 'true') return;
                wrapper.dataset.shopBound = 'true';

                const menu = wrapper.querySelector('[data-shop-menu]');
                if (!menu) return;

                let closeTimer;

                const openMenu = () => {
                    clearTimeout(closeTimer);
                    menu.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        menu.classList.remove('opacity-0', '-translate-y-1', 'scale-95');
                        menu.classList.add('opacity-100', 'translate-y-0', 'scale-100');
                    });
                };

                const closeMenu = () => {
                    menu.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
                    menu.classList.add('opacity-0', '-translate-y-1', 'scale-95');
                    closeTimer = setTimeout(() => menu.classList.add('hidden'), 160);
                };

                wrapper.addEventListener('mouseenter', openMenu);
                wrapper.addEventListener('mouseleave', () => {
                    clearTimeout(closeTimer);
                    closeTimer = setTimeout(closeMenu, 120);
                });
            });
        };

        const initClickDropdowns = () => {
            const wrappers = document.querySelectorAll('[data-click-dropdown]');
            if (!wrappers.length) return;

            wrappers.forEach((wrapper) => {
                const toggle = wrapper.querySelector('[data-dropdown-toggle]');
                const menu = wrapper.querySelector('[data-dropdown-menu]');
                if (!toggle || !menu) return;

                toggle.onclick = (e) => {
                    e.stopPropagation();
                    const willOpen = menu.classList.contains('hidden');

                    document.querySelectorAll('[data-click-dropdown] [data-dropdown-menu]').forEach(
                        (item) => item
                        .classList.add('hidden'));
                    document.querySelectorAll('[data-click-dropdown] [data-dropdown-toggle]')
                        .forEach((item) => item
                            .setAttribute('aria-expanded', 'false'));

                    if (willOpen) {
                        menu.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                    }
                };
            });

            document.addEventListener('click', () => {
                document.querySelectorAll('[data-click-dropdown] [data-dropdown-menu]').forEach((
                    item) => item.classList.add(
                    'hidden'));
                document.querySelectorAll('[data-click-dropdown] [data-dropdown-toggle]').forEach((
                    item) => item.setAttribute(
                    'aria-expanded', 'false'));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                document.querySelectorAll('[data-click-dropdown] [data-dropdown-menu]').forEach((
                    item) => item.classList.add(
                    'hidden'));
                document.querySelectorAll('[data-click-dropdown] [data-dropdown-toggle]').forEach((
                    item) => item.setAttribute(
                    'aria-expanded', 'false'));
            });
        };

        document.addEventListener('DOMContentLoaded', initMobileMenu);
        document.addEventListener('DOMContentLoaded', initShopHoverDropdown);
        document.addEventListener('DOMContentLoaded', initClickDropdowns);
        // On Livewire SPA navigation: close the mobile menu first, then re-init dropdowns.
        document.addEventListener('livewire:navigated', closeMobileMenu);
        document.addEventListener('livewire:navigated', initMobileMenu);
        document.addEventListener('livewire:navigated', initShopHoverDropdown);
        document.addEventListener('livewire:navigated', initClickDropdowns);
    })();
</script>
