@extends('admin.layout')

@section('title', 'Pesanan')
@section('icon', 'orders')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="text-[24px] font-semibold text-primary tracking-tight">Pesanan</h1>
            <p class="text-[14px] text-on-surface-variant/70 mt-0.5">Kelola dan pantau semua pesanan pelanggan</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.create') }}"
               class="inline-flex items-center gap-1.5 bg-secondary text-on-secondary px-4 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press shadow-sm">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Tambah Pesanan
            </a>
            <span class="text-[13px] text-on-surface-variant/50 bg-surface-container px-3 py-1.5 rounded-lg font-medium">
                {{ $orders->total() }} total
            </span>
        </div>
    </div>

    {{-- Quick status summary --}}
    @php
        $statusColors = [
            'pending' => 'bg-amber-500', 'materials' => 'bg-orange-600', 'cutting' => 'bg-sky-600',
            'finishing' => 'bg-rose-600', 'qc' => 'bg-violet-600', 'ready' => 'bg-emerald-600',
            'shipped' => 'bg-blue-600', 'delivered' => 'bg-green-600',
        ];
    @endphp
    @if($orders->total() > 0)
        <div class="flex items-center gap-2 mb-5 flex-wrap">
            <span class="text-[12px] font-medium text-on-surface-variant/60 mr-1">Filter:</span>
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-medium border border-card-border bg-card-bg text-on-surface-variant hover:bg-surface-container transition-all {{ !request('status') ? 'ring-2 ring-secondary/30 border-secondary/40' : '' }}">
                Semua
                <span class="text-[11px] opacity-60">({{ $orders->total() }})</span>
            </a>
            @foreach($statuses as $key => $label)
                @php $count = \App\Models\Order::where('status', $key)->count(); @endphp
                @if($count > 0)
                    <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-medium border border-card-border bg-card-bg text-on-surface-variant hover:bg-surface-container transition-all {{ request('status') === $key ? 'ring-2 ring-secondary/30 border-secondary/40' : '' }}">
                        <span class="w-2 h-2 rounded-full {{ $statusColors[$key] ?? 'bg-gray-400' }}"></span>
                        {{ $label }}
                        <span class="text-[11px] opacity-60">({{ $count }})</span>
                    </a>
                @endif
            @endforeach
        </div>
    @endif

    {{-- Table --}}
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="admin-table-header">
                    <tr>
                        <th class="pl-5">No. Pesanan</th>
                        <th class="hidden lg:table-cell">Resi</th>
                        <th>Pelanggan</th>
                        <th class="hidden md:table-cell">Total</th>
                        <th class="hidden lg:table-cell">DP</th>
                        <th>Status</th>
                        <th class="hidden md:table-cell">Kota</th>
                        <th class="hidden md:table-cell">Tgl</th>
                        <th class="pr-5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-card-border">
                    @forelse($orders as $order)
                        <tr class="hover:bg-surface-container-low/60 transition-colors group">
                            <td class="pl-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-primary/8 text-primary flex items-center justify-center text-[12px] font-bold font-mono shrink-0">
                                        {{ substr($order->order_number, -3) }}
                                    </div>
                                    <span class="text-[14px] text-on-surface font-semibold">{{ $order->order_number }}</span>
                                </div>
                            </td>
                            <td class="py-4 hidden lg:table-cell">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-secondary/8 text-secondary text-[12px] font-mono font-semibold tracking-tight">
                                    <span class="material-symbols-outlined text-[12px]">local_shipping</span>
                                    {{ $order->resi ?? '—' }}
                                </span>
                            </td>
                            <td class="py-4">
                                <p class="text-[14px] text-on-surface font-medium truncate max-w-[160px]">{{ $order->customer_name }}</p>
                                <p class="text-[12px] text-on-surface-variant/60 truncate max-w-[160px]">{{ $order->phone }}</p>
                            </td>
                            <td class="py-4 text-[14px] text-primary font-semibold hidden md:table-cell">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 text-[13px] text-on-surface-variant/70 hidden lg:table-cell">
                                Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                @php
                                    $style = match($order->status) {
                                        'pending' => 'border-amber-200/50 text-amber-800 bg-amber-50',
                                        'materials' => 'border-orange-200/50 text-orange-800 bg-orange-50',
                                        'cutting' => 'border-sky-200/50 text-sky-800 bg-sky-50',
                                        'finishing' => 'border-rose-200/50 text-rose-800 bg-rose-50',
                                        'qc' => 'border-violet-200/50 text-violet-800 bg-violet-50',
                                        'ready' => 'border-emerald-200/50 text-emerald-800 bg-emerald-50',
                                        'shipped' => 'border-blue-200/50 text-blue-800 bg-blue-50',
                                        'delivered' => 'border-green-200/50 text-green-800 bg-green-50',
                                        default => 'border-gray-200 text-gray-700 bg-gray-50'
                                    };
                                @endphp
                                <span class="status-badge {{ $style }}">
                                    {{ $statuses[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="py-4 text-[13px] text-on-surface-variant/70 hidden md:table-cell">{{ $order->city }}</td>
                            <td class="py-4 text-[12px] text-on-surface-variant/60 hidden md:table-cell whitespace-nowrap">{{ $order->created_at->isoFormat('D MMM YYYY') }}</td>
                            <td class="pr-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-flex items-center gap-1.5 text-secondary text-[12px] font-semibold opacity-0 group-hover:opacity-100 transition-all duration-200 hover:gap-2">
                                        Detail
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="inline"
                                          onsubmit="return confirm('PERMANEN. Hapus pesanan #{{ $order->order_number }} ({{ $order->customer_name }})?\n\nTindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-7 h-7 rounded-md text-red-600 hover:bg-red-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all"
                                                title="Hapus pesanan">
                                            <span class="material-symbols-outlined text-[15px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                                <span class="text-[12px] text-on-surface-variant/40 md:hidden group-hover:hidden">&#8594;</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state py-16">
                                    <span class="empty-state-icon !text-[3rem] material-symbols-outlined">inbox</span>
                                    <p class="empty-state-title">Pesanan tidak ditemukan</p>
                                    <p class="empty-state-desc">Coba ubah kata kunci atau filter status</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if(method_exists($orders, 'links'))
        <div class="mt-5">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
