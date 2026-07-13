@extends('layouts.app')

@section('title', 'Portofolio - Mebel Maaff')

@section('content')

{{-- Cinematic Morphing (View Transitions API) --}}
<style>
    ::view-transition-old(hero-image),
    ::view-transition-new(hero-image) {
        animation-duration: 0.7s;
        animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
    }
    ::view-transition-old(hero-title),
    ::view-transition-new(hero-title) {
        animation-duration: 0.6s;
        animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
    }

    .portfolio-item.vt-active .vt-img {
        view-transition-name: hero-image;
    }
    .portfolio-item.vt-active .vt-title {
        view-transition-name: hero-title;
    }

    #modal-img {
        view-transition-name: hero-image;
    }
    #modal-title {
        view-transition-name: hero-title;
    }
</style>

{{-- Cinematic Hero --}}
<section class="relative min-h-[70vh] flex flex-col justify-end px-6 md:px-16 pb-24 max-w-[1920px] mx-auto pt-32">
    <div class="absolute inset-0 bg-gradient-to-b from-background via-transparent to-background opacity-80 pointer-events-none z-0"></div>

    <div class="relative z-10 w-full">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-[1px] w-12 bg-secondary"></div>
            <span class="font-label-sm text-secondary uppercase tracking-[0.2em] text-xs">The Collection 2026</span>
        </div>

        <h1 class="font-display text-[5rem] md:text-[10rem] leading-[0.85] tracking-tighter text-on-background mb-8 uppercase" style="text-shadow: 0 10px 40px rgba(0,0,0,0.05);">
            Portofolio
        </h1>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 border-t border-outline-variant/30 pt-8">
            <p class="font-body text-xl md:text-2xl text-on-surface-variant max-w-2xl font-light leading-relaxed">
                Setiap karya adalah dedikasi terhadap sambungan kayu abadi dan material premium. Sebuah harmoni antara fungsi dan estetika absolut.
            </p>

            {{-- Hardware-accelerated minimal filter --}}
            <div class="flex flex-wrap gap-4" id="portfolio-filters">
                <button data-filter="all" class="filter-btn text-secondary border-b border-secondary pb-1 font-label-sm uppercase tracking-widest text-xs transition-colors hover:text-secondary">Semua</button>
                <button data-filter="cabinet" class="filter-btn text-on-surface-variant/60 pb-1 font-label-sm uppercase tracking-widest text-xs transition-colors hover:text-secondary">Lemari</button>
                <button data-filter="door" class="filter-btn text-on-surface-variant/60 pb-1 font-label-sm uppercase tracking-widest text-xs transition-colors hover:text-secondary">Pintu</button>
                <button data-filter="table" class="filter-btn text-on-surface-variant/60 pb-1 font-label-sm uppercase tracking-widest text-xs transition-colors hover:text-secondary">Meja</button>
                <button data-filter="chair" class="filter-btn text-on-surface-variant/60 pb-1 font-label-sm uppercase tracking-widest text-xs transition-colors hover:text-secondary">Kursi</button>
            </div>
        </div>
    </div>
</section>

