@extends('admin.layout')

@section('title', 'Produksi')
@section('icon', 'precision_manufacturing')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[22px] font-semibold text-primary tracking-tight">Dashboard Produksi</h1>
            <p class="text-[14px] text-on-surface-variant mt-0.5">{{ now()->isoFormat('D MMMM YYYY HH:mm') }}</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-3 md:grid-cols-6 gap-2 md:gap-3 mb-6">
        <div class="kpi-card text-center">
            <p class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider">Total</p>
            <p class="text-[24px] font-semibold text-primary leading-none mt-1.5">{{ $stats['total'] }}</p>
        </div>
        <div class="kpi-card text-center border-amber-200" style="background:#fef5e7;">
            <p class="text-[11px] font-semibold text-amber-800 uppercase tracking-wider">Menunggu</p>
            <p class="text-[24px] font-semibold text-amber-900 leading-none mt-1.5">{{ $stats['pending'] }}</p>
        </div>
        <div class="kpi-card text-center border-sky-200" style="background:#ecf5fa;">
            <p class="text-[11px] font-semibold text-sky-800 uppercase tracking-wider">Produksi</p>
            <p class="text-[24px] font-semibold text-sky-900 leading-none mt-1.5">{{ $stats['production'] }}</p>
        </div>
        <div class="kpi-card text-center border-violet-200" style="background:#f2edf8;">
            <p class="text-[11px] font-semibold text-violet-800 uppercase tracking-wider">QC</p>
            <p class="text-[24px] font-semibold text-violet-900 leading-none mt-1.5">{{ $stats['qc'] }}</p>
        </div>
        <div class="kpi-card text-center border-emerald-200" style="background:#e3f1ea;">
            <p class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider">Siap Kirim</p>
            <p class="text-[24px] font-semibold text-emerald-900 leading-none mt-1.5">{{ $stats['ready'] }}</p>
        </div>
        <div class="kpi-card text-center border-green-200" style="background:#e3f0e8;">
            <p class="text-[11px] font-semibold text-green-800 uppercase tracking-wider">Terkirim</p>
            <p class="text-[24px] font-semibold text-green-900 leading-none mt-1.5">{{ $stats['delivered'] }}</p>
        </div>
    </div>

    {{-- Legend --}}
    <div class="flex items-center flex-wrap gap-4 mb-4 text-[12px] text-on-surface-variant">
        <span class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
            Saat Ini
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            Selesai
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-surface-container border border-card-border"></span>
            Belum
        </span>
    </div>

    @php
        $steps = [
            'pending'   => ['label' => 'Menunggu',       'icon' => 'schedule'],
            'materials' => ['label' => 'Bahan',          'icon' => 'inventory_2'],
            'cutting'   => ['label' => 'Potong & Rakit', 'icon' => 'content_cut'],
            'finishing' => ['label' => 'Finishing',      'icon' => 'brush'],
            'qc'        => ['label' => 'QC',             'icon' => 'checklist'],
            'ready'     => ['label' => 'Siap Kirim',     'icon' => 'local_shipping'],
            'shipped'   => ['label' => 'Dikirim',        'icon' => 'send'],
            'delivered' => ['label' => 'Terkirim',       'icon' => 'house'],
        ];
        $stepKeys = array_keys($steps);
        function stepStatusContra($orderStatus, $stepKey) {
            $orderIdx = array_search($orderStatus, ['pending','materials','cutting','finishing','qc','ready','shipped','delivered']);
            $stepIdx = array_search($stepKey, ['pending','materials','cutting','finishing','qc','ready','shipped','delivered']);
            if ($orderIdx === false || $orderIdx === null) return 'pipeline-step-pending';
            if ($stepIdx < $orderIdx) return 'pipeline-step-done';
            if ($stepIdx === $orderIdx) return 'pipeline-step-active';
            return 'pipeline-step-pending';
        }
    @endphp

    {{-- Orders --}}
    @forelse($orders as $order)
        <div class="admin-card p-4 mb-3 hover:shadow-md transition-shadow">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                {{-- Info --}}
                <div class="md:col-span-3">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-[14px] text-secondary font-semibold hover:underline">{{ $order->order_number }}</a>
                    <p class="text-[12px] text-on-surface-variant">{{ $order->customer_name }}</p>
                    <p class="text-[11px] text-on-surface-variant/60">{{ $order->city }} &middot; {{ $order->created_at->isoFormat('D/M/YYYY') }}</p>
                </div>

                {{-- Items --}}
                <div class="md:col-span-3">
                    @foreach($order->items as $item)
                        <div class="text-[12px] text-on-surface-variant">{{ ucfirst($item->product_type) }} ({{ $item->length_cm }}x{{ $item->width_cm }}cm)</div>
                    @endforeach
                </div>

                {{-- Pipeline --}}
                <div class="md:col-span-4">
                    <div class="flex">
                        @foreach($steps as $key => $step)
                            <div class="pipeline-step {{ stepStatusContra($order->status, $key) }}">
                                <span class="material-symbols-outlined text-[12px]">{{ $step['icon'] }}</span>
                                <span class="hidden sm:inline">{{ $step['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Action --}}
                <div class="md:col-span-2 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="inline-flex items-center gap-1 text-secondary text-[12px] font-medium hover:underline">
                        Detail
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="admin-card p-10 text-center">
            <span class="material-symbols-outlined text-[48px] opacity-30 text-on-surface-variant mb-2">inbox</span>
            <p class="text-[15px] font-medium text-on-surface-variant">Belum ada pesanan</p>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
