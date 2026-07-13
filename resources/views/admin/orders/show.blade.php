@extends('admin.layout')

@section('title', 'Pesanan #'.$order->order_number)
@section('icon', 'orders')

@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant/70 hover:text-secondary transition-colors">Dashboard</a>
    <span class="material-symbols-outlined text-[14px] text-on-surface-variant/30">chevron_right</span>
    <a href="{{ route('admin.orders.index') }}" class="text-on-surface-variant/70 hover:text-secondary transition-colors">Pesanan</a>
    <span class="material-symbols-outlined text-[14px] text-on-surface-variant/30">chevron_right</span>
    <span class="text-on-surface font-semibold">#{{ $order->order_number }}</span>
@endsection

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="w-9 h-9 rounded-xl text-on-surface-variant/60 hover:bg-surface-container flex items-center justify-center transition-all hover:text-on-surface">
                <span class="material-symbols-outlined text-[22px]">arrow_back</span>
            </a>
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-[24px] font-semibold text-primary tracking-tight">#{{ $order->order_number }}</h1>
                    @php
                        $badgeClass = match($order->status) {
                            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'materials' => 'bg-orange-100 text-orange-800 border-orange-200',
                            'cutting' => 'bg-sky-100 text-sky-800 border-sky-200',
                            'finishing' => 'bg-rose-100 text-rose-800 border-rose-200',
                            'qc' => 'bg-violet-100 text-violet-800 border-violet-200',
                            'ready' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'shipped' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'delivered' => 'bg-green-100 text-green-800 border-green-200',
                            default => 'bg-gray-100 text-gray-700 border-gray-200'
                        };
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $statuses[$order->status] ?? $order->status }}
                    </span>
                </div>
                <p class="text-[13px] text-on-surface-variant/60 mt-0.5">{{ $order->created_at->isoFormat('D MMMM YYYY HH:mm') }} &middot; {{ $order->customer_name }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ================================================================ --}}
        {{-- LEFT: 3/5                                                        --}}
        {{-- ================================================================ --}}
        <div class="lg:col-span-3 space-y-6">

            {{-- Customer Info --}}
            <div class="admin-card divide-y divide-card-border overflow-hidden">
                <div class="px-5 py-4 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">person</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-primary">Informasi Pelanggan</h2>
                </div>
                <div class="px-5 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Nama</p>
                            <p class="text-[14px] text-on-surface font-medium mt-0.5 break-words">{{ $order->customer_name }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Kontak</p>
                            <div class="mt-1.5 space-y-1.5">
                                <a href="mailto:{{ $order->email }}"
                                   class="flex items-center gap-2 text-[14px] text-secondary hover:underline min-w-0 group">
                                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant/50 group-hover:text-secondary shrink-0">mail</span>
                                    <span class="truncate" title="{{ $order->email }}">{{ $order->email }}</span>
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->phone) }}" target="_blank"
                                   class="flex items-center gap-2 text-[14px] text-secondary hover:underline min-w-0 group">
                                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant/50 group-hover:text-secondary shrink-0">call</span>
                                    <span class="truncate" title="{{ $order->phone }}">{{ $order->phone }}</span>
                                </a>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Alamat</p>
                            <p class="text-[14px] text-on-surface mt-0.5 break-words leading-relaxed">{{ $order->shipping_address }}, <strong class="font-semibold">{{ $order->city }}</strong></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="admin-card overflow-hidden">
                <div class="px-5 py-4 border-b border-card-border flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">inventory_2</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-primary flex-1">Item Pesanan</h2>
                    <span class="text-[12px] text-on-surface-variant/50 bg-surface-container px-2 py-0.5 rounded-md font-mono">{{ $order->items->count() }} item</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-surface-container-low/40">
                            <tr>
                                <th class="px-5 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Produk</th>
                                <th class="px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Ukuran</th>
                                <th class="hidden sm:table-cell px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Material</th>
                                <th class="hidden sm:table-cell px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Finishing</th>
                                <th class="px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Qty</th>
                                <th class="hidden md:table-cell px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Harga</th>
                                <th class="px-4 py-3 text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-card-border">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-surface-container-low/40 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <span class="text-[14px] text-on-surface font-semibold">{{ ucfirst($item->product_type) }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-[13px] text-on-surface-variant/80">{{ $item->length_cm }}x{{ $item->width_cm }}x{{ $item->thickness_cm }} cm</td>
                                    <td class="hidden sm:table-cell px-4 py-3.5">
                                        <span class="text-[13px] text-on-surface-variant/80 capitalize">{{ $item->material }}</span>
                                    </td>
                                    <td class="hidden sm:table-cell px-4 py-3.5">
                                        <span class="text-[13px] text-on-surface-variant/80 capitalize">{{ $item->finishing }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-surface-container text-[13px] font-semibold text-on-surface">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="hidden md:table-cell px-4 py-3.5 text-[13px] text-on-surface-variant/70">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-[14px] text-primary font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Payment Summary --}}
            <div class="admin-card p-5">
                <div class="flex items-center gap-2.5 mb-5">
                    <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">payments</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-primary">Ringkasan Pembayaran</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-xl bg-surface-container-low border border-card-border">
                        <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em]">Total</p>
                        <p class="text-[24px] font-bold text-primary mt-1 leading-none tracking-tight">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-50/80 border border-amber-200/70">
                        <p class="text-[11px] font-semibold text-amber-700 uppercase tracking-[0.08em]">DP (50%)</p>
                        <p class="text-[24px] font-bold text-amber-900 mt-1 leading-none tracking-tight">Rp{{ number_format($order->dp_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50/80 border border-emerald-200/70">
                        <p class="text-[11px] font-semibold text-emerald-700 uppercase tracking-[0.08em]">Sisa (50%)</p>
                        <p class="text-[24px] font-bold text-emerald-900 mt-1 leading-none tracking-tight">Rp{{ number_format($order->total_amount - $order->dp_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
                @if($order->shipping_cost > 0)
                    <div class="mt-4 text-[12px] text-on-surface-variant/60 bg-surface-container-low/50 px-4 py-2.5 rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant/40">local_shipping</span>
                        Termasuk ongkos kirim: <strong class="text-on-surface font-medium">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
                    </div>
                @endif
                @if($order->notes)
                    <div class="mt-4 pt-4 border-t border-card-border flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant/40 mt-0.5">note</span>
                        <div>
                            <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em] mb-1">Catatan</p>
                            <p class="text-[14px] text-on-surface">{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Tracking Timeline --}}
            <div class="admin-card p-5">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">timeline</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary">Perkembangan</h2>
                    </div>
                    <button type="button"
                            class="bg-secondary text-on-secondary px-3.5 py-2 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-1.5 shadow-sm"
                            onclick="document.getElementById('addTrackingModal').classList.remove('hidden')">
                        <span class="material-symbols-outlined text-[15px]">add</span>
                        Update
                    </button>
                </div>
                <div class="relative">
                    @forelse($order->trackingUpdates as $update)
                        <div class="flex gap-4 relative group">
                            <div class="flex flex-col items-center">
                                <div class="timeline-dot">
                                    <span class="material-symbols-outlined text-[14px]">
                                        {{ $loop->first ? 'add_circle' : 'arrow_upward' }}
                                    </span>
                                </div>
                                @if(!$loop->last)
                                    <div class="timeline-line"></div>
                                @endif
                            </div>
                            <div class="flex-1 pb-5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex-1">
                                        <p class="text-[14px] text-on-surface font-semibold">
                                            {{ $statuses[$update->stage] ?? $update->stage }}
                                        </p>
                                        <p class="text-[13px] text-on-surface-variant/80 mt-0.5 leading-relaxed">{{ $update->description }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="text-[11px] text-on-surface-variant/40 whitespace-nowrap mt-0.5">{{ $update->created_at->isoFormat('D MMM YYYY HH:mm') }}</span>
                                        <form method="POST" action="{{ route('admin.orders.destroy-tracking', [$order, $update]) }}"
                                              onsubmit="return confirm('Hapus update ini?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-6 h-6 rounded-md text-on-surface-variant/40 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition-all"
                                                    title="Hapus update">
                                                <span class="material-symbols-outlined text-[14px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @if($update->photo_url)
                                    <a href="{{ $update->photo_url }}" target="_blank" rel="noopener noreferrer" class="block mt-2.5">
                                        <img src="{{ $update->photo_url }}" alt="Foto perkembangan"
                                             class="rounded-lg max-h-48 w-auto border border-card-border hover:opacity-95 transition-opacity">
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <span class="material-symbols-outlined text-[40px] opacity-30 text-on-surface-variant mb-2">timeline</span>
                            <p class="text-[15px] font-semibold text-on-surface-variant/70">Belum ada perkembangan</p>
                            <p class="text-[13px] text-on-surface-variant/50 mt-1">Klik "Update" untuk menambahkan progres terbaru</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================================================================ --}}
        {{-- RIGHT: 2/5                                                       --}}
        {{-- ================================================================ --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Resi / Tracking Code --}}
            <div class="admin-card p-5">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">qr_code_2</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-primary">Kode Pelacakan</h2>
                </div>
                <div class="flex items-center gap-2 px-3 py-2.5 rounded-lg bg-surface-container-low/70 border border-card-border mb-3">
                    <code class="text-[15px] font-bold font-mono text-primary tracking-wider flex-1 break-all">{{ $order->resi }}</code>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $order->resi }}')"
                            class="w-7 h-7 rounded-md text-on-surface-variant/60 hover:bg-white/60 hover:text-secondary flex items-center justify-center transition-all shrink-0"
                            title="Salin resi">
                        <span class="material-symbols-outlined text-[15px]">content_copy</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.orders.update-resi', $order) }}" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="resi" value="{{ $order->resi }}" maxlength="32"
                           class="filter-input flex-1 font-mono uppercase text-[12px]"
                           placeholder="MM250604A1B2" required>
                    <button type="submit"
                            class="bg-primary text-on-primary px-3 py-2 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-1.5 shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[14px]">save</span>
                        Simpan
                    </button>
                </form>
                <p class="text-[11px] text-on-surface-variant/50 mt-2.5 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[12px]">info</span>
                    Resi dipakai pelanggan untuk melacak pesanan.
                </p>
            </div>

            {{-- Status Update --}}
            <div class="admin-card p-5">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">sync_alt</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-primary">Update Status</h2>
                </div>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em] mb-1.5">Ubah ke</label>
                        <select name="status" class="filter-input">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                            class="w-full bg-primary text-on-primary py-2.5 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        Perbarui Status
                    </button>
                    <p class="text-[11px] text-on-surface-variant/40 text-center mt-2">Status berjalan berurutan, tidak bisa melompat</p>
                </form>
            </div>

            {{-- Danger Zone --}}
            <div class="admin-card p-5 border-red-200/40">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-8 rounded-lg bg-red-50 text-red-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">warning</span>
                    </span>
                    <h2 class="text-[15px] font-semibold text-red-700">Hapus Pesanan</h2>
                </div>
                <p class="text-[12px] text-on-surface-variant/70 leading-relaxed mb-3">
                    Pesanan, item, dan semua update tracking akan <strong class="text-on-surface">dihapus permanen</strong>. Foto progres yang terupload juga akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
                      onsubmit="return confirm('PERMANEN. Yakin hapus pesanan #{{ $order->order_number }} ({{ $order->customer_name }})?\n\nSemua data termasuk {{ $order->trackingUpdates->count() }} update tracking & {{ $order->items->count() }} item akan hilang.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-white text-red-700 border border-red-300 py-2.5 rounded-lg text-[13px] font-semibold hover:bg-red-50 hover:border-red-400 transition-all btn-press inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">delete_forever</span>
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- ADD TRACKING MODAL                                               --}}
    {{-- ================================================================ --}}
    <div id="addTrackingModal" class="hidden">
        <div class="modal-backdrop" onclick="document.getElementById('addTrackingModal').classList.add('hidden')"></div>
        <div class="modal-panel" onclick="event.stopPropagation()">
            <div class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">add_circle</span>
                        </span>
                        <h3 class="text-[16px] font-semibold text-primary">Tambah Update</h3>
                    </div>
                    <button type="button" onclick="document.getElementById('addTrackingModal').classList.add('hidden')"
                            class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.orders.add-tracking', $order) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Tahapan</label>
                        <select name="stage" required class="filter-input">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" required
                                  class="filter-input min-h-[90px] resize-y"
                                  placeholder="Jelaskan perkembangan terbaru..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">
                            Upload Foto <span class="text-on-surface-variant/40">(opsional, max 5MB)</span>
                        </label>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                               class="filter-input file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-[12px] file:font-semibold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20 file:cursor-pointer"
                               onchange="document.getElementById('photoUrlField').disabled = !!this.value">
                        <div id="photoPreview" class="hidden mt-2.5">
                            <img id="photoPreviewImg" class="rounded-lg max-h-40 border border-card-border" alt="Preview">
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">
                            atau URL Foto <span class="text-on-surface-variant/40">(opsional)</span>
                        </label>
                        <input type="url" name="photo_url" id="photoUrlField" class="filter-input" placeholder="https://...">
                        <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Pilih salah satu: upload file atau isi URL.</p>
                    </div>
                    <div class="flex items-center gap-3 justify-end pt-2 border-t border-card-border">
                        <button type="button" onclick="document.getElementById('addTrackingModal').classList.add('hidden')"
                                class="border border-card-border text-on-surface-variant px-5 py-2.5 rounded-xl text-[13px] font-medium hover:bg-surface-container transition-all btn-press">
                            Batal
                        </button>
                        <button type="submit"
                                class="bg-primary text-on-primary px-5 py-2.5 rounded-xl text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-2 shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            Simpan Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') document.getElementById('addTrackingModal')?.classList.add('hidden');
        });

        // Photo preview on file select
        document.querySelector('input[name="photo"]')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            const preview = document.getElementById('photoPreview');
            const img = document.getElementById('photoPreviewImg');
            const urlField = document.getElementById('photoUrlField');
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    img.src = ev.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
                if (urlField) urlField.disabled = true;
            } else {
                preview.classList.add('hidden');
                if (urlField) urlField.disabled = false;
            }
        });
    </script>
    @endpush
@endsection