{{-- Asymmetric Masonry Gallery --}}
<section class="px-6 md:px-16 pb-32 max-w-[1920px] mx-auto">
    @if(isset($products) && $products->isNotEmpty())
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6" id="portfolio-masonry">
            @foreach($products as $product)
                @php
                    $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                    $imgUrl = is_array($images) && count($images) > 0 ? $images[0] : 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80';
                    $aspectRatio = $loop->index % 3 === 0 ? 'aspect-square' : ($loop->index % 2 === 0 ? 'aspect-[3/4]' : 'aspect-[4/3]');
                @endphp
                <div class="portfolio-item break-inside-avoid group cursor-pointer relative overflow-hidden bg-surface-container rounded-xl"
                     data-category="{{ strtolower($product->category) }}"
                     onclick="openCinematicModal(this)"
                     data-name="{{ $product->name_id ?? $product->name }}"
                     data-desc="{{ str_replace(["\r\n", "\r", "\n"], ' ', $product->description_id ?? $product->description ?? '') }}"
                     data-img="{{ $imgUrl }}"
                     data-price="{{ number_format($product->base_price, 0, ',', '.') }}"
                     data-cat="{{ $product->category }}">

                    <div class="{{ $aspectRatio }} w-full relative overflow-hidden">
                        <img src="{{ $imgUrl }}" alt="{{ $product->name_id ?? $product->name }}" class="vt-img w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105 filter brightness-95 group-hover:brightness-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <div class="absolute inset-x-0 bottom-0 p-8 translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 ease-out flex flex-col justify-end">
                            <span class="text-white/80 text-xs font-label-sm uppercase tracking-widest mb-2 block">{{ $product->category }}</span>
                            <h3 class="vt-title text-white font-display text-3xl leading-none mb-2">{{ $product->name_id ?? $product->name }}</h3>
                            <span class="text-white/60 font-body text-sm">Mulai Rp {{ number_format($product->base_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="no-results" class="hidden py-32 text-center border-t border-outline-variant/30 mt-12">
            <h2 class="font-display text-4xl text-on-surface-variant/40">Tidak ada karya di kategori ini.</h2>
        </div>
    @else
        <div class="py-32 text-center border-t border-outline-variant/30 mt-12">
            <h2 class="font-display text-4xl text-on-surface-variant/40 mb-6">Portofolio masih kosong.</h2>
            <a href="/configurator" class="inline-block border border-secondary text-secondary px-8 py-4 uppercase text-xs tracking-widest hover:bg-secondary hover:text-white transition-colors">Buat Pesanan Kustom</a>
        </div>
    @endif
</section>

{{-- Full-Screen Cinematic Overlay --}}
<div id="cinematic-modal" class="fixed inset-0 z-[100] bg-background hidden opacity-0 transition-opacity duration-700 ease-in-out flex flex-col lg:flex-row">

    <button onclick="closeCinematicModal()" class="absolute top-8 right-8 z-[110] text-on-background/50 hover:text-on-background transition-colors bg-surface/50 backdrop-blur-sm p-2 rounded-full">
        <span class="material-symbols-outlined text-3xl font-light">close</span>
    </button>

    <div class="w-full lg:w-[65%] h-[50vh] lg:h-screen relative overflow-hidden bg-surface-container flex items-center justify-center">
        <img id="modal-img" src="" alt="" class="w-full h-full object-cover opacity-90 scale-105 transition-transform duration-1000 ease-out origin-center">
        <div class="absolute inset-0 bg-gradient-to-t from-background lg:bg-gradient-to-r lg:from-transparent lg:to-background via-transparent opacity-100"></div>
    </div>

    <div class="w-full lg:w-[35%] h-[50vh] lg:h-screen relative z-10 overflow-y-auto bg-background">
        <div class="min-h-full flex items-center p-8 lg:p-16">
            <div class="w-full transform translate-y-8 opacity-0 transition-all duration-700 delay-300 ease-out" id="modal-content-wrapper">
                <span id="modal-cat" class="text-secondary text-xs font-label-sm uppercase tracking-[0.2em] mb-4 block"></span>
                <h2 id="modal-title" class="font-display text-4xl lg:text-6xl text-on-background leading-none mb-6 break-words hyphens-auto"></h2>

                <p id="modal-desc" class="font-body text-on-surface-variant text-lg leading-relaxed font-light mb-12"></p>

                <div class="border-t border-outline-variant/30 pt-8 mb-12">
                    <p class="text-on-surface-variant/60 text-xs uppercase tracking-widest mb-2">Estimasi Harga Mulai</p>
                    <p id="modal-price" class="font-display text-3xl text-secondary"></p>
                </div>

                <a id="modal-cta" href="/configurator" class="inline-flex w-full items-center justify-center gap-3 bg-secondary text-white px-8 py-5 font-label-sm uppercase tracking-widest text-sm hover:bg-primary transition-colors duration-500 rounded">
                    Kustomisasi Sekarang
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Simplified Hardware-Accelerated Filtering
    document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.portfolio-item');
        const noResults = document.getElementById('no-results');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter.toLowerCase();

                // Update active state
                buttons.forEach(b => {
                    b.classList.remove('text-secondary', 'border-b', 'border-secondary');
                    b.classList.add('text-on-surface-variant/60');
                });
                btn.classList.add('text-secondary', 'border-b', 'border-secondary');
                btn.classList.remove('text-on-surface-variant/60');

                let visibleCount = 0;

                // Hardware accelerated opacity/transform
                items.forEach(item => {
                    const cat = item.dataset.category ? item.dataset.category.toLowerCase() : '';
                    if (filter === 'all' || cat.includes(filter)) {
                        item.style.display = 'block';
                        // Force reflow
                        void item.offsetWidth;
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                        visibleCount++;
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            if(item.style.opacity === '0') item.style.display = 'none';
                        }, 300);
                    }
                });

                if (noResults) {
                    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });

        // Initial setup for transitions
        items.forEach(item => {
            item.style.transition = 'opacity 300ms ease, transform 300ms ease';
        });
    });

    // Cinematic Modal Logic
    const modal = document.getElementById('cinematic-modal');
    const modalImg = document.getElementById('modal-img');
    const wrapper = document.getElementById('modal-content-wrapper');

    window.openCinematicModal = (el) => {
        // Fallback or VT logic
        if (!document.startViewTransition) {
            _openModal(el);
            return;
        }

        // Add class to currently clicked item to set specific vt names
        document.querySelectorAll('.portfolio-item').forEach(i => i.classList.remove('vt-active'));
        el.classList.add('vt-active');

        document.startViewTransition(() => {
            _openModal(el);
        });
    };

    const _openModal = (el) => {
        document.body.style.overflow = 'hidden';

        // Populate
        document.getElementById('modal-title').textContent = el.dataset.name;
        document.getElementById('modal-desc').textContent = el.dataset.desc;
        document.getElementById('modal-cat').textContent = el.dataset.cat;
        document.getElementById('modal-price').textContent = 'Rp ' + el.dataset.price;
        modalImg.src = el.dataset.img;

        // Link config
        const cat = el.dataset.cat ? el.dataset.cat.toLowerCase() : '';
        document.getElementById('modal-cta').href = `/configurator?type=${cat}`;

        // Show
        modal.classList.remove('hidden');
        // Force reflow
        void modal.offsetWidth;

        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');

        // Animate internals
        setTimeout(() => {
            modalImg.style.transform = 'scale(1)';
            wrapper.classList.remove('translate-y-8', 'opacity-0');
        }, 100);
    };

    window.closeCinematicModal = () => {
        if (!document.startViewTransition) {
            _closeModal();
            return;
        }

        document.startViewTransition(() => {
            _closeModal();
        });
    };

    const _closeModal = () => {
        document.body.style.overflow = '';

        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');

        modalImg.style.transform = 'scale(1.05)';
        wrapper.classList.add('translate-y-8', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            // remove active class
            document.querySelectorAll('.portfolio-item').forEach(i => i.classList.remove('vt-active'));
        }, document.startViewTransition ? 0 : 700);
    };

    // Esc to close
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeCinematicModal();
        }
    });
</script>
@endpush
@endsection