@extends('layouts.app')

@section('title', 'Konfigurator - Mebel Maaff')

@section('meta_description', 'Kustomisasi furnitur impian Anda: pilih tipe, ukuran, material, dan finishing. Dapatkan estimasi harga instan dan checkout via WhatsApp.')

@section('content')
<div class="px-margin-mobile md:px-margin-desktop py-xl max-w-[1280px] mx-auto">

    {{-- HEADER --}}
    <div class="max-w-2xl mb-md md:mb-lg">
        <p class="section-kicker mb-3">Konfigurator</p>
        <h1 class="font-display text-[clamp(2rem,4vw,3.2rem)] leading-[1.05] tracking-[-0.025em] text-primary text-balance">
            Rancang furnitur sesuai ruang Anda
        </h1>
        <p class="mt-4 text-body-lg leading-relaxed ink-muted text-pretty max-w-[38rem]">
            Pilih tipe, atur dimensi, tentukan material dan finishing. Harga berubah otomatis mengikuti pilihan Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

        {{-- █████████████████████████████████████████████████████████████████ --}}
        {{-- LEFT COLUMN — Preview + Visual Info                              --}}
        {{-- █████████████████████████████████████████████████████████████████ --}}
        <div class="lg:col-span-7 space-y-4">

            {{-- Hero Preview --}}
            <div id="preview-container"
                 class="relative overflow-hidden rounded-2xl bg-surface-container-lowest border border-outline-variant/50 min-h-[300px] md:min-h-[460px] group surface-panel">
                <img id="preview-image"
                     src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=900&q=80"
                     alt="Pratinjau furnitur"
                     class="w-full h-full absolute inset-0 object-cover object-center transition-all duration-700 ease-out"
                     style="min-height: inherit;">

                {{-- Overlay gradient --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-black/10"></div>

                {{-- Product type badge --}}
                <div class="absolute top-4 left-4 flex items-center gap-2">
                    <span id="preview-badge"
                          class="inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-sm text-primary px-3.5 py-1.5 rounded-full text-label-sm shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">kitchen</span>
                        <span>Lemari</span>
                    </span>
                </div>

                {{-- 360 indicator --}}
                <div class="absolute top-4 right-4">
                    <span class="inline-flex items-center gap-1.5 bg-black/40 backdrop-blur-sm text-white/80 px-3 py-1.5 rounded-full text-label-sm">
                        <span class="material-symbols-outlined text-[16px]">rotate_right</span>
                        <span>Pratinjau</span>
                    </span>
                </div>

                {{-- Dimension overlay bottom-left --}}
                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between">
                    <div class="bg-black/50 backdrop-blur-sm text-white/90 px-4 py-2 rounded-xl text-label-sm">
                        <span id="preview-dimensions">120 × 60 × 2 cm</span>
                    </div>
                    <div class="bg-secondary/90 backdrop-blur-sm text-on-secondary px-4 py-2 rounded-xl text-label-sm font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">sell</span>
                        <span id="preview-price-badge">Rp 1.780.000</span>
                    </div>
                </div>
            </div>

            {{-- Thumbnails row — product variant visuals --}}
            <div class="flex gap-3 overflow-x-auto scrollbar-hide pb-1">
                <button data-variant="cabinet"
                        class="preview-thumb shrink-0 w-24 h-20 md:w-28 md:h-22 rounded-xl overflow-hidden border-2 transition-all duration-300 cursor-pointer hover:opacity-90"
                        style="border-color: var(--color-primary);">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=200&q=60"
                         alt="Lemari"
                         class="w-full h-full object-cover">
                </button>
                <button data-variant="door"
                        class="preview-thumb shrink-0 w-24 h-20 md:w-28 md:h-22 rounded-xl overflow-hidden border-2 border-outline-variant/50 transition-all duration-300 cursor-pointer hover:opacity-90">
                    <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=200&q=60"
                         alt="Pintu"
                         class="w-full h-full object-cover">
                </button>
                <button data-variant="cabinet-open"
                        class="preview-thumb shrink-0 w-24 h-20 md:w-28 md:h-22 rounded-xl overflow-hidden border-2 border-outline-variant/50 transition-all duration-300 cursor-pointer hover:opacity-90">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=200&q=60"
                         alt="Lemari terbuka"
                         class="w-full h-full object-cover">
                </button>
                <button data-variant="door-open"
                        class="preview-thumb shrink-0 w-24 h-20 md:w-28 md:h-22 rounded-xl overflow-hidden border-2 border-outline-variant/50 transition-all duration-300 cursor-pointer hover:opacity-90">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=200&q=60"
                         alt="Pintu rumah"
                         class="w-full h-full object-cover">
                </button>
                <button data-variant="finishing"
                        class="preview-thumb shrink-0 w-24 h-20 md:w-28 md:h-22 rounded-xl overflow-hidden border-2 border-outline-variant/50 transition-all duration-300 cursor-pointer hover:opacity-90">
                    <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?w=200&q=60"
                         alt="Contoh finishing"
                         class="w-full h-full object-cover">
                </button>
            </div>

            {{-- Info cards under preview --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 surface-panel">
                    <span class="material-symbols-outlined text-secondary text-xl">straighten</span>
                    <p class="mt-2 font-label-sm text-primary">Custom size</p>
                    <p class="text-label-sm text-on-surface-variant/70 mt-0.5">Sesuai ruang Anda</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 surface-panel">
                    <span class="material-symbols-outlined text-secondary text-xl">forest</span>
                    <p class="mt-2 font-label-sm text-primary">Kayu pilihan</p>
                    <p class="text-label-sm text-on-surface-variant/70 mt-0.5">Jati & Mahoni</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 surface-panel">
                    <span class="material-symbols-outlined text-secondary text-xl">palette</span>
                    <p class="mt-2 font-label-sm text-primary">3 finishing</p>
                    <p class="text-label-sm text-on-surface-variant/70 mt-0.5">Natural, Duco, Melamin</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 p-4 surface-panel">
                    <span class="material-symbols-outlined text-secondary text-xl">verified</span>
                    <p class="mt-2 font-label-sm text-primary">DP 50%</p>
                    <p class="text-label-sm text-on-surface-variant/70 mt-0.5">Sisa saat jadi</p>
                </div>
            </div>
        </div>

        {{-- █████████████████████████████████████████████████████████████████ --}}
        {{-- RIGHT COLUMN — Form Controls                                     --}}
        {{-- █████████████████████████████████████████████████████████████████ --}}
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-24 lg:self-start">

            <form action="{{ route('order.store') }}" method="POST" id="configurator-form">
                @csrf

                {{-- SECTION: TIPE PRODUK --}}
                <fieldset>
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">1</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Tipe Produk</span>
                    </legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="product-type-card cursor-pointer group">
                            <input type="radio" name="product_type" value="cabinet" class="peer sr-only" checked>
                            <div class="relative overflow-hidden rounded-xl border-2 border-outline-variant/60 bg-surface-container-lowest p-5 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 peer-checked:shadow-[0_0_0_1px_rgba(144,76,46,0.15)] hover:border-outline-variant group-hover:shadow-sm">
                                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center mb-3 transition-colors duration-300 peer-checked:bg-secondary/10">
                                    <span class="material-symbols-outlined text-2xl text-secondary">kitchen</span>
                                </div>
                                <p class="font-display text-title-lg text-primary">Lemari</p>
                                <p class="text-label-sm text-on-surface-variant/70 mt-1">Kabinet, rak, atau lemari penyimpanan</p>
                                <div class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 border-outline-variant/60 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary peer-checked:shadow-sm">
                                    <span class="material-symbols-outlined text-[14px] text-on-secondary absolute inset-0 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">check</span>
                                </div>
                            </div>
                        </label>
                        <label class="product-type-card cursor-pointer group">
                            <input type="radio" name="product_type" value="door" class="peer sr-only">
                            <div class="relative overflow-hidden rounded-xl border-2 border-outline-variant/60 bg-surface-container-lowest p-5 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 peer-checked:shadow-[0_0_0_1px_rgba(144,76,46,0.15)] hover:border-outline-variant group-hover:shadow-sm">
                                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center mb-3 transition-colors duration-300 peer-checked:bg-secondary/10">
                                    <span class="material-symbols-outlined text-2xl text-secondary">door_front</span>
                                </div>
                                <p class="font-display text-title-lg text-primary">Pintu</p>
                                <p class="text-label-sm text-on-surface-variant/70 mt-1">Pintu kayu panel atau minimalis</p>
                                <div class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 border-outline-variant/60 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary peer-checked:shadow-sm">
                                    <span class="material-symbols-outlined text-[14px] text-on-secondary absolute inset-0 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">check</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </fieldset>

                {{-- SECTION: DIMENSI --}}
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">2</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Dimensi (cm)</span>
                    </legend>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-label-sm text-on-surface-variant mb-1.5 font-medium">Panjang</label>
                            <div class="relative">
                                <input type="number" name="length_cm" id="input-length" value="120" min="10" max="400"
                                       class="peer w-full bg-surface-container-lowest border border-outline-variant/70 rounded-xl px-3.5 py-3 text-body-md text-on-surface font-medium
                                              focus:border-secondary focus:ring-2 focus:ring-secondary/15 outline-none transition-all duration-200">
                                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-label-sm text-on-surface-variant/50 peer-focus:text-secondary/60 transition-colors">cm</span>
                            </div>
                            <div class="mt-1.5 px-1">
                                <input type="range" data-target="input-length" min="10" max="400" value="120"
                                       class="config-slider w-full h-1.5 rounded-full appearance-none cursor-pointer bg-outline-variant/40
                                              accent-secondary [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-secondary [&::-webkit-slider-thumb]:shadow-sm [&::-webkit-slider-thumb]:cursor-pointer
                                              [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-secondary [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:cursor-pointer">
                            </div>
                        </div>
                        <div>
                            <label class="block text-label-sm text-on-surface-variant mb-1.5 font-medium">Lebar</label>
                            <div class="relative">
                                <input type="number" name="width_cm" id="input-width" value="60" min="10" max="200"
                                       class="peer w-full bg-surface-container-lowest border border-outline-variant/70 rounded-xl px-3.5 py-3 text-body-md text-on-surface font-medium
                                              focus:border-secondary focus:ring-2 focus:ring-secondary/15 outline-none transition-all duration-200">
                                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-label-sm text-on-surface-variant/50 peer-focus:text-secondary/60 transition-colors">cm</span>
                            </div>
                            <div class="mt-1.5 px-1">
                                <input type="range" data-target="input-width" min="10" max="200" value="60"
                                       class="config-slider w-full h-1.5 rounded-full appearance-none cursor-pointer bg-outline-variant/40
                                              accent-secondary [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-secondary [&::-webkit-slider-thumb]:shadow-sm [&::-webkit-slider-thumb]:cursor-pointer
                                              [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-secondary [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:cursor-pointer">
                            </div>
                        </div>
                        <div>
                            <label class="block text-label-sm text-on-surface-variant mb-1.5 font-medium">Tebal</label>
                            <div class="relative">
                                <input type="number" name="thickness_cm" id="input-thickness" value="2" min="1" max="10" step="0.5"
                                       class="peer w-full bg-surface-container-lowest border border-outline-variant/70 rounded-xl px-3.5 py-3 text-body-md text-on-surface font-medium
                                              focus:border-secondary focus:ring-2 focus:ring-secondary/15 outline-none transition-all duration-200">
                                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-label-sm text-on-surface-variant/50 peer-focus:text-secondary/60 transition-colors">cm</span>
                            </div>
                            <div class="mt-1.5 px-1">
                                <input type="range" data-target="input-thickness" min="1" max="10" step="0.5" value="2"
                                       class="config-slider w-full h-1.5 rounded-full appearance-none cursor-pointer bg-outline-variant/40
                                              accent-secondary [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-secondary [&::-webkit-slider-thumb]:shadow-sm [&::-webkit-slider-thumb]:cursor-pointer
                                              [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-secondary [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:cursor-pointer">
                            </div>
                        </div>
                    </div>
                </fieldset>

                {{-- SECTION: MATERIAL --}}
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">3</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Material</span>
                    </legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer group">
                            <input type="radio" name="material" value="teak" class="peer sr-only" checked>
                            <div class="rounded-xl border-2 border-outline-variant/60 p-4 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 peer-checked:shadow-[0_0_0_1px_rgba(144,76,46,0.15)] hover:border-outline-variant">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg shrink-0 border border-black/10" style="background: linear-gradient(135deg, #a67c52, #8b6a45, #7a5c3a);"></div>
                                    <div>
                                        <p class="font-display text-title-lg text-primary">Jati</p>
                                        <p class="text-label-sm text-on-surface-variant/70">Serat lurus, kuat, tahan lama</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                        <label class="cursor-pointer group">
                            <input type="radio" name="material" value="mahogany" class="peer sr-only">
                            <div class="rounded-xl border-2 border-outline-variant/60 p-4 transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 peer-checked:shadow-[0_0_0_1px_rgba(144,76,46,0.15)] hover:border-outline-variant">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg shrink-0 border border-black/10" style="background: linear-gradient(135deg, #c48a68, #b0704e, #945f40);"></div>
                                    <div>
                                        <p class="font-display text-title-lg text-primary">Mahoni</p>
                                        <p class="text-label-sm text-on-surface-variant/70">Warna merah tua, serat indah</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </fieldset>

                {{-- SECTION: FINISHING --}}
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">4</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Finishing</span>
                    </legend>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer group">
                            <input type="radio" name="finishing" value="natural" class="peer sr-only" checked>
                            <div class="rounded-xl border-2 border-outline-variant/60 p-3.5 text-center transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 hover:border-outline-variant peer-checked:shadow-sm">
                                <div class="w-8 h-8 rounded-lg mx-auto mb-2" style="background: linear-gradient(135deg, #d4a373, #bc8f5a);"></div>
                                <p class="font-label-sm text-primary">Natural</p>
                                <p class="text-label-sm text-on-surface-variant/60 mt-0.5 leading-tight">Warna kayu asli</p>
                            </div>
                        </label>
                        <label class="cursor-pointer group">
                            <input type="radio" name="finishing" value="duco" class="peer sr-only">
                            <div class="rounded-xl border-2 border-outline-variant/60 p-3.5 text-center transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 hover:border-outline-variant peer-checked:shadow-sm">
                                <div class="w-8 h-8 rounded-lg mx-auto mb-2" style="background: linear-gradient(135deg, #f5f0eb, #e8e0d6);"></div>
                                <p class="font-label-sm text-primary">Duco</p>
                                <p class="text-label-sm text-on-surface-variant/60 mt-0.5 leading-tight">Cat solid polos</p>
                            </div>
                        </label>
                        <label class="cursor-pointer group">
                            <input type="radio" name="finishing" value="melamine" class="peer sr-only">
                            <div class="rounded-xl border-2 border-outline-variant/60 p-3.5 text-center transition-all duration-300 peer-checked:border-secondary peer-checked:bg-secondary/5 hover:border-outline-variant peer-checked:shadow-sm">
                                <div class="w-8 h-8 rounded-lg mx-auto mb-2" style="background: linear-gradient(135deg, #e2e8f0, #cbd5e1);"></div>
                                <p class="font-label-sm text-primary">Melamin</p>
                                <p class="text-label-sm text-on-surface-variant/60 mt-0.5 leading-tight">Lapisan doff</p>
                            </div>
                        </label>
                    </div>
                </fieldset>

                {{-- SECTION: KUANTITAS --}}
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">5</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Jumlah</span>
                    </legend>
                    <div class="flex items-center gap-3">
                        <button type="button" id="qty-minus"
                                class="w-11 h-11 rounded-xl border border-outline-variant/60 flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors duration-200 btn-press">
                            <span class="material-symbols-outlined">remove</span>
                        </button>
                        <input type="number" name="quantity" id="input-qty" value="1" min="1" max="50"
                               class="w-16 text-center font-display text-headline-sm text-primary bg-surface-container-lowest border border-outline-variant/60 rounded-xl py-2.5 outline-none focus:ring-2 focus:ring-secondary/15 focus:border-secondary transition-all">
                        <button type="button" id="qty-plus"
                                class="w-11 h-11 rounded-xl border border-outline-variant/60 flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors duration-200 btn-press">
                            <span class="material-symbols-outlined">add</span>
                        </button>
                        <span class="text-label-sm text-on-surface-variant/60">unit</span>
                    </div>
                </fieldset>

                {{-- SECTION: PENGIRIMAN --}}
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 mb-3">
                        <span class="w-6 h-6 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center font-bold">6</span>
                        <span class="font-label-sm text-on-surface uppercase tracking-[0.06em]">Pengiriman</span>
                    </legend>
                    <div class="rounded-xl border border-outline-variant/50 bg-surface-container-lowest p-4 surface-panel">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="material-symbols-outlined text-secondary">local_shipping</span>
                            <span class="font-label-sm text-primary">Kota Tujuan</span>
                        </div>
                        <div class="relative">
                            <select name="city"
                                    class="w-full appearance-none bg-surface-container-lowest border border-outline-variant/70 rounded-xl px-3.5 py-3 text-body-md text-on-surface
                                           focus:border-secondary focus:ring-2 focus:ring-secondary/15 outline-none transition-all duration-200 cursor-pointer">
                                <option value="">Pilih kota pengiriman</option>
                                <option value="jakarta">Jakarta</option>
                                <option value="surabaya">Surabaya</option>
                                <option value="bandung">Bandung</option>
                                <option value="yogyakarta">Yogyakarta</option>
                                <option value="semarang">Semarang</option>
                                <option value="medan">Medan</option>
                            </select>
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant/50 pointer-events-none">
                                <span class="material-symbols-outlined">expand_more</span>
                            </span>
                        </div>
                        <div id="shipping-status" class="mt-2 text-label-sm text-on-surface-variant/60 hidden">
                            <span id="shipping-status-text"></span>
                        </div>
                    </div>
                </fieldset>

                {{-- █████████████████████████████████████████████████████████ --}}
                {{-- PRICE SUMMARY + CTA                                        --}}
                {{-- █████████████████████████████████████████████████████████ --}}
                <div id="price-summary" class="mt-8 rounded-2xl bg-surface-container-lowest border border-outline-variant/50 overflow-hidden surface-panel">
                    {{-- Price header --}}
                    <div class="bg-gradient-to-br from-primary to-[#4a3728] px-6 py-5 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/70 text-label-sm uppercase tracking-[0.08em]">Estimasi Harga</p>
                                <p class="mt-1 font-display text-[clamp(1.6rem,3vw,2.2rem)] leading-none tracking-[-0.02em]" id="price-display">Rp 1.780.000</p>
                            </div>
                            <span class="material-symbols-outlined text-white/30 text-4xl">receipt_long</span>
                        </div>
                    </div>

                    {{-- Breakdown --}}
                    <div class="px-6 py-4 space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant/80">Material</span>
                            <span class="font-medium text-on-surface" id="breakdown-material">Rp 1.080.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant/80">Finishing</span>
                            <span class="font-medium text-on-surface" id="breakdown-finishing">Rp 200.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant/80">Tenaga Kerja</span>
                            <span class="font-medium text-on-surface" id="breakdown-labor">Rp 500.000</span>
                        </div>
                        <div class="flex justify-between" id="breakdown-shipping-row" style="display:none">
                            <span class="text-on-surface-variant/80">Ongkos Kirim</span>
                            <span class="font-medium text-on-surface" id="breakdown-shipping">Rp 0</span>
                        </div>
                        <div class="flex justify-between pt-2.5 border-t border-outline-variant/60">
                            <span class="font-label-sm text-primary">Total</span>
                            <span class="font-display text-title-lg text-secondary" id="breakdown-total">Rp 1.780.000</span>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <div class="px-6 pb-6">
                        <a id="wa-link"
                           href="https://wa.me/6281234567890?text=..."
                           target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-center gap-3 w-full bg-secondary text-on-secondary rounded-xl px-6 py-4 font-label-md text-body-md
                                  hover:bg-[#7a3f26] transition-all duration-300 btn-press shadow-[0_8px_30px_rgba(144,76,46,0.25)]">
                            <span class="material-symbols-outlined">chat</span>
                            Checkout via WhatsApp
                        </a>
                        <p class="mt-3 text-center text-label-sm text-on-surface-variant/50">
                            Harga estimasi. Final dikonfirmasi via WhatsApp.
                        </p>
                    </div>
                </div>

            </form>

            </div> {{-- end sticky wrapper --}}
        </div>

    </div>
</div>

@push('scripts')
<script>
window.PRICING = @json($pricing);
(function() {
    'use strict';

    // ─── Price Config (loaded from server-side settings via window.PRICING) ───
    // Admin can update these values at /admin/pricing — values are injected from DB.
    const PRICING = window.PRICING || { material: {}, finishing: {}, labor: {}, bounds: {} };
    const MATERIAL_PRICES  = PRICING.material  || { teak: 1500000, mahogany: 1000000 };
    const FINISHING_PRICES = PRICING.finishing || { natural: 200000, duco: 350000, melamine: 500000 };
    const LABOR_COSTS      = PRICING.labor     || { cabinet: 500000, door: 300000 };
    const CONFIG_BOUNDS    = PRICING.bounds    || { min_length: 10, max_length: 300, min_width: 10, max_width: 200, min_thickness: 1, max_thickness: 10 };

    // SHIPPING COSTS (fetched from API) — per kg dari Jepara ke tujuan
    const PHONE = '6285643025633';
    let shippingCost = 0;
    let selectedCity = '';

    // ─── DOM Refs ───
    const form = document.getElementById('configurator-form');
    const $ = (sel, ctx) => (ctx || form).querySelector(sel);
    const $$ = (sel, ctx) => (ctx || form).querySelectorAll(sel);

    const inputs = {
        product_type: $$('input[name="product_type"]'),
        length_cm: $('input[name="length_cm"]'),
        width_cm: $('input[name="width_cm"]'),
        thickness_cm: $('input[name="thickness_cm"]'),
        material: $$('input[name="material"]'),
        finishing: $$('input[name="finishing"]'),
        quantity: $('input[name="quantity"]'),
    };

    // ─── Display refs ───
    const priceDisplay = document.getElementById('price-display');
    const previewPriceBadge = document.getElementById('preview-price-badge');
    const previewBadge = document.getElementById('preview-badge');
    const previewImage = document.getElementById('preview-image');
    const previewDimensions = document.getElementById('preview-dimensions');
    const breakdownEls = {
        material: document.getElementById('breakdown-material'),
        finishing: document.getElementById('breakdown-finishing'),
        labor: document.getElementById('breakdown-labor'),
        total: document.getElementById('breakdown-total'),
    };
    const waLink = document.getElementById('wa-link');
    const citySelect = $('select[name="city"]');
    const shippingRow = document.getElementById('breakdown-shipping-row');
    const shippingSpan = document.getElementById('breakdown-shipping');
    const shippingStatus = document.getElementById('shipping-status');
    const shippingStatusText = document.getElementById('shipping-status-text');

    // ─── Product preview image map ───
    const PREVIEW_IMAGES = {
        cabinet: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=900&q=80',
        'cabinet-open': 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900&q=80',
        door: 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=900&q=80',
        'door-open': 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=900&q=80',
        finishing: 'https://images.unsplash.com/photo-1494526585095-c41746248156?w=900&q=80',
    };

    const PRODUCT_ICONS = { cabinet: 'kitchen', door: 'door_front' };
    const PRODUCT_LABELS = { cabinet: 'Lemari', door: 'Pintu' };

    // ─── Quantity steppers ───
    document.getElementById('qty-minus').addEventListener('click', function() {
        const v = parseInt(inputs.quantity.value) || 1;
        if (v > 1) inputs.quantity.value = v - 1;
        calculate();
    });
    document.getElementById('qty-plus').addEventListener('click', function() {
        const v = parseInt(inputs.quantity.value) || 1;
        if (v < 50) inputs.quantity.value = v + 1;
        calculate();
    });
    inputs.quantity.addEventListener('change', calculate);

    // ─── Range sliders sync ───
    document.querySelectorAll('.config-slider').forEach(function(slider) {
        const target = document.getElementById(slider.dataset.target);
        if (!target) return;
        // Slider → number input
        slider.addEventListener('input', function() {
            target.value = this.value;
            calculate();
        });
        // Number input → slider
        target.addEventListener('input', function() {
            slider.value = this.value;
            calculate();
        });
    });

    // ─── Preview thumbnail clicks ───
    document.querySelectorAll('.preview-thumb').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const variant = this.dataset.variant;
            const src = PREVIEW_IMAGES[variant];
            if (src) {
                previewImage.style.opacity = '0';
                setTimeout(function() {
                    previewImage.src = src;
                    previewImage.style.opacity = '1';
                }, 200);
            }
            // Highlight active thumb
            document.querySelectorAll('.preview-thumb').forEach(function(t) {
                t.style.borderColor = 'var(--color-outline-variant)';
                t.style.opacity = '0.6';
            });
            this.style.borderColor = 'var(--color-primary)';
            this.style.opacity = '1';
        });
    });

    // ─── Helpers ───
    function getSelectedValue(radios) {
        for (var i = 0; i < radios.length; i++) if (radios[i].checked) return radios[i].value;
        return null;
    }

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function getSelectedLabel(radios) {
        for (var i = 0; i < radios.length; i++) if (radios[i].checked) {
            var parent = radios[i].closest('label');
            if (!parent) continue;
            var labelEl = parent.querySelector('.font-label-sm, .font-display');
            return labelEl ? labelEl.textContent.trim() : radios[i].value;
        }
        return null;
    }

    // ─── Calculate ───
    function calculate() {
        var productType = getSelectedValue(inputs.product_type) || 'cabinet';
        var length = parseFloat(inputs.length_cm.value) || 0;
        var width = parseFloat(inputs.width_cm.value) || 0;
        var thickness = parseFloat(inputs.thickness_cm.value) || 2;
        var material = getSelectedValue(inputs.material) || 'teak';
        var finishing = getSelectedValue(inputs.finishing) || 'natural';
        var quantity = parseInt(inputs.quantity.value) || 1;

        var areaM2 = (length * width) / 10000;
        var materialCost = areaM2 * (MATERIAL_PRICES[material] || 1000000) * quantity;
        var finishingCost = (FINISHING_PRICES[finishing] || 200000) * quantity;
        var laborCost = (LABOR_COSTS[productType] || 400000) * quantity;
        var total = materialCost + finishingCost + laborCost + shippingCost * quantity;

        // Update main price display
        priceDisplay.textContent = formatRupiah(total);
        previewPriceBadge.textContent = formatRupiah(total);

        // Update badge
        var icon = PRODUCT_ICONS[productType] || 'kitchen';
        var label = PRODUCT_LABELS[productType] || 'Produk';
        previewBadge.innerHTML = '<span class="material-symbols-outlined text-[16px]">' + icon + '</span><span>' + label + '</span>';

        // Update dimension overlay
        previewDimensions.textContent = length + ' × ' + width + ' × ' + thickness + ' cm';

        // Breakdown
        var breakdownMaterial = materialCost;
        var breakdownFinishing = finishingCost;
        var breakdownLabor = laborCost;
        breakdownEls.material.textContent = formatRupiah(breakdownMaterial);
        breakdownEls.finishing.textContent = formatRupiah(breakdownFinishing);
        breakdownEls.labor.textContent = formatRupiah(breakdownLabor);

        shippingSpan.textContent = formatRupiah(shippingCost);
        shippingRow.style.display = shippingCost > 0 ? 'flex' : 'none';

        breakdownEls.total.textContent = formatRupiah(total);

        // WhatsApp link — format pesan profesional, jelas, dan lengkap
        var productLabel = productType === 'cabinet' ? 'Lemari' : 'Pintu';
        var materialLabel = material === 'teak' ? 'Jati' : 'Mahoni';
        var finishingLabel = finishing === 'natural' ? 'Natural' : finishing.charAt(0).toUpperCase() + finishing.slice(1);
        var areaM2Display = (length * width / 10000).toFixed(2);
        var cityLabel = selectedCity ? selectedCity.charAt(0).toUpperCase() + selectedCity.slice(1) : '';

        var text = 'Halo Mebel Maaff, saya ingin memesan furnitur custom.' +
            '\n\nBerikut detail pesanan yang saya inginkan:' +
            '\n\nTipe Produk       : ' + productLabel +
            '\nDimensi           : ' + length + ' cm (Panjang) × ' + width + ' cm (Lebar) × ' + thickness + ' cm (Tebal)' +
            '\nLuas Area         : ± ' + areaM2Display + ' m²' +
            '\nMaterial          : Kayu ' + materialLabel +
            '\nFinishing         : ' + finishingLabel +
            '\nJumlah            : ' + quantity + ' unit';
        if (selectedCity) {
            text += '\nKota Tujuan       : ' + cityLabel +
                    '\nOngkos Kirim      : ± ' + formatRupiah(shippingCost);
        }
        text += '\n\nEstimasi Total Harga : ' + formatRupiah(total) +
            '\n\nMohon infokan ketersediaan material, estimasi waktu pengerjaan, dan konfirmasi harga finalnya. Terima kasih.';

        waLink.href = 'https://wa.me/' + PHONE + '?text=' + encodeURIComponent(text);

        waLink.href = 'https://wa.me/' + PHONE + '?text=' + encodeURIComponent(text);
    }

    // ─── URL Pre-fill ───
    var urlParams = new URLSearchParams(window.location.search);

    var typeParam = urlParams.get('type');
    if (typeParam === 'cabinet' || typeParam === 'door') {
        for (var i = 0; i < inputs.product_type.length; i++) {
            if (inputs.product_type[i].value === typeParam) {
                inputs.product_type[i].checked = true;
                break;
            }
        }
        // Update preview for type param
        var previewSrc = PREVIEW_IMAGES[typeParam];
        if (previewSrc) previewImage.src = previewSrc;
    }

    var materialParam = urlParams.get('material');
    if (materialParam === 'teak' || materialParam === 'mahogany') {
        for (var i = 0; i < inputs.material.length; i++) {
            if (inputs.material[i].value === materialParam) {
                inputs.material[i].checked = true;
                break;
            }
        }
    }

    var finishingParam = urlParams.get('finishing');
    if (finishingParam === 'natural' || finishingParam === 'duco' || finishingParam === 'melamine') {
        for (var i = 0; i < inputs.finishing.length; i++) {
            if (inputs.finishing[i].value === finishingParam) {
                inputs.finishing[i].checked = true;
                break;
            }
        }
    }

    // ─── Events ───
    for (var i = 0; i < inputs.product_type.length; i++) {
        inputs.product_type[i].addEventListener('change', function() {
            var val = this.value;
            // Swap preview image on type change
            var src = PREVIEW_IMAGES[val];
            if (src) {
                previewImage.style.opacity = '0';
                setTimeout(function() {
                    previewImage.src = src;
                    previewImage.style.opacity = '1';
                }, 200);
            }
            // Highlight first thumbnail matching type
            document.querySelectorAll('.preview-thumb').forEach(function(t) {
                var tv = t.dataset.variant;
                if (tv === val) {
                    t.style.borderColor = 'var(--color-primary)';
                    t.style.opacity = '1';
                } else if (tv !== 'cabinet-open' && tv !== 'door-open' && tv !== 'finishing') {
                    t.style.borderColor = 'var(--color-outline-variant)';
                    t.style.opacity = '0.6';
                }
            });
            calculate();
        });
    }
    for (var i = 0; i < inputs.material.length; i++) {
        inputs.material[i].addEventListener('change', calculate);
    }
    for (var i = 0; i < inputs.finishing.length; i++) {
        inputs.finishing[i].addEventListener('change', calculate);
    }
    inputs.length_cm.addEventListener('input', calculate);
    inputs.width_cm.addEventListener('input', calculate);
    inputs.thickness_cm.addEventListener('input', calculate);

    // ─── Shipping ───
    function fetchShippingCost(city) {
        if (!city) {
            shippingCost = 0;
            selectedCity = '';
            shippingStatus.classList.add('hidden');
            calculate();
            return;
        }
        shippingStatus.classList.remove('hidden');
        shippingStatusText.textContent = 'Mengecek ongkos kirim...';

        fetch('/api/shipping-cost/' + encodeURIComponent(city))
            .then(function(res) {
                if (!res.ok) throw new Error('City not found');
                return res.json();
            })
            .then(function(data) {
                shippingCost = data.total;
                selectedCity = city;
                shippingStatusText.textContent = 'Ongkos kirim: ' + formatRupiah(shippingCost);
                calculate();
            })
            .catch(function(err) {
                console.error('Shipping cost fetch failed:', err);
                shippingCost = 0;
                selectedCity = city;
                shippingStatusText.textContent = 'Ongkir belum tersedia untuk kota ini';
                calculate();
            });
    }

    citySelect.addEventListener('change', function() {
        fetchShippingCost(this.value);
    });

    if (citySelect.value) {
        fetchShippingCost(citySelect.value);
    }

    // ─── Initial calc ───
    calculate();

    // ─── Fade in preview on load ───
    previewImage.style.transition = 'opacity 0.4s ease-out';
    previewImage.style.opacity = '1';
})();
</script>
@endpush
@endsection
