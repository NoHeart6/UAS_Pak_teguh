@extends('admin.layout')

@section('title', 'Ongkos Kirim')
@section('icon', 'local_shipping')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[22px] font-semibold text-primary tracking-tight">Ongkos Kirim</h1>
            <p class="text-[14px] text-on-surface-variant mt-0.5">Kelola biaya kirim per kota. Tier otomatis dari harga dasar.</p>
        </div>
        <button type="button"
                class="bg-secondary text-on-secondary px-5 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-2"
                onclick="document.getElementById('addCityModal').classList.remove('hidden')">
            <span class="material-symbols-outlined text-[16px]">add_location</span>
            Tambah Kota
        </button>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="admin-table-header">
                    <tr>
                        <th class="hidden sm:table-cell">#</th>
                        <th>Kota</th>
                        <th class="hidden sm:table-cell">Tier</th>
                        <th>Biaya Dasar</th>
                        <th class="hidden sm:table-cell">per Kg</th>
                        <th class="hidden md:table-cell">Total Ongkir</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-card-border">
                    @forelse($zones as $z)
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-3.5 text-[13px] text-on-surface-variant hidden sm:table-cell">{{ $z->id }}</td>
                            <td class="px-4 py-3.5">
                                <span class="text-[14px] text-on-surface font-medium">{{ $z->city_name }}</span>
                            </td>
                            <td class="px-4 py-3.5 hidden sm:table-cell">
                                @php
                                    $tierClass = match($z->zone) {
                                        'Tier 1' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Tier 2' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Tier 3' => 'bg-red-50 text-red-700 border-red-200',
                                        default  => 'bg-surface-container text-on-surface-variant border-card-border',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $tierClass }}">
                                    {{ $z->zone }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-on-surface-variant">
                                <span class="font-semibold text-on-surface">Rp{{ number_format($z->base_cost, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-on-surface-variant hidden sm:table-cell">
                                Rp{{ number_format($z->cost_per_kg, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-secondary font-semibold hidden md:table-cell" title="Biaya dasar + per kg — nilai yang dipakai di konfigurator">
                                Rp{{ number_format($z->base_cost + $z->cost_per_kg, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1">
                                    <button type="button"
                                            class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors"
                                            title="Edit {{ $z->city_name }}"
                                            onclick="openEditModal({{ $z->id }}, '{{ $z->city_name }}', {{ $z->base_cost }}, {{ $z->cost_per_kg }})">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('admin.shipping.destroy', $z) }}" class="inline"
                                          onsubmit="return confirm('Yakin hapus kota {{ $z->city_name }}? Pesanan yang sudah ada tidak akan terpengaruh, tapi pelanggan tidak akan bisa lacak ongkir untuk kota ini.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors"
                                                title="Hapus {{ $z->city_name }}">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[44px] mb-2 opacity-40">local_shipping</span>
                                <p class="text-[15px] font-medium">Belum ada kota</p>
                                <p class="text-[12px] mt-0.5">Klik "Tambah Kota" untuk menambahkan ongkir untuk kota baru</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add Modal --}}
    <div id="addCityModal" class="hidden">
        <div class="modal-backdrop" onclick="document.getElementById('addCityModal').classList.add('hidden')"></div>
        <div class="modal-panel p-6" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">add_location</span>
                    </span>
                    <h3 class="text-[16px] font-semibold text-primary">Tambah Kota</h3>
                </div>
                <button type="button" onclick="document.getElementById('addCityModal').classList.add('hidden')"
                        class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.shipping.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Nama Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="city_name" required maxlength="100"
                           class="filter-input"
                           placeholder="mis: Jakarta, Surabaya, Bekasi..."
                           list="city-suggestions"
                           autocomplete="off">
                    <datalist id="city-suggestions">
                        <option value="Jakarta">
                        <option value="Surabaya">
                        <option value="Bandung">
                        <option value="Yogyakarta">
                        <option value="Semarang">
                        <option value="Medan">
                        <option value="Bekasi">
                        <option value="Tangerang">
                        <option value="Depok">
                        <option value="Bogor">
                        <option value="Malang">
                        <option value="Solo">
                        <option value="Denpasar">
                        <option value="Makassar">
                        <option value="Palembang">
                        <option value="Balikpapan">
                        <option value="Pontianak">
                        <option value="Manado">
                        <option value="Cirebon">
                        <option value="Pekanbaru">
                        <option value="Padang">
                    </datalist>
                    <p class="text-[11px] text-on-surface-variant/50 mt-1.5">Ketik nama kota, atau pilih dari saran.</p>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Biaya Dasar <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-on-surface-variant/50 font-mono pointer-events-none">Rp</span>
                            <input type="number" name="base_cost" required min="0" step="1000"
                                   class="filter-input pl-9 pr-3"
                                   placeholder="75000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">per Kg <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-on-surface-variant/50 font-mono pointer-events-none">Rp</span>
                            <input type="number" name="cost_per_kg" required min="0" step="500"
                                   class="filter-input pl-9 pr-3"
                                   placeholder="8000">
                        </div>
                    </div>
                </div>
                <div class="rounded-xl bg-surface-container-low border border-card-border px-4 py-3 mb-5">
                    <p class="text-[11px] font-semibold text-on-surface-variant/60 uppercase tracking-[0.08em] mb-1.5">Tier Otomatis</p>
                    <div class="flex items-center gap-2 text-[12px] text-on-surface-variant/80">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold">Tier 1</span>
                        <span class="text-on-surface-variant/40">&lt; 100rb</span>
                        <span class="text-on-surface-variant/30">•</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold">Tier 2</span>
                        <span class="text-on-surface-variant/40">100–200rb</span>
                        <span class="text-on-surface-variant/30">•</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200 text-[11px] font-semibold">Tier 3</span>
                        <span class="text-on-surface-variant/40">&gt; 200rb</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 justify-end pt-2">
                    <button type="button" onclick="document.getElementById('addCityModal').classList.add('hidden')"
                            class="border border-card-border text-on-surface-variant px-5 py-2 rounded-lg text-[13px] font-medium hover:bg-surface-container transition-all">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-primary text-on-primary px-5 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">save</span>
                        Simpan Kota
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editCityModal" class="hidden">
        <div class="modal-backdrop" onclick="closeEditModal()"></div>
        <div class="modal-panel p-6" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px] icon-fill">edit_location_alt</span>
                    </span>
                    <h3 class="text-[16px] font-semibold text-primary" id="editModalTitle">Edit Kota</h3>
                </div>
                <button type="button" onclick="closeEditModal()"
                        class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <form method="POST" action="" id="editCityForm">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Nama Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="city_name" id="editCityName" required maxlength="100" class="filter-input">
                </div>
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Biaya Dasar <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-on-surface-variant/50 font-mono pointer-events-none">Rp</span>
                            <input type="number" name="base_cost" id="editBaseCost" required min="0" step="1000"
                                   class="filter-input pl-9 pr-3">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">per Kg <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-on-surface-variant/50 font-mono pointer-events-none">Rp</span>
                            <input type="number" name="cost_per_kg" id="editCostPerKg" required min="0" step="500"
                                   class="filter-input pl-9 pr-3">
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 justify-end pt-2">
                    <button type="button" onclick="closeEditModal()"
                            class="border border-card-border text-on-surface-variant px-5 py-2 rounded-lg text-[13px] font-medium hover:bg-surface-container transition-all">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-primary text-on-primary px-5 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">save</span>
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openEditModal(id, city, baseCost, costPerKg) {
    document.getElementById('editModalTitle').textContent = 'Edit Kota - ' + city;
    document.getElementById('editCityForm').action = '{{ url('/admin/shipping') }}/' + id;
    document.getElementById('editCityName').value = city;
    document.getElementById('editBaseCost').value = baseCost;
    document.getElementById('editCostPerKg').value = costPerKg;
    document.getElementById('editCityModal').classList.remove('hidden');
}
function closeEditModal() {
    document.getElementById('editCityModal')?.classList.add('hidden');
}
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.getElementById('addCityModal')?.classList.add('hidden');
        closeEditModal();
    }
});
</script>
@endpush
