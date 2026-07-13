@extends('layouts.app')

@section('title', 'Tentang - Mebel Maaff')
@section('meta_description', 'Mebel Maaff lahir dari keyakinan sederhana: setiap rumah berhak memiliki furnitur yang bercerita. Furnitur kustom direct-to-consumer dari Jepara.')

@section('content')
    @php $waNumber = config('app.wa_number', '6281234567890'); @endphp

    {{-- ================================================================ --}}
    {{-- HERO — Split Visual + Manifesto --}}
    {{-- ================================================================ --}}
    <section class="section-shell pt-8 md:pt-16 pb-6 md:pb-12">
        <div class="grid md:grid-cols-[1.15fr_0.85fr] gap-8 md:gap-12 lg:gap-16 items-center">
            <div class="reveal stagger-0 order-2 md:order-1">
                <p class="section-kicker mb-4 flex items-center gap-2">
                    <span class="w-6 h-px bg-secondary/40"></span>
                    Cerita Kami
                </p>
                <h1 class="font-display text-[clamp(2.4rem,5.5vw,4.5rem)] leading-[0.94] tracking-[-0.035em] text-primary text-balance">
                    Kayu, tangan,<br class="hidden sm:block">
                    <span class="text-secondary">dan kepercayaan.</span>
                </h1>
                <p class="mt-5 font-body text-body-lg leading-relaxed ink-muted text-pretty max-w-[34rem]">
                    Mebel Maaff lahir dari keyakinan sederhana: setiap rumah berhak memiliki furnitur yang bercerita. Kami bekerja langsung dengan pengrajin master di Jepara yang telah mengasah keterampilan mereka lintas generasi.
                </p>
                <div class="mt-6 flex flex-wrap gap-6">
                    <div>
                        <p class="font-display text-[clamp(1.8rem,3vw,2.4rem)] leading-none tracking-[-0.02em] text-primary">2013</p>
                        <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/60 mt-1.5">Berdiri</p>
                    </div>
                    <div>
                        <p class="font-display text-[clamp(1.8rem,3vw,2.4rem)] leading-none tracking-[-0.02em] text-primary">100%</p>
                        <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/60 mt-1.5">Direct-to-consumer</p>
                    </div>
                    <div>
                        <p class="font-display text-[clamp(1.8rem,3vw,2.4rem)] leading-none tracking-[-0.02em] text-primary">50%</p>
                        <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/60 mt-1.5">DP awal, lunas saat karya siap</p>
                    </div>
                </div>
            </div>

            <div class="reveal stagger-1 order-1 md:order-2 relative">
                <div class="relative overflow-hidden rounded-2xl min-h-[20rem] md:min-h-[28rem] surface-panel">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1000&q=80"
                         alt="Interior ruang tamu dengan furnitur kayu buatan tangan"
                         class="absolute inset-0 w-full h-full object-cover object-center"
                         loading="eager">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 md:bottom-6 md:left-6">
                        <div class="rounded-2xl bg-black/30 px-5 py-4 backdrop-blur-md inset-ring-soft">
                            <p class="font-body text-body-sm text-white/80">Furnitur bukan sekadar benda. Ia adalah keputusan tentang bagaimana kita ingin tinggal.</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-3 -right-3 w-24 h-24 rounded-2xl bg-secondary/10 border border-secondary/20 hidden md:flex items-center justify-center">
                    <span class="material-symbols-outlined text-[36px] text-secondary/60">handyman</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- MANIFESTO — Full-width editorial --}}
    {{-- ================================================================ --}}
    <section class="section-shell py-12 md:py-20">
        <div class="grid md:grid-cols-[1fr_1.3fr] gap-8 md:gap-16 lg:gap-24">
            <div class="reveal stagger-0">
                <p class="section-kicker mb-4 flex items-center gap-2">
                    <span class="w-6 h-px bg-secondary/40"></span>
                    Filosofi
                </p>
                <h2 class="font-display text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.04] tracking-[-0.03em] text-primary text-balance">
                    Tidak ada dua ruang yang sama,<br>
                    <span class="text-secondary">tidak ada dua karya yang sama.</span>
                </h2>
            </div>
            <div class="reveal stagger-1 space-y-5">
                <p class="font-body text-body-lg leading-relaxed ink-muted text-pretty">
                    Dengan memotong rantai perantara, kami menawarkan furnitur bespoke dengan harga jujur, tanpa mengorbankan kualitas atau desain. Setiap karya dibuat untuk Anda, oleh pengrajin yang peduli.
                </p>
                <p class="font-body text-body-lg leading-relaxed ink-muted text-pretty">
                    Keberlanjutan dan transparansi adalah inti dari proses kami. Kami mendapatkan material premium secara bertanggung jawab, menjaga komunikasi terbuka di setiap tahap, dan berdiri di balik daya tahan karya kami.
                </p>
                <p class="font-body text-body-lg leading-relaxed ink-muted text-pretty">
                    Setiap karya Mebel Maaff adalah perayaan seni Indonesia, dirancang untuk dihargai seumur hidup.
                </p>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- VALUES — 3 pillars --}}
    {{-- ================================================================ --}}
    <section class="bg-surface-container-low py-12 md:py-20">
        <div class="section-shell">
            <div class="reveal stagger-0 max-w-2xl mb-12">
                <p class="section-kicker mb-4 flex items-center gap-2">
                    <span class="w-6 h-px bg-secondary/40"></span>
                    Nilai Kami
                </p>
                <h2 class="font-display text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.04] tracking-[-0.03em] text-primary text-balance">
                    Tiga hal yang tidak pernah kami tawar.
                </h2>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="reveal stagger-0 rounded-2xl surface-panel p-6 md:p-8">
                    <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-[26px] text-secondary">handyman</span>
                    </div>
                    <h3 class="font-display text-headline-sm text-primary">Material Autentik</h3>
                    <p class="mt-3 font-body text-body-md leading-relaxed ink-muted">
                        Kami memilih sendiri hanya kayu jati, mahoni, dan kayu daur ulang premium. Setiap papan diperiksa serat, kekuatan, dan karakternya, sehingga furnitur Anda sama tahan lama dengan indahnya.
                    </p>
                </div>

                <div class="reveal stagger-1 rounded-2xl surface-panel p-6 md:p-8">
                    <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-[26px] text-secondary">visibility</span>
                    </div>
                    <h3 class="font-display text-headline-sm text-primary">Transparansi Langsung</h3>
                    <p class="mt-3 font-body text-body-md leading-relaxed ink-muted">
                        Model D2C kami berarti tanpa markup showroom, tanpa biaya tersembunyi. Anda melihat persis apa yang masuk ke dalam karya Anda: biaya material, tenaga kerja, dan pengiriman.
                    </p>
                </div>

                <div class="reveal stagger-2 rounded-2xl surface-panel p-6 md:p-8">
                    <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-[26px] text-secondary">precision_manufacturing</span>
                    </div>
                    <h3 class="font-display text-headline-sm text-primary">Presisi Artisan</h3>
                    <p class="mt-3 font-body text-body-md leading-relaxed ink-muted">
                        Setiap sambungan dipotong dengan tangan, setiap permukaan diampelas hingga sehalus sutra, setiap finishing diaplikasikan dengan sabar oleh pengrajin yang telah menguasai ilmu kayu lintas generasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- PROCESS — Visual journey --}}
    {{-- ================================================================ --}}
    <section class="section-shell py-12 md:py-20">
        <div class="reveal stagger-0 mb-12">
            <p class="section-kicker mb-4 flex items-center gap-2">
                <span class="w-6 h-px bg-secondary/40"></span>
                Cara Kami Bekerja
            </p>
            <h2 class="font-display text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.04] tracking-[-0.03em] text-primary text-balance">
                Dari diskusi, ke workshop,<br class="hidden sm:block">
                <span class="text-secondary">ke rumah Anda.</span>
            </h2>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            <div class="reveal stagger-0 rounded-2xl surface-panel overflow-hidden group">
                <div class="aspect-[16/10] overflow-hidden bg-surface-container-high">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?auto=format&fit=crop&w=800&q=80"
                         alt="Proses konsultasi desain furnitur"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy">
                </div>
                <div class="p-5 md:p-6">
                    <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center mb-3">
                        <span class="font-label-sm text-[11px] font-bold text-secondary">01</span>
                    </div>
                    <h3 class="font-display text-title-lg text-primary">Diskusi & Rancang</h3>
                    <p class="mt-2 font-body text-body-md leading-relaxed ink-muted">Konsultasikan ukuran, material, dan finishing yang Anda inginkan. Kami bantu arahkan bentuk yang paling pas untuk ruang Anda.</p>
                </div>
            </div>

            <div class="reveal stagger-1 rounded-2xl surface-panel overflow-hidden group md:translate-y-8">
                <div class="aspect-[16/10] overflow-hidden bg-surface-container-high">
                    <img src="https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=800&q=80"
                         alt="Pengrajin kayu di workshop"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy">
                </div>
                <div class="p-5 md:p-6">
                    <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center mb-3">
                        <span class="font-label-sm text-[11px] font-bold text-secondary">02</span>
                    </div>
                    <h3 class="font-display text-title-lg text-primary">Produksi & Pantau</h3>
                    <p class="mt-2 font-body text-body-md leading-relaxed ink-muted">Pengrajin memulai produksi. Anda menerima update foto di setiap tahap: pemotongan, perakitan, finishing, dan quality check.</p>
                </div>
            </div>

            <div class="reveal stagger-2 rounded-2xl surface-panel overflow-hidden group">
                <div class="aspect-[16/10] overflow-hidden bg-surface-container-high">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80"
                         alt="Furnitur dikirim ke rumah pelanggan"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy">
                </div>
                <div class="p-5 md:p-6">
                    <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center mb-3">
                        <span class="font-label-sm text-[11px] font-bold text-secondary">03</span>
                    </div>
                    <h3 class="font-display text-title-lg text-primary">Kirim & Terima</h3>
                    <p class="mt-2 font-body text-body-md leading-relaxed ink-muted">Karya dikirim ke alamat Anda. Pelunasan dilakukan saat pesanan siap diserahterimakan, bukan di awal.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- CTA SECTION --}}
    {{-- ================================================================ --}}
    <section class="bg-primary">
        <div class="section-shell py-14 md:py-20">
            <div class="reveal stagger-0 max-w-3xl mx-auto text-center">
                <h2 class="font-display text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.04] tracking-[-0.03em] text-on-primary text-balance">
                    Siap memulai proyek Anda?
                </h2>
                <p class="mt-5 font-body text-body-lg leading-relaxed text-on-primary/80 text-pretty max-w-2xl mx-auto">
                    Diskusi desain, material, dan pengiriman berjalan di satu jalur komunikasi yang sama. Tidak ada alur yang rumit.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Mebel%20Maaff,%20saya%20ingin%20konsultasi%20furnitur"
                       class="inline-flex items-center gap-2 bg-secondary text-on-secondary px-7 py-4 rounded-xl font-label-md btn-press shadow-[0_12px_36px_rgba(144,76,46,0.32)] hover:opacity-90 transition-all duration-300"
                       target="_blank" rel="noopener">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        Konsultasi via WhatsApp
                    </a>
                    <a href="{{ route('configurator') }}"
                       class="inline-flex items-center gap-2 border border-on-primary/25 text-on-primary px-7 py-4 rounded-xl font-label-md btn-press hover:bg-white/8 transition-all duration-300">
                        <span class="material-symbols-outlined text-[18px]">tune</span>
                        Coba Konfigurator
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
