<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mebel Maaff - Furnitur Kustom')</title>
    <meta name="description" content="@yield('meta_description', 'Platform furnitur kustom direct-to-consumer. Buatan sesuai pesanan yang memadukan keahlian tradisional dengan efisiensi digital modern.')">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=Libre+Caslon+Text:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-background text-on-background font-body text-body-md antialiased selection:bg-secondary selection:text-white min-h-screen flex flex-col">

    {{-- Skip to content --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-primary focus:text-on-primary focus:px-6 focus:py-3 focus:rounded focus:font-label-md focus:outline-none focus:ring-2 focus:ring-secondary">
        Langsung ke konten utama
    </a>

    {{-- █████████████████████████████████████████████████████████████████ --}}
    {{-- TOPNAV DESKTOP --}}
    {{-- █████████████████████████████████████████████████████████████████ --}}
    <header id="navbar"
            class="bg-background/80 backdrop-blur-0 sticky top-0 z-50 hidden md:block transition-all duration-300"
            data-scroll-nav>
        <div class="flex justify-between items-center w-full max-w-[1280px] mx-auto px-margin-desktop h-24 transition-all duration-300">
            {{-- Logo --}}
            <a href="{{ route('home') }}" id="admin-tap-target" class="font-display text-display-lg text-primary tracking-tight shrink-0">Mebel Maaff</a>

            {{-- Nav links --}}
            <nav class="flex items-center gap-lg" aria-label="Navigasi utama">
                <a href="{{ route('home') }}"
                   class="relative font-body text-body-md {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} transition-colors duration-300 group">
                    Beranda
                    @if(request()->routeIs('home'))
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-secondary rounded-full"></span>
                    @else
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-secondary rounded-full group-hover:w-full transition-all duration-300"></span>
                    @endif
                </a>
                <a href="{{ route('portfolio') }}"
                   class="relative font-body text-body-md {{ request()->routeIs('portfolio') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} transition-colors duration-300 group">
                    Portofolio
                    @if(request()->routeIs('portfolio'))
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-secondary rounded-full"></span>
                    @else
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-secondary rounded-full group-hover:w-full transition-all duration-300"></span>
                    @endif
                </a>
                <a href="{{ route('configurator') }}"
                   class="relative font-body text-body-md {{ request()->routeIs('configurator') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} transition-colors duration-300 group">
                    Konfigurator
                    @if(request()->routeIs('configurator'))
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-secondary rounded-full"></span>
                    @else
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-secondary rounded-full group-hover:w-full transition-all duration-300"></span>
                    @endif
                </a>
                <a href="{{ route('tracking') }}"
                   class="relative font-body text-body-md {{ request()->routeIs('tracking') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} transition-colors duration-300 group">
                    Lacak Pesanan
                    @if(request()->routeIs('tracking'))
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-secondary rounded-full"></span>
                    @else
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-secondary rounded-full group-hover:w-full transition-all duration-300"></span>
                    @endif
                </a>
                <a href="{{ route('about') }}"
                   class="relative font-body text-body-md {{ request()->routeIs('about') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} transition-colors duration-300 group">
                    Tentang
                    @if(request()->routeIs('about'))
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-secondary rounded-full"></span>
                    @else
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-secondary rounded-full group-hover:w-full transition-all duration-300"></span>
                    @endif
                </a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('configurator') }}"
                   class="bg-secondary text-on-secondary px-6 py-3 rounded font-label-md flex items-center gap-2 hover:opacity-90 transition-all duration-300 btn-press shadow-[0px_4px_20px_rgba(144,76,46,0.2)]">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    Konsultasi
                </a>
            </div>
        </div>
    </header>

    {{-- █████████████████████████████████████████████████████████████████ --}}
    {{-- MOBILE HEADER --}}
    {{-- █████████████████████████████████████████████████████████████████ --}}
    <header class="md:hidden sticky top-0 z-50 bg-background/90 backdrop-blur-md">
        <div class="flex items-center justify-between px-margin-mobile h-16">
            <a href="{{ route('home') }}" id="admin-tap-target-mobile" class="font-display text-headline-sm text-primary">Mebel Maaff</a>
            <div class="flex items-center gap-2">
                <button id="mobile-menu-toggle" class="p-2 text-on-surface-variant hover:text-secondary transition-colors rounded-lg" aria-label="Buka menu" aria-expanded="false">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile menu drawer --}}
        <div id="mobile-menu" class="hidden absolute top-16 left-0 w-full bg-surface border-b border-outline-variant shadow-xl animate-scale-in">
            <nav class="flex flex-col py-2" aria-label="Navigasi mobile">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md {{ request()->routeIs('home') ? 'text-primary bg-surface-container font-bold' : 'text-on-surface-variant' }} transition-colors">
                    <span class="material-symbols-outlined">gallery_thumbnail</span>
                    Beranda
                </a>
                <a href="{{ route('portfolio') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md {{ request()->routeIs('portfolio') ? 'text-primary bg-surface-container font-bold' : 'text-on-surface-variant' }} transition-colors">
                    <span class="material-symbols-outlined">grid_view</span>
                    Portofolio
                </a>
                <a href="{{ route('configurator') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md {{ request()->routeIs('configurator') ? 'text-primary bg-surface-container font-bold' : 'text-on-surface-variant' }} transition-colors">
                    <span class="material-symbols-outlined">tune</span>
                    Konfigurator
                </a>
                <a href="{{ route('tracking') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md {{ request()->routeIs('tracking') ? 'text-primary bg-surface-container font-bold' : 'text-on-surface-variant' }} transition-colors">
                    <span class="material-symbols-outlined">local_shipping</span>
                    Lacak Pesanan
                </a>
                <a href="{{ route('about') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md {{ request()->routeIs('about') ? 'text-primary bg-surface-container font-bold' : 'text-on-surface-variant' }} transition-colors">
                    <span class="material-symbols-outlined">info</span>
                    Tentang
                </a>
                <hr class="border-outline-variant/50 mx-margin-mobile my-2">
                <a href="{{ route('configurator') }}" class="flex items-center gap-3 px-margin-mobile py-4 font-body text-body-md text-secondary font-bold transition-colors">
                    <span class="material-symbols-outlined">chat</span>
                    Konsultasi WhatsApp
                </a>
            </nav>
        </div>
    </header>

    {{-- █████████████████████████████████████████████████████████████████ --}}
    {{-- MAIN CONTENT --}}
    {{-- █████████████████████████████████████████████████████████████████ --}}
    <main id="main-content" class="flex-grow pb-24 md:pb-0">
        @yield('content')
    </main>

    {{-- █████████████████████████████████████████████████████████████████ --}}
    {{-- FOOTER --}}
    {{-- █████████████████████████████████████████████████████████████████ --}}
    @php $waNumber = config('app.wa_number', '6281234567890'); @endphp
    <footer class="bg-surface-container mt-xl">
        {{-- Divider --}}
        <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop">
            <hr class="border-outline-variant/30">
        </div>

        {{-- Main area --}}
        <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-12 md:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.2fr] gap-10 lg:gap-14">

                {{-- Brand --}}
                <div class="sm:col-span-2 lg:col-span-1">
                    <a href="{{ route('home') }}" class="font-display text-display-lg-mobile md:text-display-lg text-primary tracking-tight leading-none">
                        Mebel Maaff
                    </a>
                    <p class="mt-4 font-body text-body-md leading-relaxed text-on-surface-variant/70 text-pretty">
                        Furnitur kustom dari Jepara. Keahlian turun-temurun, transparansi penuh, dan hasil yang bisa Anda percaya.
                    </p>
                </div>

                {{-- Navigasi --}}
                <div>
                    <p class="font-label-sm text-[11px] uppercase tracking-[0.12em] text-secondary font-semibold mb-5">Navigasi</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Beranda</a></li>
                        <li><a href="{{ route('portfolio') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Portofolio</a></li>
                        <li><a href="{{ route('configurator') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Konfigurator</a></li>
                        <li><a href="{{ route('about') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Tentang Kami</a></li>
                    </ul>
                </div>

                {{-- Layanan --}}
                <div>
                    <p class="font-label-sm text-[11px] uppercase tracking-[0.12em] text-secondary font-semibold mb-5">Layanan</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('tracking') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Lacak Pesanan</a></li>
                        <li><a href="{{ route('configurator') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Buat Pesanan</a></li>
                        <li><a href="{{ route('testimonials') }}" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Testimoni</a></li>
                        <li><a href="#" class="font-body text-body-sm text-on-surface-variant/65 hover:text-secondary transition-colors duration-200">Garansi & Retur</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <p class="font-label-sm text-[11px] uppercase tracking-[0.12em] text-secondary font-semibold mb-5">Kontak</p>
                    <ul class="space-y-4">
                        <li>
                            <a href="tel:+6281234567890" class="group flex items-start gap-3">
                                <span class="w-4 shrink-0 mt-0.5 text-on-surface-variant/40">
                                    <span class="material-symbols-outlined text-[16px]">call</span>
                                </span>
                                <span class="font-body text-body-sm text-on-surface-variant/65 group-hover:text-secondary transition-colors duration-200">+62 812 3456 7890</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:hello@mebelmaaff.com" class="group flex items-start gap-3">
                                <span class="w-4 shrink-0 mt-0.5 text-on-surface-variant/40">
                                    <span class="material-symbols-outlined text-[16px]">mail</span>
                                </span>
                                <span class="font-body text-body-sm text-on-surface-variant/65 group-hover:text-secondary transition-colors duration-200">hello@mebelmaaff.com</span>
                            </a>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-4 shrink-0 mt-0.5 text-on-surface-variant/40">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                            </span>
                            <span class="font-body text-body-sm text-on-surface-variant/65">Dekat RT 1 B, Bantrung, Kec. Batealit, Kabupaten Jepara, Jawa Tengah 59461</span>
                        </li>
                    </ul>
                    <a href="https://wa.me/{{ $waNumber }}"
                       class="mt-6 inline-flex items-center gap-2 bg-secondary text-on-secondary text-body-sm font-semibold px-4 py-2.5 rounded-lg btn-press hover:opacity-90 transition-all duration-300 shadow-[0_4px_16px_rgba(144,76,46,0.18)]"
                       target="_blank" rel="noopener">
                        <span class="material-symbols-outlined text-[16px]">chat</span>
                        Konsultasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-outline-variant/25">
            <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-body text-body-sm text-on-surface-variant/50">
                    &copy; {{ date('Y') }} Mebel Maaff
                </p>
                <div class="flex items-center gap-4">
                    <span class="font-body text-[11px] text-on-surface-variant/35">Pembayaran</span>
                    <span class="w-9 h-5.5 rounded bg-on-surface-variant/8 flex items-center justify-center text-[8px] font-bold font-body text-on-surface-variant/50 tracking-wider">BCA</span>
                    <span class="w-9 h-5.5 rounded bg-on-surface-variant/8 flex items-center justify-center text-[8px] font-bold font-body text-on-surface-variant/50 tracking-wider">BNI</span>
                    <span class="w-10 h-5.5 rounded bg-on-surface-variant/8 flex items-center justify-center text-[8px] font-bold font-body text-on-surface-variant/50 tracking-wider">MANDIRI</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- █████████████████████████████████████████████████████████████████ --}}
    {{-- BOTTOM NAV MOBILE --}}
    {{-- █████████████████████████████████████████████████████████████████ --}}
    <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-2 py-1 bg-surface shadow-lg rounded-t-xl border-t border-outline-variant safe-area-bottom">
        <a href="{{ route('home') }}"
           class="flex flex-col items-center justify-center py-2 px-3 {{ request()->routeIs('home') ? 'text-secondary' : 'text-on-surface-variant' }} transition-colors duration-200">
            <span class="material-symbols-outlined {{ request()->routeIs('home') ? 'icon-fill' : '' }}">gallery_thumbnail</span>
            <span class="font-label-sm text-label-sm mt-0.5">Beranda</span>
        </a>
        <a href="{{ route('configurator') }}"
           class="flex flex-col items-center justify-center py-2 px-3 {{ request()->routeIs('configurator') ? 'text-secondary' : 'text-on-surface-variant' }} transition-colors duration-200">
            <span class="material-symbols-outlined {{ request()->routeIs('configurator') ? 'icon-fill' : '' }}">tune</span>
            <span class="font-label-sm text-label-sm mt-0.5">Buat</span>
        </a>
        <a href="{{ route('tracking') }}"
           class="flex flex-col items-center justify-center py-2 px-3 {{ request()->routeIs('tracking') ? 'text-secondary' : 'text-on-surface-variant' }} transition-colors duration-200">
            <span class="material-symbols-outlined {{ request()->routeIs('tracking') ? 'icon-fill' : '' }}">local_shipping</span>
            <span class="font-label-sm text-label-sm mt-0.5">Lacak</span>
        </a>
        <a href="{{ route('portfolio') }}"
           class="flex flex-col items-center justify-center py-2 px-3 {{ request()->routeIs('portfolio') ? 'text-secondary' : 'text-on-surface-variant' }} transition-colors duration-200">
            <span class="material-symbols-outlined {{ request()->routeIs('portfolio') ? 'icon-fill' : '' }}">grid_view</span>
            <span class="font-label-sm text-label-sm mt-0.5">Karya</span>
        </a>
        <a href="https://wa.me/6281234567890"
           class="flex flex-col items-center justify-center py-2 px-3 text-on-surface-variant transition-colors duration-200"
           target="_blank" rel="noopener">
            <span class="material-symbols-outlined">chat</span>
            <span class="font-label-sm text-label-sm mt-0.5">Chat</span>
        </a>
    </nav>

    @stack('scripts')

    {{-- Admin easter egg: double-click logo dalam 1 detik -> /admin/login --}}
    <script>
    (function() {
        var timer;
        document.addEventListener('click', function(e) {
            var target = e.target.closest('#admin-tap-target, #admin-tap-target-mobile');
            if (!target) return;
            if (timer) {
                clearTimeout(timer);
                timer = null;
                window.location.href = '/admin/login';
                e.preventDefault();
            } else {
                e.preventDefault();
                timer = setTimeout(function() {
                    timer = null;
                    window.location.href = target.getAttribute('href');
                }, 600);
            }
        });
    })();
    </script>
    </script>
</body>
</html>
