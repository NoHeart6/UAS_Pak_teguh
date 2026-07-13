@extends('layouts.app')

@section('title', 'Lacak Pesanan - Mebel Maaff')
@section('meta_description', 'Pantau perjalanan pesanan furnitur custom Anda dari workshop hingga pengiriman dengan bukti foto berkala.')

@section('content')
    @php
        $statusFlow = ['pending', 'materials', 'cutting', 'finishing', 'qc', 'ready', 'shipped', 'delivered'];

        $statusMeta = [
            'pending'   => ['label' => 'Pesanan Diterima',      'icon' => 'order_approve',       'desc' => 'Pesanan Anda sudah masuk dan menunggu proses selanjutnya.'],
            'materials' => ['label' => 'Menunggu Bahan',        'icon' => 'inventory_2',         'desc' => 'Bahan baku sedang disiapkan oleh tim workshop.'],
            'cutting'   => ['label' => 'Pemotongan & Perakitan', 'icon' => 'handyman',             'desc' => 'Tahap pemotongan dan perakitan sedang berlangsung.'],
            'finishing' => ['label' => 'Finishing',             'icon' => 'brush',                'desc' => 'Proses finishing akhir sedang dikerjakan.'],
            'qc'        => ['label' => 'Pemeriksaan Kualitas',  'icon' => 'fact_check',           'desc' => 'Produk sedang melalui quality check.'],
            'ready'     => ['label' => 'Siap Kirim',            'icon' => 'inventory',            'desc' => 'Produk siap untuk dikirim ke alamat Anda.'],
            'shipped'   => ['label' => 'Dikirim',               'icon' => 'local_shipping',       'desc' => 'Pesanan sedang dalam perjalanan.'],
            'delivered' => ['label' => 'Terkirim',              'icon' => 'check_circle',         'desc' => 'Pesanan telah sampai di tujuan.'],
        ];

        $materialLabels = ['teak' => 'Jati', 'mahogany' => 'Mahoni'];
        $finishingLabels = ['natural' => 'Natural', 'duco' => 'Duco', 'melamine' => 'Melamine'];
        $productTypeLabels = ['cabinet' => 'Lemari', 'door' => 'Pintu'];
        $waNumber = config('app.wa_number', '6281234567890');

        $orderStatus = $order->status ?? null;
        $currentIndex = $orderStatus ? array_search($orderStatus, $statusFlow) : -1;
    @endphp

    {{-- ================================================================ --}}
    {{-- HERO --}}
    {{-- ================================================================ --}}
    <section class="section-shell pt-8 md:pt-16 pb-8 md:pb-12">
        <div class="grid md:grid-cols-[1.3fr_0.9fr] gap-12 md:gap-16 lg:gap-24 items-start">
            <div class="reveal stagger-0">
                <p class="section-kicker mb-4 flex items-center gap-2">
                    <span class="w-6 h-px bg-secondary/40"></span>
                    Lacak Pesanan
                </p>
                <h1 class="font-display text-[clamp(2.4rem,5vw,4rem)] leading-[0.94] tracking-[-0.035em] text-primary text-balance">
                    Ikuti perjalanan <span class="text-secondary">pesanan Anda.</span>
                </h1>
                <p class="mt-5 font-body text-body-lg leading-relaxed ink-muted text-pretty">
                    Setiap tahap produksi didokumentasikan dengan foto asli dari workshop.
                    Masukkan nomor order atau nomor HP untuk melihat progres.
                </p>

                {{-- Search form --}}
                <form id="tracking-form" action="{{ route('tracking.lookup') }}" method="POST" class="mt-10">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1 group">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-on-surface-variant/40 pointer-events-none transition-colors duration-300 group-focus-within:text-secondary/60">
                                <span class="material-symbols-outlined text-[24px]">travel_explore</span>
                            </span>
                            <input
                                type="text"
                                name="query"
                                id="tracking-query"
                                placeholder="Nomor order, resi, atau nomor HP"
                                required
                                minlength="3"
                                autocomplete="off"
                                class="w-full pl-14 pr-6 py-5 bg-surface-container-lowest border-2 border-outline-variant/60 rounded-2xl font-body text-body-lg text-on-surface placeholder:text-on-surface-variant/30 focus:outline-none focus:ring-2 focus:ring-secondary/30 focus:border-secondary transition-all duration-300"
                            >
                        </div>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-secondary text-on-secondary px-10 py-5 rounded-2xl font-label-md btn-press shadow-[0_12px_36px_rgba(144,76,46,0.24)] hover:shadow-[0_16px_48px_rgba(144,76,46,0.32)] hover:opacity-95 transition-all duration-300 shrink-0 text-base"
                        >
                            Lacak
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </button>
                    </div>

                    <p class="mt-4 font-body text-body-md text-on-surface-variant/50 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        Gunakan nomor order, resi, atau nomor HP yang didaftarkan saat pemesanan.
                    </p>

                    <div id="tracking-error" class="hidden mt-4 rounded-2xl bg-secondary-fixed border border-secondary/20 px-5 py-4 flex items-center gap-2 text-sm text-on-secondary-fixed-variant">
                        <span class="material-symbols-outlined text-[20px] shrink-0">error_outline</span>
                        <span>Pesanan tidak ditemukan. Periksa kembali nomor order, resi, atau nomor HP Anda.</span>
                    </div>
                </form>
            </div>

            <div class="hidden md:block reveal stagger-1 pt-12">
                <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[22px] text-secondary/80">manufacturing</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-primary font-semibold">Dari workshop ke rumah</p>
                            <p class="font-body text-body-sm ink-muted mt-0.5">4 tahap yang bisa dipantau</p>
                        </div>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-secondary/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[14px] text-secondary">inventory_2</span>
                            </span>
                            <span class="font-body text-body-md text-on-surface/80">Bahan baku disiapkan dan diverifikasi oleh tim.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-secondary/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[14px] text-secondary">handyman</span>
                            </span>
                            <span class="font-body text-body-md text-on-surface/80">Pemotongan, perakitan, dan finishing dikerjakan.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-secondary/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[14px] text-secondary">fact_check</span>
                            </span>
                            <span class="font-body text-body-md text-on-surface/80">Quality check sebelum siap dikirim.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-secondary/10 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[14px] text-secondary">local_shipping</span>
                            </span>
                            <span class="font-body text-body-md text-on-surface/80">Dikirim dengan opsi pelunasan saat barang tiba.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- RESULTS --}}
    {{-- ================================================================ --}}
    @if($order ?? false)
        <section class="section-shell pb-16 md:pb-24">

            {{-- Order header --}}
            <div class="reveal stagger-0 rounded-2xl surface-panel overflow-hidden">
                <div class="grid md:grid-cols-[1fr_auto] gap-6 p-6 md:p-8">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-display text-[clamp(1.25rem,2.5vw,1.75rem)] tracking-[-0.02em] text-primary">{{ $order->order_number }}</span>
                            @if($order->resi)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-secondary/10 text-secondary text-[11px] font-mono font-bold tracking-wider border border-secondary/20">
                                    <span class="material-symbols-outlined text-[14px]">local_shipping</span>
                                    {{ $order->resi }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-sm text-[11px] leading-none
                                @switch($order->status)
                                    @case('delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 @break
                                    @case('shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 @break
                                    @case('qc') bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 @break
                                    @case('pending') bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300 @break
                                    @default bg-secondary-fixed text-on-secondary-fixed-variant
                                @endswitch
                            ">
                                <span class="w-1.5 h-1.5 rounded-full
                                    @switch($order->status)
                                        @case('delivered') bg-emerald-500 @break
                                        @case('shipped') bg-blue-500 @break
                                        @case('qc') bg-amber-500 @break
                                        @default bg-current opacity-60
                                    @endswitch
                                "></span>
                                {{ $statusMeta[$order->status]['label'] ?? ucfirst($order->status) }}
                            </span>
                        </div>
                        <p class="font-body text-body-md ink-muted">{{ $statusMeta[$order->status]['desc'] ?? '' }}</p>
                        <div class="flex flex-wrap gap-x-10 gap-y-3 pt-1">
                            <div>
                                <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-1">Nama</p>
                                <p class="font-body text-body-md text-on-surface">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-1">Tanggal Pesan</p>
                                <p class="font-body text-body-md text-on-surface">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            @if(in_array($order->status, ['shipped', 'delivered']))
                            <div>
                                <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-1">Tujuan</p>
                                <p class="font-body text-body-md text-on-surface">{{ $order->city }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-1">No. HP</p>
                                <p class="font-body text-body-md text-on-surface">{{ $order->phone }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-row md:flex-col items-start md:items-end gap-6 md:gap-2 md:text-right shrink-0">
                        <div>
                            <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-0.5">Total Pesanan</p>
                            <p class="font-display text-[clamp(1.3rem,2.8vw,2rem)] tracking-[-0.02em] text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 mb-0.5">DP (50%)</p>
                            <p class="font-display text-title-lg text-secondary">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</p>
                            <p class="font-label-sm text-[11px] text-on-surface-variant/50 mt-0.5">
                                @if($order->status === 'delivered')
                                    Lunas
                                @else
                                    Sisa <span class="font-semibold">Rp {{ number_format($order->total_amount - $order->dp_amount, 0, ',', '.') }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Timeline --}}
            <div class="reveal stagger-1 mt-5 rounded-2xl surface-panel p-6 md:p-8">
                <h3 class="font-label-sm text-[11px] uppercase tracking-[0.1em] text-secondary mb-7">Perjalanan Pesanan</h3>

                <div class="relative">
                    <div class="absolute left-[19px] top-2 bottom-2 w-[2px] bg-outline-variant/30 rounded-full hidden md:block"></div>
                    <div class="absolute left-[19px] top-2 w-[2px] rounded-full hidden md:block bg-secondary transition-all duration-1000 ease-out"
                         style="height: {{ $currentIndex >= 0 ? (($currentIndex + 1) / count($statusFlow)) * 100 : 0 }}%;">
                    </div>

                    <div class="space-y-1 md:space-y-0">
                        @foreach($statusFlow as $i => $stage)
                            @php
                                $isPast = $currentIndex >= $i;
                                $isCurrent = $currentIndex === $i;
                                $stageInfo = $statusMeta[$stage];
                            @endphp
                            <div class="relative flex items-start gap-4 py-3 {{ $isPast ? '' : 'opacity-35' }} transition-all duration-700">
                                <div class="relative z-10 shrink-0 mt-0.5">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500
                                        {{ $isCurrent ? 'bg-secondary text-on-secondary shadow-[0_0_0_5px_rgba(144,76,46,0.12)]' : ($isPast ? 'bg-secondary-fixed text-on-secondary-fixed-variant' : 'bg-surface-container-high text-on-surface-variant/40') }}">
                                        <span class="material-symbols-outlined text-[18px] {{ $isCurrent ? 'icon-fill' : '' }}">{{ $stageInfo['icon'] }}</span>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0 pt-0.5">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <h4 class="font-display text-title-lg leading-snug {{ $isPast ? 'text-primary' : 'text-on-surface-variant/50' }}">
                                            {{ $stageInfo['label'] }}
                                        </h4>
                                        @if($isCurrent)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary/10 text-secondary font-label-sm text-[10px] uppercase tracking-[0.08em]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                                Sedang berlangsung
                                            </span>
                                        @elseif($isPast && $i === count($statusFlow) - 1)
                                            <span class="material-symbols-outlined text-[20px] text-emerald-500">check_circle</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 font-body text-body-md leading-relaxed {{ $isPast ? 'ink-muted' : 'text-on-surface-variant/30' }}">{{ $stageInfo['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Workshop updates --}}
            @if($order->trackingUpdates->isNotEmpty())
                <div class="reveal stagger-2 mt-5">
                    <h3 class="font-label-sm text-[11px] uppercase tracking-[0.1em] text-secondary mb-5">Update dari Workshop</h3>
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($order->trackingUpdates as $update)
                            <div class="rounded-2xl surface-panel overflow-hidden hover-lift-soft transition-all duration-300 group">
                                @if($update->photo_url)
                                    <div class="aspect-[4/3] overflow-hidden bg-surface-container-high">
                                        <img
                                            src="{{ $update->photo_url }}"
                                            alt="Dokumentasi progres {{ $statusMeta[$update->stage]['label'] ?? '' }}"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-[4/3] bg-surface-container-high flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[40px] text-outline-variant/50">image</span>
                                    </div>
                                @endif
                                <div class="p-5">
                                    <div class="flex items-center gap-2.5 mb-2.5">
                                        <span class="font-label-sm text-[10px] uppercase tracking-[0.08em] text-secondary font-semibold">
                                            {{ $statusMeta[$update->stage]['label'] ?? $update->stage }}
                                        </span>
                                        <span class="w-1 h-1 rounded-full bg-outline-variant/40"></span>
                                        <span class="font-label-sm text-[11px] text-on-surface-variant/50">{{ $update->created_at->format('d M Y') }}</span>
                                    </div>
                                    @if($update->description)
                                        <p class="font-body text-body-md ink-muted leading-relaxed">{{ $update->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Order items --}}
            @if($order->items->isNotEmpty())
                <div class="reveal stagger-2 mt-5 rounded-2xl surface-panel p-6 md:p-8">
                    <h3 class="font-label-sm text-[11px] uppercase tracking-[0.1em] text-secondary mb-5">Detail Pesanan</h3>
                    <div class="overflow-x-auto scrollbar-hide -mx-2">
                        <table class="w-full text-left min-w-[36rem]">
                            <thead>
                                <tr class="border-b border-outline-variant/40">
                                    <th class="pb-3 px-2 font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 first:pl-0">Produk</th>
                                    <th class="pb-3 px-2 font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50">Ukuran</th>
                                    <th class="pb-3 px-2 font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50">Bahan</th>
                                    <th class="pb-3 px-2 font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50">Finishing</th>
                                    <th class="pb-3 px-2 font-label-sm text-[10px] uppercase tracking-[0.1em] text-on-surface-variant/50 text-right">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr class="border-b border-outline-variant/10 last:border-0">
                                        <td class="py-4 px-2 first:pl-0 font-body text-body-md text-on-surface">
                                            {{ $productTypeLabels[$item->product_type] ?? $item->product_type }}
                                            <span class="text-on-surface-variant/50 font-label-sm">×{{ $item->quantity }}</span>
                                        </td>
                                        <td class="py-4 px-2 font-body text-body-md text-on-surface/70">{{ $item->length_cm }}×{{ $item->width_cm }}×{{ $item->thickness_cm }} cm</td>
                                        <td class="py-4 px-2 font-body text-body-md text-on-surface/70">{{ $materialLabels[$item->material] ?? $item->material }}</td>
                                        <td class="py-4 px-2 font-body text-body-md text-on-surface/70">{{ $finishingLabels[$item->finishing] ?? $item->finishing }}</td>
                                        <td class="py-4 px-2 last:pr-0 font-display text-title-lg text-primary text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($order->shipping_cost)
                        <div class="mt-5 pt-5 border-t border-outline-variant/40 flex justify-between items-center">
                            <span class="font-body text-body-md ink-muted">Ongkos Kirim</span>
                            <span class="font-display text-title-lg text-primary">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="mt-4 pt-4 border-t border-outline-variant/40 flex justify-between items-center">
                        <span class="font-body text-body-md text-on-surface font-semibold">Total Keseluruhan</span>
                        <span class="font-display text-[clamp(1.2rem,2.5vw,1.8rem)] text-primary font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif

            {{-- Shipping info --}}
            @if(in_array($order->status, ['shipped', 'delivered']))
                <div class="reveal stagger-2 mt-5 rounded-2xl surface-panel p-6 md:p-8">
                    <div class="flex items-start gap-4">
                        <span class="material-symbols-outlined text-secondary text-[26px] shrink-0 mt-0.5">local_shipping</span>
                        <div class="flex-1">
                            <h3 class="font-display text-headline-sm text-primary">Informasi Pengiriman</h3>
                            <p class="mt-1.5 font-body text-body-md ink-muted">
                                Pesanan Anda sudah {{ $order->status === 'delivered' ? 'sampai di tujuan' : 'dalam perjalanan' }}.
                            </p>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                @if($order->shipping_address)
                                    <div class="rounded-xl bg-surface-container-low p-4 border border-outline-variant/30">
                                        <p class="font-label-sm text-[10px] uppercase tracking-[0.08em] text-on-surface-variant/50 mb-1">Alamat</p>
                                        <p class="font-body text-body-md text-on-surface">{{ $order->shipping_address }}</p>
                                        <p class="font-body text-body-sm text-on-surface-variant/60">{{ $order->city }}</p>
                                    </div>
                                @endif
                                @if($order->shipping_cost)
                                    <div class="rounded-xl bg-surface-container-low p-4 border border-outline-variant/30">
                                        <p class="font-label-sm text-[10px] uppercase tracking-[0.08em] text-on-surface-variant/50 mb-1">Biaya Kirim</p>
                                        <p class="font-display text-title-lg text-primary">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Actions --}}
            <div class="reveal stagger-3 mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('tracking') }}"
                   class="inline-flex items-center gap-2 border border-outline-variant/60 bg-surface-container-lowest text-primary px-5 py-3.5 rounded-xl font-label-md btn-press hover:bg-surface-container transition-colors duration-300">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Lacak pesanan lain
                </a>
                <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Mebel%20Maaff,%20saya%20ingin%20bertanya%20tentang%20pesanan%20{{ urlencode($order->order_number) }}"
                   class="inline-flex items-center gap-2 bg-secondary text-on-secondary px-5 py-3.5 rounded-xl font-label-md btn-press shadow-[0_8px_24px_rgba(144,76,46,0.2)] hover:opacity-90 transition-all duration-300"
                   target="_blank" rel="noopener">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    Tanya via WhatsApp
                </a>
            </div>
        </section>

    {{-- ================================================================ --}}
    {{-- EMPTY STATE --}}
    {{-- ================================================================ --}}
    @else
        <section class="section-shell pb-20 md:pb-32">
            <div class="grid md:grid-cols-[1.3fr_0.9fr] gap-10 md:gap-16 lg:gap-20 items-start">
                <div class="reveal stagger-2">
                    <div class="w-20 h-20 rounded-[1.25rem] bg-secondary/10 flex items-center justify-center mb-8">
                        <span class="material-symbols-outlined text-[44px] text-secondary/80">travel_explore</span>
                    </div>

                    <h2 class="font-display text-[clamp(1.8rem,3.8vw,3rem)] leading-[1.04] tracking-[-0.03em] text-primary text-balance">
                        Mulai dengan nomor order<br class="hidden sm:block">
                        atau nomor HP Anda.
                    </h2>

                    <p class="mt-5 font-body text-body-lg leading-relaxed ink-muted text-pretty">
                        Setelah pesanan masuk, setiap tahap dari pemotongan hingga pengiriman bisa dipantau langsung dari halaman ini. Cukup masukkan nomor order atau nomor HP yang didaftarkan saat pemesanan.
                    </p>
                </div>

                <div class="reveal stagger-3 grid gap-3">
                    <div class="rounded-xl border border-outline-variant/40 bg-surface-container-lowest p-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px] text-secondary">handyman</span>
                            </div>
                            <div>
                                <p class="font-body text-body-md text-on-surface font-medium">Pemotongan & Perakitan</p>
                                <p class="font-body text-body-sm ink-muted mt-0.5">Update saat bahan masuk tahap produksi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-outline-variant/40 bg-surface-container-lowest p-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px] text-secondary">brush</span>
                            </div>
                            <div>
                                <p class="font-body text-body-md text-on-surface font-medium">Finishing & Quality Check</p>
                                <p class="font-body text-body-sm ink-muted mt-0.5">Dokumentasi hasil akhir sebelum dikirim.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-outline-variant/40 bg-surface-container-lowest p-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px] text-secondary">local_shipping</span>
                            </div>
                            <div>
                                <p class="font-body text-body-md text-on-surface font-medium">Pengiriman & Pelunasan</p>
                                <p class="font-body text-body-sm ink-muted mt-0.5">Info status sampai barang diterima.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-outline-variant/40 bg-surface-container-lowest p-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px] text-secondary">photo_camera</span>
                            </div>
                            <div>
                                <p class="font-body text-body-md text-on-surface font-medium">Dokumentasi Foto</p>
                                <p class="font-body text-body-sm ink-muted mt-0.5">Setiap tahap difoto dari workshop.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('tracking-form');
    if (!form) return;
    var input = document.getElementById('tracking-query');
    var errorEl = document.getElementById('tracking-error');
    var submitBtn = form.querySelector('button[type="submit"]');

    input.addEventListener('input', function () {
        input.classList.remove('border-secondary', 'ring-2', 'ring-secondary/20');
        if (errorEl) errorEl.classList.add('hidden');
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var query = input.value.trim();

        if (query.length < 3) {
            input.classList.add('border-secondary', 'ring-2', 'ring-secondary/20');
            input.focus();
            return;
        }
        input.classList.remove('border-secondary', 'ring-2', 'ring-secondary/20');
        if (errorEl) errorEl.classList.add('hidden');

        var originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin inline-block">progress_activity</span> Mencari...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: new URLSearchParams(new FormData(form)).toString(),
        })
        .then(function (res) {
            if (!res.ok) throw new Error('not-found');
            return res.json();
        })
        .then(function (data) {
            if (data.success && data.order) {
                window.location.href = '/tracking/' + data.order.id;
            } else {
                throw new Error('not-found');
            }
        })
        .catch(function () {
            input.classList.add('border-secondary', 'ring-2', 'ring-secondary/20');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            if (errorEl) {
                errorEl.classList.remove('hidden');
                errorEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });
});
</script>
@endpush
