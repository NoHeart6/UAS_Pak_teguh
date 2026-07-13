@extends('admin.layout')

@section('title', 'Pengaturan Harga')
@section('icon', 'price_change')

@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant/70 hover:text-secondary transition-colors">Dashboard</a>
    <span class="material-symbols-outlined text-[14px] text-on-surface-variant/30">chevron_right</span>
    <span class="text-on-surface font-semibold">Pengaturan Harga</span>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="text-[24px] font-semibold text-primary tracking-tight">Pengaturan Harga</h1>
            <p class="text-[14px] text-on-surface-variant/70 mt-0.5">Kelola harga material, finishing, jasa, dan batas dimensi configurator.</p>
        </div>
        <a href="{{ route('admin.shipping.index') }}"
           class="inline-flex items-center gap-1.5 border border-card-border text-on-surface-variant px-3.5 py-2 rounded-lg text-[12px] font-medium hover:bg-surface-container transition-all btn-press">
            <span class="material-symbols-outlined text-[16px]">local_shipping</span>
            Kelola Ongkos Kirim
        </a>
    </div>

    <form method="POST" action="{{ route('admin.pricing.update') }}">
        @csrf
        @method('PUT')

        @foreach($groupMeta as $groupKey => $meta)
            @php $rows = $grouped[$groupKey] ?? []; @endphp
            @if(empty($rows)) @continue @endif

            <div class="admin-card mb-5 overflow-hidden">
                <div class="px-5 py-4 border-b border-card-border flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">{{ $meta['icon'] }}</span>
                    </span>
                    <div class="flex-1">
                        <h2 class="text-[15px] font-semibold text-primary">{{ $meta['title'] }}</h2>
                        <p class="text-[12px] text-on-surface-variant/60 mt-0.5">{{ $meta['desc'] }}</p>
                    </div>
                </div>
                <div class="divide-y divide-card-border">
                    @foreach($rows as $row)
                        <div class="grid grid-cols-1 md:grid-cols-[1.4fr_2fr_2.4fr] gap-4 px-5 py-4 items-start hover:bg-surface-container-low/40 transition-colors">
                            <div>
                                <p class="text-[14px] font-semibold text-on-surface">{{ $row['label'] }}</p>
                                <p class="text-[11px] font-mono text-on-surface-variant/40 mt-0.5">{{ $row['key'] }}</p>
                                @if($row['description'])
                                    <p class="text-[12px] text-on-surface-variant/70 mt-1.5 leading-relaxed">{{ $row['description'] }}</p>
                                @endif
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em] mb-1.5">Nilai</label>
                                <div class="relative">
                                    @if($row['type'] === 'boolean')
                                        {{-- Boolean: on/off switch --}}
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="hidden" name="settings[{{ $row['id'] }}]" value="0">
                                            <input type="checkbox" name="settings[{{ $row['id'] }}]" value="1" {{ $row['value'] ? 'checked' : '' }}
                                                   class="w-4 h-4 rounded border-card-border text-secondary focus:ring-secondary/30 cursor-pointer">
                                            <span class="text-[13px] text-on-surface">Aktif</span>
                                        </label>
                                    @else
                                        <input type="number" step="any" min="0"
                                               name="settings[{{ $row['id'] }}]"
                                               value="{{ $row['value'] }}"
                                               class="filter-input pr-16 font-mono"
                                               @if($row['type'] === 'integer') step="1" @endif>
                                        @if($row['unit'])
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-on-surface-variant/50 font-mono pointer-events-none">{{ $row['unit'] }}</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="hidden md:flex items-center gap-2 text-[12px] text-on-surface-variant/50">
                                <span class="material-symbols-outlined text-[14px]">info</span>
                                <span>Disimpan sebagai <span class="font-mono">{{ $row['type'] }}</span></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="admin-card p-5 sticky bottom-4 z-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-[12px] text-on-surface-variant/60 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[14px]">cached</span>
                    Perubahan langsung aktif di configurator publik setelah disimpan.
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.dashboard') }}"
                       class="border border-card-border text-on-surface-variant px-4 py-2 rounded-lg text-[12px] font-medium hover:bg-surface-container transition-all btn-press">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-secondary text-on-secondary px-5 py-2 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[15px]">save</span>
                        Simpan Semua Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
