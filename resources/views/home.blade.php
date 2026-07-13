@extends('layouts.app')

@section('title', 'Mebel Maaff - Furnitur Kustom, Dibuat untuk Rumah Anda')

@section('content')
    @php
        $heroStats = [
            ['value' => '50%', 'label' => 'DP di awal, pelunasan saat karya siap dikirim'],
            ['value' => 'Foto berkala', 'label' => 'Update proses dari workshop sampai tahap akhir'],
            ['value' => 'Jepara', 'label' => 'Pengerjaan oleh pengrajin kayu berpengalaman'],
        ];

        $processSteps = [
            [
                'title' => 'Mulai dari ruang Anda',
                'desc' => 'Kirim ukuran, referensi, atau kebutuhan ruang lewat WhatsApp. Kami bantu arahkan bentuk yang paling pas.',
                'meta' => 'WhatsApp atau konfigurator',
            ],
            [
                'title' => 'Hitung detail dengan jelas',
                'desc' => 'Anda menerima estimasi material, finishing, dan skema DP 50% tanpa biaya yang disembunyikan.',
                'meta' => 'Rincian biaya transparan',
            ],
            [
                'title' => 'Pantau proses pengerjaan',
                'desc' => 'Workshop mengirim foto perkembangan saat pemotongan, perakitan, finishing, hingga quality check.',
                'meta' => 'Tracking dengan bukti foto',
            ],
            [
                'title' => 'Terima dan pasang dengan tenang',
                'desc' => 'Furniture dikirim ke rumah Anda, dicek ulang, lalu pelunasan dilakukan saat pesanan siap diserahterimakan.',
                'meta' => 'Pengiriman white-glove',
            ],
        ];

        $reasons = [
            [
                'title' => 'Ukuran dibuat untuk rumah Anda',
                'desc' => 'Bukan stok jadi. Proporsi, material, dan finishing disusun mengikuti ruang yang Anda miliki.',
            ],
            [
                'title' => 'Harga dijelaskan dari awal',
                'desc' => 'Anda tahu komponen biaya utama sebelum produksi dimulai, termasuk bahan, finishing, dan ongkir.',
            ],
            [
                'title' => 'Proses terasa dekat',
                'desc' => 'Foto progres membuat Anda tahu pesanan sedang sampai di tahap mana, tanpa perlu menebak.',
            ],
        ];

        $featuredItems = $featuredProducts ?? collect();
        $featuredPrimary = $featuredItems->first();
        $featuredSecondary = $featuredItems->slice(1, 3);
        $categoryLabels = [
            'cabinet' => 'Lemari',
            'door' => 'Pintu',
            'table' => 'Meja',
            'chair' => 'Kursi',
        ];
    @endphp

    <section id="hero" class="section-shell section-breathing pt-6 md:pt-10">
        <div class="grid gap-6 lg:grid-cols-[1.02fr_0.98fr] lg:items-end">
            <div class="reveal stagger-0 order-2 lg:order-1">
                <div class="max-w-2xl">
                    <p class="section-kicker mb-4">Mebel kustom untuk rumah yang terasa pas</p>
                    <h1 class="font-display text-[clamp(2.7rem,5.8vw,5.1rem)] leading-[0.98] tracking-[-0.03em] text-primary text-balance">
                        Kayu pilihan, ukuran presisi, proses yang bisa Anda ikuti.
                    </h1>
                    <p class="mt-6 max-w-[33rem] font-body text-body-lg leading-relaxed ink-muted text-pretty">
                        Pesan furnitur custom tanpa repot datang ke workshop. Konsultasi cepat, DP 50%, dan update foto tiap tahap.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="https://wa.me/6281234567890?text=Halo%20Mebel%20Maaff,%20saya%20ingin%20konsultasi%20furnitur"
                           class="inline-flex items-center gap-2 bg-secondary text-on-secondary px-7 py-4 rounded-lg font-label-md shadow-[0_16px_40px_rgba(144,76,46,0.24)] btn-press"
                           target="_blank" rel="noopener">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            Konsultasi via WhatsApp
                        </a>
                        <a href="{{ route('configurator') }}"
                           class="inline-flex items-center gap-2 border border-outline bg-surface-container-lowest text-primary px-7 py-4 rounded-lg font-label-md btn-press hover:bg-surface-container transition-colors duration-300">
                            <span class="material-symbols-outlined text-[18px]">tune</span>
                            Coba Konfigurator
                        </a>
                    </div>
                </div>
            </div>

            <div class="reveal stagger-1 order-1 lg:order-2">
                <div class="relative overflow-hidden rounded-2xl min-h-[25rem] md:min-h-[34rem] surface-panel">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=80"
                         alt="Ruang keluarga dengan furnitur kayu dan pencahayaan hangat"
                         class="parallax-bg absolute inset-0 h-full w-full object-cover object-center"
                         loading="eager">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/12 to-transparent"></div>
                    <div class="absolute inset-x-4 bottom-4 md:inset-x-6 md:bottom-6">
                        <div class="hero-copy-panel rounded-2xl bg-black/38 px-5 py-5 text-white backdrop-blur-md inset-ring-soft">
                            <p class="font-label-sm uppercase tracking-[0.08em] text-white/72">Dari ide sampai rumah Anda</p>
                            <p class="mt-3 font-display text-[1.8rem] leading-[1.05] tracking-[-0.02em] text-balance">
                                Setiap detail dibahas, dibuat, lalu dikirim dengan alur yang jelas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="reveal stagger-2 mt-6 grid gap-4 border-t border-outline-variant/50 pt-6 md:grid-cols-3">
            @foreach($heroStats as $stat)
                <div class="home-stat-line">
                    <p class="font-display text-title-lg text-primary">{{ $stat['value'] }}</p>
                    <p class="mt-2 max-w-[28ch] text-body-md leading-relaxed ink-muted">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section-shell section-breathing">
        <div class="grid gap-8 lg:grid-cols-[0.82fr_1.18fr] lg:items-start">
            <div class="reveal stagger-0">
                <h2 class="font-display text-[clamp(2.2rem,4vw,3.4rem)] leading-[1.03] tracking-[-0.025em] text-primary text-balance">
                    Beli furnitur custom dengan rasa lebih tenang.
                </h2>
                <p class="mt-5 max-w-[32rem] text-body-lg leading-relaxed ink-muted text-pretty">
                    Alurnya dibuat sederhana agar Anda tetap dekat dengan proses pengerjaan, tanpa kehilangan kejelasan biaya dan waktu.
                </p>

                <div class="mt-8 overflow-hidden rounded-2xl surface-panel">
                    <img src="https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=1200&q=80"
                         alt="Pengrajin kayu bekerja di workshop furnitur"
                         class="h-[18rem] w-full object-cover object-center"
                         loading="lazy">
                    <div class="grid gap-4 p-5 md:grid-cols-2 md:p-6">
                        <div>
                            <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">Skema pembayaran</p>
                            <p class="mt-2 font-display text-headline-sm text-primary">DP 50% di awal</p>
                            <p class="mt-2 text-body-md leading-relaxed ink-muted">Pelunasan dilakukan saat pesanan selesai diproduksi dan siap dikirim.</p>
                        </div>
                        <div>
                            <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">Transparansi proses</p>
                            <p class="mt-2 font-display text-headline-sm text-primary">Update foto berkala</p>
                            <p class="mt-2 text-body-md leading-relaxed ink-muted">Anda menerima bukti visual saat produk masuk tahap penting di workshop.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:pt-14 featured-secondary-grid">
                @foreach($processSteps as $index => $step)
                    <article class="reveal stagger-{{ $index % 4 }} rounded-2xl bg-surface-container-lowest p-6 surface-panel hover-lift-soft process-offset-reset {{ $loop->even ? 'md:translate-y-10' : '' }}">
                        <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">{{ $step['meta'] }}</p>
                        <h3 class="mt-3 font-display text-headline-sm text-primary text-balance">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-body-md leading-relaxed ink-muted text-pretty">{{ $step['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-shell section-breathing">
        <div class="reveal stagger-0 max-w-3xl">
            <h2 class="font-display text-[clamp(2.1rem,4vw,3.2rem)] leading-[1.05] tracking-[-0.025em] text-primary text-balance">
                Karena yang dibeli bukan hanya produk jadi, tapi keputusan yang terasa tepat.
            </h2>
            <p class="mt-5 max-w-[34rem] text-body-lg leading-relaxed ink-muted text-pretty">
                Saat ukuran rumah berbeda-beda, orang butuh diskusi yang cepat, jelas, dan bisa dipercaya. Itu yang kami prioritaskan.
            </p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach($reasons as $index => $reason)
                <div class="reveal stagger-{{ $index % 4 }} rounded-2xl border border-outline-variant/70 bg-surface-container-low p-6 hover-lift-soft subtle-panel">
                    <span class="material-symbols-outlined text-secondary text-2xl mb-3 block">@switch($index) @case(0) straighten @break @case(1) receipts @break @case(2) photo_camera @break @endswitch</span>
                    <h3 class="font-display text-title-lg text-primary">{{ $reason['title'] }}</h3>
                    <p class="mt-2 text-body-md leading-relaxed ink-muted">{{ $reason['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="reveal stagger-1 mt-8 grid gap-4 md:grid-cols-[1.2fr_0.8fr]">
            <div class="relative overflow-hidden rounded-2xl min-h-[20rem] md:min-h-[28rem] surface-panel">
                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80"
                     alt="Ruang makan dengan meja kayu dan kabinet custom"
                     class="h-full w-full object-cover object-center"
                     loading="lazy">
                <div class="absolute inset-x-5 bottom-5 rounded-2xl bg-background/90 p-5 backdrop-blur-md md:inset-x-6 md:bottom-6 image-card-copy">
                    <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">Dibuat mengikuti ruang</p>
                    <p class="mt-2 font-display text-title-lg text-primary text-balance">Cabinet, pintu, meja, hingga detail finishing bisa disesuaikan tanpa alur yang rumit.</p>
                </div>
            </div>
            <div class="grid gap-4">
                <div class="overflow-hidden rounded-2xl surface-panel featured-secondary-card">
                    <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1000&q=80"
                         alt="Interior rumah dengan furnitur kayu dan sofa netral"
                         class="h-[15rem] w-full object-cover object-center"
                         loading="lazy">
                </div>
                <div class="rounded-2xl bg-primary p-6 text-white shadow-[0_20px_50px_rgba(50,34,20,0.22)]">
                    <p class="font-label-sm uppercase tracking-[0.08em] text-white/70">Langsung ke pengrajin</p>
                    <p class="mt-3 font-display text-headline-sm text-balance">Lebih sedikit tebak-tebakan, lebih banyak keputusan yang konkret.</p>
                    <p class="mt-3 text-body-md leading-relaxed text-white/82">Diskusi desain, material, dan pengiriman berjalan di satu jalur komunikasi yang sama.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-shell section-breathing">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div class="reveal stagger-0 max-w-2xl">
                <p class="section-kicker mb-4">Pilihan karya</p>
                <h2 class="font-display text-[clamp(2.1rem,4vw,3.25rem)] leading-[1.05] tracking-[-0.025em] text-primary text-balance">
                    Beberapa bentuk yang sering diminta pelanggan kami.
                </h2>
                <p class="mt-4 text-body-lg leading-relaxed ink-muted text-pretty">
                    Gunakan ini sebagai titik berangkat. Setiap karya tetap bisa diubah mengikuti ukuran ruang, material, dan finishing yang Anda inginkan.
                </p>
            </div>
            <a href="{{ route('portfolio') }}"
               class="reveal stagger-1 inline-flex items-center gap-2 text-secondary font-label-md btn-press">
                Lihat portofolio lengkap
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        @if($featuredPrimary)
            @php
                $primaryImages = $featuredPrimary->images;
                if (is_string($primaryImages)) {
                    $primaryImages = json_decode($primaryImages, true) ?? [];
                }
                $primaryImage = is_array($primaryImages) && count($primaryImages) > 0
                    ? $primaryImages[0]
                    : 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=80';
                $primaryCategory = $categoryLabels[$featuredPrimary->category] ?? $featuredPrimary->category;
            @endphp

            <div class="mt-8 grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                <article class="reveal stagger-0 group relative overflow-hidden rounded-[1.25rem] min-h-[32rem] surface-panel">
                    <img src="{{ $primaryImage }}"
                         alt="{{ $featuredPrimary->name_id }}"
                         class="card-image absolute inset-0 h-full w-full object-cover object-center"
                         loading="lazy">
                    <div class="image-scrim absolute inset-0"></div>
                    <div class="relative flex h-full flex-col justify-end p-6 md:p-8 text-white image-card-copy">
                        <p class="font-label-sm uppercase tracking-[0.08em] text-white/76">{{ $primaryCategory }}</p>
                        <h3 class="mt-3 featured-title-safe font-display text-[clamp(2rem,4vw,3.3rem)] leading-[1.01] tracking-[-0.025em] text-balance">{{ $featuredPrimary->name_id }}</h3>
                        @if($featuredPrimary->description_id)
                            <p class="mt-3 max-w-[32rem] text-body-md leading-relaxed text-white/82 text-pretty">{{ $featuredPrimary->description_id }}</p>
                        @endif
                        <div class="mt-5 flex flex-wrap items-center gap-4">
                            <span class="font-display text-title-lg">Mulai Rp {{ number_format($featuredPrimary->base_price, 0, ',', '.') }}</span>
                            <a href="{{ route('configurator') }}?type={{ $featuredPrimary->category }}"
                               class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-5 py-3 font-label-md backdrop-blur-sm btn-press hover:bg-white/18 transition-colors duration-300">
                                Kustomisasi model ini
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>

                <div class="featured-secondary-grid">
                    @foreach($featuredSecondary as $index => $product)
                        @php
                            $images = $product->images;
                            if (is_string($images)) {
                                $images = json_decode($images, true) ?? [];
                            }
                            $image = is_array($images) && count($images) > 0
                                ? $images[0]
                                : 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=80';
                            $category = $categoryLabels[$product->category] ?? $product->category;
                        @endphp
                        <article class="reveal stagger-{{ ($index + 1) % 4 }} overflow-hidden rounded-2xl bg-surface-container-lowest surface-panel hover-lift-soft featured-secondary-card">
                            <div class="grid md:grid-cols-[0.95fr_1.05fr]">
                                <img src="{{ $image }}"
                                     alt="{{ $product->name_id }}"
                                     class="h-full min-h-[14rem] w-full object-cover object-center"
                                     loading="lazy">
                                <div class="p-5 md:p-6">
                                    <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">{{ $category }}</p>
                                    <h3 class="mt-2 font-display text-headline-sm text-primary text-balance">{{ $product->name_id }}</h3>
                                    @if($product->description_id)
                                        <p class="mt-3 text-body-md leading-relaxed ink-muted line-clamp-3">{{ $product->description_id }}</p>
                                    @endif
                                    <div class="mt-4 responsive-stack-cta">
                                        <span class="font-display text-title-lg text-primary">Rp {{ number_format($product->base_price, 0, ',', '.') }}</span>
                                        <a href="{{ route('configurator') }}?type={{ $product->category }}"
                                           class="inline-flex items-center gap-1 text-secondary font-label-md btn-press">
                                            Buka configurator
                                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="reveal stagger-0 mt-8 rounded-2xl bg-surface-container-low p-8 text-center surface-panel">
                <p class="font-display text-headline-sm text-primary">Katalog pilihan sedang disiapkan.</p>
                <p class="mt-3 text-body-md leading-relaxed ink-muted">Sementara itu, Anda tetap bisa berdiskusi langsung tentang kebutuhan ruang dan model furnitur yang diinginkan.</p>
            </div>
        @endif
    </section>

    <section class="section-shell section-breathing">
        <div class="grid gap-6 lg:grid-cols-[1.08fr_0.92fr] lg:items-start">
            <div class="reveal stagger-0 rounded-[1.5rem] bg-primary p-7 text-white md:p-10 shadow-[0_24px_70px_rgba(50,34,20,0.24)]">
                @if($randomTestimonials->isNotEmpty())
                    @php $leadTestimonial = $randomTestimonials->first(); @endphp
                    <p class="mt-5 font-display text-[clamp(2rem,4vw,3.1rem)] leading-[1.04] tracking-[-0.025em] text-balance">
                        “{{ $leadTestimonial->content }}”
                    </p>
                    <div class="mt-6 border-t border-white/16 pt-5">
                        <p class="font-display text-title-lg text-white">{{ $leadTestimonial->customer_name }}</p>
                        @if($leadTestimonial->product_name)
                            <p class="mt-1 text-body-md text-white/72">{{ $leadTestimonial->product_name }}</p>
                        @endif
                    </div>
                @else
                    <p class="mt-5 font-display text-headline-sm text-balance">Pelanggan pertama Anda bisa mulai dari satu percakapan yang tepat.</p>
                    <p class="mt-4 text-body-md leading-relaxed text-white/78">Belum ada testimoni tayang. Fokus kami tetap sama: proses jelas, hasil rapi, dan komunikasi yang nyaman.</p>
                @endif
            </div>

            <div id="testimonial-grid" class="grid gap-4">
                @forelse($randomTestimonials->slice(1) as $index => $testimonial)
                    <article class="reveal stagger-{{ ($index + 1) % 4 }} rounded-2xl bg-surface-container-lowest p-6 surface-panel hover-lift-soft transition-all duration-300">
                        <div class="flex items-center gap-1 text-secondary">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="material-symbols-outlined text-[18px] {{ $i <= $testimonial->rating ? 'icon-fill' : '' }}">star</span>
                            @endfor
                        </div>
                        <p class="mt-4 text-body-md leading-relaxed ink-muted text-pretty">“{{ $testimonial->content }}”</p>
                        <div class="mt-5 border-t border-outline-variant/60 pt-4">
                            <p class="font-display text-title-lg text-primary">{{ $testimonial->customer_name }}</p>
                            @if($testimonial->product_name)
                                <p class="mt-1 text-label-sm text-on-surface-variant">{{ $testimonial->product_name }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <article class="reveal stagger-1 rounded-2xl bg-surface-container-lowest p-6 surface-panel">
                        <p class="font-display text-headline-sm text-primary">Belum ada testimoni tambahan.</p>
                        <p class="mt-3 text-body-md leading-relaxed ink-muted">Setelah pesanan pertama selesai, halaman ini akan menampilkan pengalaman pelanggan secara berkala.</p>
                    </article>
                @endforelse

                <div class="reveal stagger-3 testimonial-cta-box flex items-center justify-between rounded-2xl border border-outline-variant/60 bg-surface-container-low px-5 py-4">
                    <div>
                        <p class="font-label-sm uppercase tracking-[0.08em] text-secondary">Siap mulai diskusi?</p>
                        <p class="mt-1 font-display text-title-lg text-primary">Kami bantu dari ukuran sampai finishing.</p>
                    </div>
                    <a href="https://wa.me/6281234567890?text=Halo%20Mebel%20Maaff,%20saya%20ingin%20konsultasi%20furnitur"
                       class="inline-flex items-center gap-2 rounded-lg bg-secondary px-5 py-3 font-label-md text-on-secondary btn-press"
                       target="_blank" rel="noopener">
                        Chat sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
