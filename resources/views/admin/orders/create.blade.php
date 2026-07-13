@extends('admin.layout')

@section('title', 'Tambah Pesanan')
@section('icon', 'add_shopping_cart')

@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant/70 hover:text-secondary transition-colors">Dashboard</a>
    <span class="material-symbols-outlined text-[14px] text-on-surface-variant/30">chevron_right</span>
    <a href="{{ route('admin.orders.index') }}" class="text-on-surface-variant/70 hover:text-secondary transition-colors">Pesanan</a>
    <span class="material-symbols-outlined text-[14px] text-on-surface-variant/30">chevron_right</span>
    <span class="text-on-surface font-semibold">Tambah Pesanan</span>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="w-9 h-9 rounded-xl text-on-surface-variant/60 hover:bg-surface-container flex items-center justify-center transition-all hover:text-on-surface">
                <span class="material-symbols-outlined text-[22px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-[24px] font-semibold text-primary tracking-tight">Tambah Pesanan</h1>
                <p class="text-[13px] text-on-surface-variant/60 mt-0.5">Buat pesanan baru atas nama pelanggan. Resi akan di-generate otomatis.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.orders.store') }}" id="orderForm" enctype="multipart/form-data">
        @csrf

        @if($errors->any())
            <div class="flex items-start gap-3 px-4 py-3 mb-6 rounded-lg bg-red-50 text-red-800 border border-red-200 text-[14px]">
                <span class="material-symbols-outlined text-[20px] mt-0.5">error</span>
                <div class="flex-1">
                    <p class="font-semibold mb-1">Terdapat kesalahan:</p>
                    <ul class="list-disc pl-5 space-y-0.5 text-[13px]">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            {{-- ============================================================ --}}
            {{-- LEFT: 3/5 — Customer + Product                              --}}
            {{-- ============================================================ --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- Customer --}}
                <div class="admin-card p-5">
                    <div class="flex items-center gap-2.5 mb-5">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">person</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary">Data Pelanggan</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required maxlength="255"
                                   class="filter-input" placeholder="Contoh: Budi Santoso">
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="255"
                                   class="filter-input" placeholder="email@contoh.com">
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required maxlength="20"
                                   class="filter-input" placeholder="08123456789">
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Kota Tujuan <span class="text-red-500">*</span></label>
                            @if($cities->isEmpty())
                                <div class="rounded-xl border border-amber-200/60 bg-amber-50 px-4 py-3 text-[13px] text-amber-900">
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[18px] text-amber-700 shrink-0 mt-0.5">warning</span>
                                        <div class="flex-1">
                                            <p class="font-semibold">Belum ada zona ongkir.</p>
                                            <p class="text-amber-800/80 mt-0.5">Tambahkan kota tujuan dulu di
                                                <a href="{{ route('admin.shipping.index') }}" class="underline font-medium hover:text-amber-950">Kelola Ongkos Kirim</a>
                                                sebelum membuat pesanan.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <select name="city" required class="filter-input">
                                    <option value="">— Pilih kota —</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city }}" {{ old('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Alamat Pengiriman <span class="text-red-500">*</span></label>
                            <textarea name="shipping_address" required rows="2"
                                      class="filter-input resize-y min-h-[64px]"
                                      placeholder="Jl. ..., RT/RW, Kelurahan, Kecamatan">{{ old('shipping_address') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Product --}}
                <div class="admin-card p-5">
                    <div class="flex items-center gap-2.5 mb-5">
                        <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">inventory_2</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary">Spesifikasi Produk</h2>
                    </div>

                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-2">Tipe Produk <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="product_type" value="cabinet" class="peer sr-only" {{ old('product_type', 'cabinet') === 'cabinet' ? 'checked' : '' }}>
                                <div class="p-4 rounded-xl border-2 border-card-border peer-checked:border-secondary peer-checked:bg-secondary/5 transition-all hover:border-secondary/40">
                                    <span class="material-symbols-outlined text-[24px] text-secondary">kitchen</span>
                                    <p class="text-[14px] font-semibold text-primary mt-1.5">Lemari (Cabinet)</p>
                                    <p class="text-[11px] text-on-surface-variant/60">Cocok untuk storage</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="product_type" value="door" class="peer sr-only" {{ old('product_type') === 'door' ? 'checked' : '' }}>
                                <div class="p-4 rounded-xl border-2 border-card-border peer-checked:border-secondary peer-checked:bg-secondary/5 transition-all hover:border-secondary/40">
                                    <span class="material-symbols-outlined text-[24px] text-secondary">door_front</span>
                                    <p class="text-[14px] font-semibold text-primary mt-1.5">Pintu (Door)</p>
                                    <p class="text-[11px] text-on-surface-variant/60">Pintu kayu custom</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Panjang (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="length_cm" id="length_cm" value="{{ old('length_cm', 100) }}" required min="10" max="300" step="0.1"
                                   class="filter-input" placeholder="100">
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Lebar (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="width_cm" id="width_cm" value="{{ old('width_cm', 50) }}" required min="10" max="200" step="0.1"
                                   class="filter-input" placeholder="50">
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Tebal (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="thickness_cm" id="thickness_cm" value="{{ old('thickness_cm', 3) }}" required min="1" max="10" step="0.1"
                                   class="filter-input" placeholder="3">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Material <span class="text-red-500">*</span></label>
                            <select name="material" id="material" required class="filter-input">
                                <option value="teak" {{ old('material', 'teak') === 'teak' ? 'selected' : '' }}>Jati (Teak)</option>
                                <option value="mahogany" {{ old('material') === 'mahogany' ? 'selected' : '' }}>Mahoni (Mahogany)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Finishing <span class="text-red-500">*</span></label>
                            <select name="finishing" id="finishing" required class="filter-input">
                                <option value="natural" {{ old('finishing', 'natural') === 'natural' ? 'selected' : '' }}>Natural</option>
                                <option value="duco" {{ old('finishing') === 'duco' ? 'selected' : '' }}>Duco</option>
                                <option value="melamine" {{ old('finishing') === 'melamine' ? 'selected' : '' }}>Melamine</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Jumlah</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="100"
                                   class="filter-input">
                        </div>
                    </div>
                </div>

                {{-- Initial Photo & Note --}}
                <div class="admin-card p-5">
                    <div class="flex items-center gap-2.5 mb-5">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">add_a_photo</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary flex-1">Foto & Catatan Awal</h2>
                        <span class="text-[11px] text-on-surface-variant/50 bg-surface-container px-2 py-0.5 rounded-md font-medium">Opsional</span>
                    </div>
                    <p class="text-[12px] text-on-surface-variant/60 leading-relaxed mb-4">
                        Foto ini akan jadi update pertama di timeline yang dilihat pelanggan. Bisa foto referensi, skets, atau kondisi bahan baku.
                    </p>

                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Deskripsi Update <span class="text-on-surface-variant/40">(opsional)</span></label>
                        <textarea name="initial_description" rows="2" maxlength="1000"
                                  class="filter-input min-h-[64px] resize-y"
                                  placeholder="Kosongkan untuk auto-generate dari spesifikasi produk.">{{ old('initial_description') }}</textarea>
                        <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Kalau dikosongkan, sistem akan tulis: "Pesanan dibuat oleh admin. Cabinet 120×60×4 cm, Teak, finishing Natural, qty 1."</p>
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">
                            Upload Foto <span class="text-on-surface-variant/40">(opsional, max 5MB)</span>
                        </label>
                        <input type="file" name="initial_photo" id="initialPhoto" accept="image/jpeg,image/png,image/webp"
                               class="filter-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[12px] file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:cursor-pointer">
                        <div id="initialPhotoPreview" class="hidden mt-2.5">
                            <img id="initialPhotoPreviewImg" class="rounded-lg max-h-48 w-auto border border-card-border" alt="Preview">
                            <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Preview — file akan terupload saat klik "Buat Pesanan".</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================ --}}
            {{-- RIGHT: 2/5 — Tracking codes + Notes + Summary              --}}
            {{-- ============================================================ --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Tracking codes --}}
                <div class="admin-card p-5">
                    <div class="flex items-center gap-2.5 mb-5">
                        <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">qr_code_2</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary">Kode Pelacakan</h2>
                    </div>
                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">No. Pesanan</label>
                        <input type="text" name="order_number" value="{{ old('order_number') }}" maxlength="32"
                               class="filter-input font-mono uppercase" placeholder="(otomatis: MM/2026/0001)">
                        <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Kosongkan untuk auto-generate.</p>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Resi</label>
                        <input type="text" name="resi" value="{{ old('resi') }}" maxlength="32"
                               class="filter-input font-mono uppercase" placeholder="(otomatis)">
                        <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Resi digunakan pelanggan untuk melacak. Kosongkan untuk auto-generate.</p>
                    </div>
                </div>

                {{-- Status & notes --}}
                <div class="admin-card p-5">
                    <div class="flex items-center gap-2.5 mb-5">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] icon-fill">tune</span>
                        </span>
                        <h2 class="text-[15px] font-semibold text-primary">Status & Catatan</h2>
                    </div>
                    <div class="mb-4">
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Status Awal</label>
                        <select name="status" class="filter-input">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ old('status', 'pending') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant/80 mb-1.5">Catatan Internal</label>
                        <textarea name="notes" rows="3"
                                  class="filter-input resize-y min-h-[80px]"
                                  placeholder="Misal: Pelanggan VIP, minta finishing ekstra halus...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="admin-card p-5">
                    <button type="submit"
                            class="w-full bg-secondary text-on-secondary py-3 rounded-xl text-[14px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[18px] icon-fill">save</span>
                        Buat Pesanan & Resi
                    </button>
                    <a href="{{ route('admin.orders.index') }}"
                       class="w-full border border-card-border text-on-surface-variant py-3 rounded-xl text-[13px] font-medium hover:bg-surface-container transition-all btn-press inline-flex items-center justify-center gap-2 mt-2">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        // Live preview for the initial photo upload
        document.getElementById('initialPhoto')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            const preview = document.getElementById('initialPhotoPreview');
            const img = document.getElementById('initialPhotoPreviewImg');
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file melebihi 5MB.');
                    e.target.value = '';
                    preview.classList.add('hidden');
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    img.src = ev.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }
        });
    </script>
    @endpush
@endsection
