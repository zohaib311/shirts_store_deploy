<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('title')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-slate-50 antialiased">

    <div class="flex h-screen overflow-hidden">

        {{-- ── Sidebar ── --}}
        {{--
            KEY CLASSES:
            - Always `fixed` so it sits above content on mobile AND can collapse on desktop
            - `transition-[transform,width]` so both the slide (mobile) and collapse (desktop) animate
            - Default: translate-x-0 + w-64 = visible; on mobile JS adds -translate-x-full to close it
        --}}
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-shrink-0 flex-col bg-slate-950
                   overflow-hidden transition-[transform,width] duration-300 ease-in-out will-change-transform">

            {{-- Brand --}}
            <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-600 shadow-lg shadow-indigo-900/50">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 3H18.5L21 7l-3 1.5V20a1 1 0 01-1 1H7a1 1 0 01-1-1V8.5L3 7l2.5-4z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-base font-bold text-white">ShirtStore</p>
                    <p class="text-xs text-slate-500">Admin Panel</p>
                </div>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">
                <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-600">Main Menu</p>

                <a href="{{ route('admin') }}" wire:navigate
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors
                    {{ request()->routeIs('admin') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('products') }}" wire:navigate
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors
                    {{ request()->routeIs('products') || request()->routeIs('product.edit') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Products
                </a>

                <a href="{{ route('product.manageOrders') }}" wire:navigate
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors
                    {{ request()->routeIs('product.manageOrders') || request()->routeIs('product.orderDetails') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Orders
                </a>

                <a href="#"
                    class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 opacity-60">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Users
                    <span class="ml-auto rounded-full bg-slate-800 px-2 py-0.5 text-[10px] font-semibold text-slate-500">Soon</span>
                </a>
            </nav>

            {{-- User + Sign Out --}}
            <div class="border-t border-white/10 p-3 space-y-1">
                <div class="flex items-center gap-3 rounded-xl px-3 py-2.5">
                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                </div>

                <a href="{{ route('logout') }}" wire:navigate
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-400 transition-colors hover:bg-rose-500/10 hover:text-rose-300">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sign Out
                </a>
            </div>
        </aside>

        {{-- Mobile overlay — always present, hidden by default, shown over content when sidebar open on mobile --}}
        <div id="sidebar-overlay"
            class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">
        </div>

        {{-- ── Main wrapper — pushed right by sidebar width on desktop ── --}}
        <div id="main-content" class="flex flex-1 flex-col overflow-hidden transition-[margin] duration-300 ease-in-out"
            style="margin-left: 256px;">

            {{-- Topbar --}}
            <header class="flex h-16 flex-shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 md:px-6">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900"
                        aria-label="Toggle sidebar">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="hidden items-center gap-2 sm:flex">
                        <span class="text-sm text-slate-400">Admin</span>
                        <svg class="h-3 w-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-sm font-semibold text-slate-800" id="page-title">Panel</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('homePage') }}" wire:navigate
                        class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        View Store
                    </a>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>

        </div>
    </div>

    @yield('scripts')
    @livewireScripts

    <script>
    (() => {
        // ── Breakpoint ──────────────────────────────────────────────────────────
        const BREAKPOINT = 768; // px — same as Tailwind md:

        // ── State ───────────────────────────────────────────────────────────────
        // Single source of truth: is the sidebar currently open?
        let sidebarOpen = window.innerWidth >= BREAKPOINT;

        // ── DOM refs ────────────────────────────────────────────────────────────
        const getSidebar  = () => document.getElementById('sidebar');
        const getOverlay  = () => document.getElementById('sidebar-overlay');
        const getMain     = () => document.getElementById('main-content');
        const getToggleBtn = () => document.getElementById('sidebar-toggle');

        // ── Core: apply a known state ───────────────────────────────────────────
        const applyState = (open, skipTransition = false) => {
            const sidebar = getSidebar();
            const overlay = getOverlay();
            const main    = getMain();
            if (!sidebar || !overlay || !main) return;

            const mobile = window.innerWidth < BREAKPOINT;
            sidebarOpen = open;

            if (skipTransition) {
                sidebar.style.transitionDuration = '0ms';
                main.style.transitionDuration    = '0ms';
            }

            if (mobile) {
                // ── Mobile: slide sidebar over content ──────────────────────────
                // Always keep sidebar at full width; only transform changes.
                sidebar.style.width = '256px';
                sidebar.style.transform = open ? 'translateX(0)' : 'translateX(-100%)';

                // Main content always takes full width on mobile.
                main.style.marginLeft = '0px';

                // Overlay: fade in/out.
                if (open) {
                    overlay.style.opacity = '1';
                    overlay.style.pointerEvents = 'auto';
                } else {
                    overlay.style.opacity = '0';
                    overlay.style.pointerEvents = 'none';
                }
            } else {
                // ── Desktop: push/collapse sidebar inline ───────────────────────
                sidebar.style.transform = 'translateX(0)'; // never off-screen
                sidebar.style.width     = open ? '256px' : '0px';
                main.style.marginLeft   = open ? '256px' : '0px';

                // Always hide overlay on desktop.
                overlay.style.opacity = '0';
                overlay.style.pointerEvents = 'none';
            }

            if (skipTransition) {
                // Re-enable transition after paint.
                requestAnimationFrame(() => {
                    sidebar.style.transitionDuration = '';
                    main.style.transitionDuration    = '';
                });
            }
        };

        // ── Toggle ──────────────────────────────────────────────────────────────
        window.toggleSidebar = () => applyState(!sidebarOpen);

        // ── Resize: reset to default for the new breakpoint ─────────────────────
        let lastMobile = window.innerWidth < BREAKPOINT;
        window.addEventListener('resize', () => {
            const nowMobile = window.innerWidth < BREAKPOINT;
            if (nowMobile === lastMobile) return; // breakpoint not crossed, ignore
            lastMobile = nowMobile;
            // Skip animation when breakpoint changes (instant layout reset).
            applyState(!nowMobile, true); // desktop default: open; mobile default: closed
        });

        // ── Overlay click closes sidebar on mobile ──────────────────────────────
        // Guard: overlay lives in the persistent layout — only bind once.
        const bindOverlay = () => {
            const overlay = getOverlay();
            if (!overlay || overlay.dataset.sidebarBound) return;
            overlay.dataset.sidebarBound = '1';
            overlay.addEventListener('click', () => applyState(false));
        };

        // ── Toggle button ────────────────────────────────────────────────────────
        // Guard: button lives in the persistent layout — only bind once.
        const bindToggleBtn = () => {
            const btn = getToggleBtn();
            if (!btn || btn.dataset.sidebarBound) return;
            btn.dataset.sidebarBound = '1';
            btn.addEventListener('click', () => applyState(!sidebarOpen));
        };

        // ── Init ─────────────────────────────────────────────────────────────────
        const init = () => {
            // Reset state to match current viewport (skip animation on first paint).
            sidebarOpen = window.innerWidth >= BREAKPOINT;
            applyState(sidebarOpen, true);
            bindOverlay();
            bindToggleBtn();
        };

        document.addEventListener('DOMContentLoaded', init);
        // Livewire SPA navigation: re-init but keep sidebar state.
        document.addEventListener('livewire:navigated', () => {
            bindOverlay();
            bindToggleBtn();
            // Re-apply current state without animation.
            applyState(sidebarOpen, true);
        });
    })();
    </script>

</body>

</html>
