<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') &middot; Mebel Maaff</title>
    <meta name="description" content="Panel administrasi Mebel Maaff">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="font-body text-on-surface antialiased bg-surface-dim/40">

<div class="min-h-screen flex">

    {{-- ================================================================ --}}
    {{-- SIDEBAR — dark wood panel                                       --}}
    {{-- ================================================================ --}}
    <aside id="sidebar"
           class="sidebar-wood flex flex-col
                  fixed md:sticky top-0 left-0 w-[264px] h-screen z-40
                  -translate-x-full md:translate-x-0
                  transition-all duration-[280ms] cubic-bezier(0.32, 0.72, 0, 1)
                  shadow-2xl md:shadow-none sidebar-scroll">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-5 h-16 border-b border-white/[0.06] shrink-0">
            <div class="w-9 h-9 rounded-lg bg-secondary/70 flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px] text-white icon-fill">carpenter</span>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-[15px] font-semibold text-white/90 tracking-tight leading-none block">
                    Mebel Maaff
                </a>
                <p class="text-[11px] text-white/30 tracking-wider mt-0.5">Panel Workshop</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-item-active' : '' }}">
                <span class="material-symbols-outlined nav-icon text-[20px] text-sidebar-text-dim">dashboard</span>
                Dashboard
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="nav-item {{ request()->routeIs('admin.orders.*') ? 'nav-item-active' : '' }}">
                <span class="material-symbols-outlined nav-icon text-[20px] text-sidebar-text-dim">orders</span>
                Pesanan
                @php $pendingCount = \App\Models\Order::where('status', 'pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-secondary/70 text-white text-[11px] font-bold rounded-full px-2 py-0.5 min-w-[20px] text-center leading-none">{{ $pendingCount > 99 ? '99+' : $pendingCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.pricing.index') }}"
               class="nav-item {{ request()->routeIs('admin.pricing.*') ? 'nav-item-active' : '' }}">
                <span class="material-symbols-outlined nav-icon text-[20px] text-sidebar-text-dim">price_change</span>
                Pengaturan Harga
            </a>

            <a href="{{ route('admin.shipping.index') }}"
               class="nav-item {{ request()->routeIs('admin.shipping.*') ? 'nav-item-active' : '' }}">
                <span class="material-symbols-outlined nav-icon text-[20px] text-sidebar-text-dim">local_shipping</span>
                Ongkos Kirim
            </a>
        </nav>

        {{-- User --}}
        <div class="border-t border-white/[0.06] px-4 py-3">
            <div class="flex items-center gap-3 px-1">
                <div class="w-8 h-8 rounded-full bg-sidebar-hover text-white/70 flex items-center justify-center text-[13px] font-semibold shrink-0 border border-white/10">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] text-white/80 truncate font-medium">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-white/35 truncate">Keluar</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Sidebar overlay (mobile) --}}
    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/50 z-30 opacity-0 pointer-events-none transition-all duration-300 md:hidden"
         onclick="toggleSidebar()"></div>

    {{-- ================================================================ --}}
    {{-- MAIN                                                             --}}
    {{-- ================================================================ --}}
    <div class="flex-1 flex flex-col min-h-screen">

        {{-- Topbar --}}
        <header class="sticky top-0 z-20 bg-surface/85 backdrop-blur-lg border-b border-outline-variant/30">
            <div class="flex items-center justify-between h-14 px-4 md:px-6">

                {{-- Left --}}
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()"
                            class="md:hidden -ml-1 w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors"
                            aria-label="Buka menu navigasi">
                        <span class="material-symbols-outlined text-[20px]">menu</span>
                    </button>
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-[13px] text-on-surface-variant">
                        @hasSection('breadcrumbs')
                            @yield('breadcrumbs')
                        @else
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-secondary">@yield('icon', 'dashboard')</span>
                                <span class="text-on-surface font-medium">@yield('title', 'Dashboard')</span>
                            </span>
                        @endif
                    </nav>
                </div>

                {{-- Right --}}
                <div class="flex items-center gap-1">
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[13px] text-on-surface-variant hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                        Situs
                    </a>

                    {{-- User menu --}}
                    <div x-data="{ open: false }" @click.away="open = false" class="relative">
                        <button @click="open = !open"
                                class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-surface-container transition-colors"
                                aria-haspopup="true" :aria-expanded="open">
                            <div class="w-7 h-7 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[12px] font-semibold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="hidden sm:inline text-[13px] text-on-surface font-medium">{{ auth()->user()->name }}</span>
                            <span class="material-symbols-outlined text-[16px] text-on-surface-variant">expand_more</span>
                        </button>
                        <div x-show="open"
                             x-cloak
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-52 bg-card-bg border border-card-border rounded-xl shadow-xl z-50 py-1 overflow-hidden">
                            <div class="px-4 py-2.5 border-b border-card-border">
                                <p class="text-[13px] text-on-surface font-medium">{{ auth()->user()->name }}</p>
                                <p class="text-[12px] text-on-surface-variant">{{ auth()->user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2.5 text-[14px] text-on-surface-variant hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 px-4 md:px-6 py-6 max-w-[1440px] w-full admin-content">
            {{-- Flash --}}
            @if (session('success'))
                <div class="flex items-center gap-3 px-4 py-3 mb-6 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[14px]" role="alert">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span class="flex-1">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="p-1 hover:opacity-70 transition-opacity" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center gap-3 px-4 py-3 mb-6 rounded-lg bg-red-50 text-red-800 border border-red-200 text-[14px]" role="alert">
                    <span class="material-symbols-outlined text-[20px]">error</span>
                    <span class="flex-1">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="p-1 hover:opacity-70 transition-opacity" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="px-6 py-3 border-t border-card-border text-[12px] text-on-surface-variant/50 text-center">
            &copy; {{ date('Y') }} Mebel Maaff &middot; Panel Workshop
        </footer>
    </div>
</div>

<style>[x-cloak] { display: none !important; }</style>
@stack('scripts')
</body>
</html>
