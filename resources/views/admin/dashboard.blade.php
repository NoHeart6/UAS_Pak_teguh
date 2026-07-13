@extends('admin.layout')

@section('title', 'Dashboard')
@section('icon', 'dashboard')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="text-[24px] font-semibold text-primary tracking-tight">Selamat datang kembali</h1>
            <p class="text-[14px] text-on-surface-variant/70 mt-0.5">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-1.5 bg-primary text-on-primary px-4 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Pesanan Baru
            </a>
            <a href="{{ route('tracking') }}" target="_blank"
               class="inline-flex items-center gap-1.5 border border-card-border text-on-surface-variant px-4 py-2 rounded-lg text-[13px] font-medium hover:bg-surface-container transition-all">
                <span class="material-symbols-outlined text-[16px]">search</span>
                Lacak
            </a>
        </div>
    </div>

    {{-- Stalled alert --}}
    @if(($stalledOrders ?? 0) > 0)
        <div class="flex items-center gap-3 px-4 py-3 mb-6 rounded-xl bg-amber-50 text-amber-800 border border-amber-200/80 text-[14px] shadow-sm">
            <span class="material-symbols-outlined text-[20px] shrink-0">warning</span>
            <span class="flex-1"><strong class="font-semibold">{{ $stalledOrders }} pesanan</strong> tidak ada update &gt; 3 hari. <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="underline font-medium hover:text-amber-900">Tinjau</a></span>
            <button onclick="this.parentElement.remove()" class="p-1 hover:opacity-70 transition-opacity shrink-0" aria-label="Tutup">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    {{-- ==================================================================== --}}
    {{-- ROW 1: KPI CARDS                                                 --}}
    {{-- ==================================================================== --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-7">

        {{-- Revenue --}}
        <div class="kpi-card kpi-card-revenue">
            <div class="flex items-start justify-between mb-3 relative">
                <span class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Pendapatan</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px] icon-fill">trending_up</span>
                </span>
            </div>
            <div class="relative">
                <p class="text-[28px] font-bold text-primary leading-none tracking-tight">Rp{{ number_format($revenueMTD, 0, ',', '.') }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                        <span class="material-symbols-outlined text-[12px] icon-fill">trending_up</span>
                        Bulan ini
                    </span>
                </div>
            </div>
        </div>

        {{-- Orders --}}
        <div class="kpi-card kpi-card-orders">
            <div class="flex items-start justify-between mb-3 relative">
                <span class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Pesanan</span>
                <span class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px] icon-fill">orders</span>
                </span>
            </div>
            <div class="relative">
                <p class="text-[28px] font-bold text-primary leading-none tracking-tight">{{ $totalOrders }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-[12px] text-on-surface-variant/70">
                        <strong class="text-amber-700 font-semibold">{{ $pendingOrders }}</strong> menunggu
                    </span>
                </div>
            </div>
        </div>

        {{-- Production --}}
        <div class="kpi-card kpi-card-production">
            <div class="flex items-start justify-between mb-3 relative">
                <span class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Produksi</span>
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px] icon-fill">precision_manufacturing</span>
                </span>
            </div>
            <div class="relative">
                <p class="text-[28px] font-bold text-primary leading-none tracking-tight">{{ $productionOrders }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-[12px] text-on-surface-variant/70">
                        <strong class="text-violet-700 font-semibold">{{ $qcOrders }}</strong> di QC
                    </span>
                </div>
            </div>
        </div>

        {{-- DP Rate --}}
        <div class="kpi-card kpi-card-dp">
            <div class="flex items-start justify-between mb-3 relative">
                <span class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">DP Terkumpul</span>
                <span class="w-9 h-9 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px] icon-fill">account_balance</span>
                </span>
            </div>
            <div class="relative">
                <p class="text-[28px] font-bold text-primary leading-none tracking-tight">{{ $dpCollectionRate }}%</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-[12px] text-on-surface-variant/70">
                        <strong class="text-emerald-700 font-semibold">{{ $readyOrders }}</strong> siap kirim
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================================================================== --}}
    {{-- ROW 2: PIPELINE + RECENT ORDERS                                     --}}
    {{-- ==================================================================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-7">

        {{-- Pipeline — 3/5 width --}}
        <div class="lg:col-span-3 admin-card p-5">
            <h2 class="section-heading">
                <span class="material-symbols-outlined text-[18px] text-secondary">stacked_bar_chart</span>
                Pipeline Produksi
            </h2>
            <div class="space-y-2.5">
                @php
                    $statusOrder = ['pending', 'materials', 'cutting', 'finishing', 'qc', 'ready', 'shipped', 'delivered'];
                    $barColors = [
                        'pending' => 'bg-amber-500',
                        'materials' => 'bg-orange-600',
                        'cutting' => 'bg-sky-600',
                        'finishing' => 'bg-rose-600',
                        'qc' => 'bg-violet-600',
                        'ready' => 'bg-emerald-600',
                        'shipped' => 'bg-blue-600',
                        'delivered' => 'bg-green-600',
                    ];
                    $maxCount = max($statusFunnel->pluck('count')->merge([1])->max(), 1);
                @endphp
                @foreach($statusOrder as $st)
                    @php
                        $count = $statusFunnel->where('status', $st)->first()->count ?? 0;
                        $pct = max(round(($count / $maxCount) * 100), 2);
                    @endphp
                    <div class="flex items-center gap-3 group">
                        <span class="w-[135px] text-[12px] text-on-surface-variant/80 text-right shrink-0 truncate font-medium">{{ $statusLabels[$st] ?? $st }}</span>
                        <div class="flex-1 h-6 rounded-full bg-surface-container overflow-hidden relative">
                            <div class="h-full rounded-full {{ $barColors[$st] ?? 'bg-primary' }} transition-all duration-700 ease-out flex items-center justify-end px-2 relative"
                                 style="width: {{ $pct }}%">
                                @if($count > 0)
                                    <span class="text-[11px] text-white font-bold drop-shadow-sm relative z-10">{{ $count }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="w-5 text-[11px] text-on-surface-variant/50 text-right shrink-0 font-mono">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent orders — 2/5 width --}}
        <div class="lg:col-span-2 admin-card overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-card-border flex items-center justify-between">
                <h2 class="section-heading !mb-0 !gap-2">
                    <span class="material-symbols-outlined text-[18px] text-secondary">receipt_long</span>
                    Pesanan Terbaru
                </h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[12px] font-medium text-secondary hover:text-secondary/80 transition-colors">Semua</a>
            </div>
            <div class="divide-y divide-card-border flex-1">
                @forelse($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-surface-container-low/60 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-primary/8 text-primary flex items-center justify-center shrink-0 text-[13px] font-bold font-mono">
                            {{ $loop->iteration }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-[14px] text-on-surface font-semibold truncate group-hover:text-secondary transition-colors">{{ $order->order_number }}</p>
                            </div>
                            <p class="text-[12px] text-on-surface-variant/70 truncate">{{ $order->customer_name }} &middot; {{ $order->city }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[14px] text-primary font-bold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <p class="text-[11px] text-on-surface-variant/50">{{ $order->created_at->isoFormat('D MMM') }}</p>
                        </div>
                    </a>
                @empty
                    <div class="empty-state flex-1">
                        <span class="empty-state-icon material-symbols-outlined">inbox</span>
                        <p class="empty-state-title">Belum ada pesanan</p>
                        <p class="empty-state-desc">Pesanan baru akan muncul di sini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ==================================================================== --}}
    {{-- ROW 3: REVENUE TREND + CITY + PRODUCT MIX                            --}}
    {{-- ==================================================================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Revenue Trend --}}
        <div class="admin-card p-5">
            <h2 class="section-heading">
                <span class="material-symbols-outlined text-[18px] text-secondary">bar_chart</span>
                Tren Pendapatan
            </h2>
            @if($revenueTrend->count() > 0)
                <div class="space-y-2">
                    @foreach($revenueTrend as $rt)
                        <div class="flex items-center justify-between py-2 border-b border-card-border/60 last:border-0 group hover:bg-surface-container-low/30 -mx-1 px-1 rounded-lg transition-colors">
                            <span class="text-[12px] text-on-surface-variant/70 font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $rt->month)->isoFormat('MMM YYYY') }}</span>
                            <div class="text-right">
                                <span class="text-[14px] text-primary font-semibold">Rp{{ number_format($rt->revenue, 0, ',', '.') }}</span>
                                <span class="text-[11px] text-on-surface-variant/50 ml-1.5">({{ $rt->order_count }})</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-state-icon material-symbols-outlined">bar_chart</span>
                    <p class="empty-state-title">Data pendapatan</p>
                    <p class="empty-state-desc">Akan muncul setelah ada pesanan</p>
                </div>
            @endif
        </div>

        {{-- City --}}
        <div class="admin-card p-5">
            <h2 class="section-heading">
                <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                Kota Pengiriman
            </h2>
            @if($cityStats->count() > 0)
                @php $maxCity = max($cityStats->pluck('order_count')->merge([1])->max(), 1); @endphp
                <div class="space-y-2.5">
                    @foreach($cityStats->take(6) as $cs)
                        <div class="flex items-center gap-3 group">
                            <span class="w-[90px] text-[12px] text-on-surface-variant/80 truncate shrink-0 font-medium">{{ $cs->city }}</span>
                            <div class="flex-1 h-5 rounded-full bg-surface-container overflow-hidden">
                                <div class="h-full rounded-full bg-secondary/60 transition-all duration-500 group-hover:bg-secondary/80"
                                     style="width: {{ max(round(($cs->order_count / $maxCity) * 100), 5) }}%"></div>
                            </div>
                            <span class="text-[12px] text-on-surface-variant/60 w-6 text-right shrink-0 font-mono font-medium">{{ $cs->order_count }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-state-icon material-symbols-outlined">map</span>
                    <p class="empty-state-title">Belum ada data kota</p>
                    <p class="empty-state-desc">Data akan muncul setelah ada pengiriman</p>
                </div>
            @endif
        </div>

        {{-- Product Mix --}}
        <div class="admin-card p-5">
            <h2 class="section-heading">
                <span class="material-symbols-outlined text-[18px] text-secondary">category</span>
                Produk Terlaris
            </h2>
            @if($productMix->count() > 0)
                <div class="space-y-1.5">
                    @foreach($productMix->take(5) as $pm)
                        <div class="flex items-center justify-between py-2 border-b border-card-border/60 last:border-0 group hover:bg-surface-container-low/30 -mx-1 px-1 rounded-lg transition-colors">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant/40">
                                    {{ $pm->product_type === 'cabinet' || $pm->product_type === 'lemari' ? 'deck' : 'door_front' }}
                                </span>
                                <div>
                                    <p class="text-[13px] text-on-surface font-medium leading-tight">{{ ucfirst($pm->product_type) }}</p>
                                    <p class="text-[11px] text-on-surface-variant/60">{{ $pm->material }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[14px] text-primary font-bold">{{ $pm->item_count }}</span>
                                <span class="text-[11px] text-on-surface-variant/50 ml-1">terjual</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-state-icon material-symbols-outlined">inventory_2</span>
                    <p class="empty-state-title">Belum ada data produk</p>
                    <p class="empty-state-desc">Data akan muncul setelah ada pesanan</p>
                </div>
            @endif
        </div>
    </div>
@endsection
