@extends('admin.layout')

@section('title', 'Testimoni')
@section('icon', 'star')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[22px] font-semibold text-primary tracking-tight">Testimoni</h1>
            <p class="text-[14px] text-on-surface-variant mt-0.5">Kelola ulasan pelanggan</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}"
           class="bg-secondary text-on-secondary px-5 py-2 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">add</span>
            Tambah
        </a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="admin-table-header">
                    <tr>
                        <th>Pelanggan</th>
                        <th class="hidden md:table-cell">Produk</th>
                        <th class="hidden sm:table-cell">Rating</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-card-border">
                    @forelse($testimonials as $t)
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-3.5">
                                <p class="text-[14px] text-on-surface font-medium">{{ $t->customer_name }}</p>
                                <p class="text-[12px] text-on-surface-variant">{{ Str::limit($t->content, 60) }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-on-surface-variant hidden md:table-cell">{{ $t->product_name ?? '-' }}</td>
                            <td class="px-4 py-3.5 hidden sm:table-cell">
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="material-symbols-outlined text-[14px] {{ $i <= $t->rating ? 'text-secondary icon-fill' : 'text-on-surface-variant/30' }}">star</span>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[12px] font-semibold border
                                    {{ $t->is_published ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $t->is_published ? 'Tampil' : 'Tersembunyi' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1">
                                    <form method="POST" action="{{ route('admin.testimonials.toggle-publish', $t) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors"
                                                title="{{ $t->is_published ? 'Sembunyikan' : 'Tampilkan' }}">
                                            <span class="material-symbols-outlined text-[16px]">{{ $t->is_published ? 'visibility_off' : 'visibility' }}</span>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.testimonials.edit', $t) }}"
                                       class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors"
                                       title="Edit">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" class="inline"
                                          onsubmit="return confirm('Yakin hapus testimoni dari {{ $t->customer_name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors"
                                                title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[44px] mb-2 opacity-40">star</span>
                                <p class="text-[15px] font-medium">Belum ada testimoni</p>
                                <p class="text-[12px] mt-0.5">Klik "Tambah" untuk memulai</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($testimonials, 'links'))
        <div class="mt-4">{{ $testimonials->links() }}</div>
    @endif
@endsection
