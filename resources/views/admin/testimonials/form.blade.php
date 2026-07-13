@extends('admin.layout')

@section('title', isset($testimonial) ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('icon', 'star')

@section('content')
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.testimonials.index') }}" class="w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h1 class="text-[22px] font-semibold text-primary tracking-tight">{{ isset($testimonial) ? 'Edit Testimoni' : 'Tambah Testimoni' }}</h1>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="admin-card p-6">
            <form method="POST" action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
                @csrf
                @isset($testimonial) @method('PUT') @endisset

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Nama Pelanggan</label>
                    <input type="text" name="customer_name"
                           class="filter-input @error('customer_name') border-red-400 @enderror"
                           value="{{ old('customer_name', $testimonial->customer_name ?? '') }}" required>
                    @error('customer_name') <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Nama Produk (opsional)</label>
                    <input type="text" name="product_name" class="filter-input"
                           value="{{ old('product_name', $testimonial->product_name ?? '') }}">
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Rating</label>
                    <select name="rating" required class="filter-input">
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ (old('rating', $testimonial->rating ?? 5) == $i) ? 'selected' : '' }}>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">Isi Testimoni</label>
                    <textarea name="content" rows="5" required
                              class="filter-input min-h-[100px] resize-y @error('content') border-red-400 @enderror">{{ old('content', $testimonial->content ?? '') }}</textarea>
                    @error('content') <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-on-surface-variant mb-1.5">URL Foto (opsional)</label>
                    <input type="url" name="photo_url" class="filter-input"
                           value="{{ old('photo_url', $testimonial->photo_url ?? '') }}">
                </div>

                <div class="flex items-center gap-2 mb-6">
                    <input type="checkbox" name="is_published" id="is_published" value="1"
                           class="w-4 h-4 rounded border-outline-variant text-secondary focus:ring-secondary/30"
                           {{ old('is_published', $testimonial->is_published ?? true) ? 'checked' : '' }}>
                    <label for="is_published" class="text-[14px] text-on-surface-variant">Publikasikan</label>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="bg-primary text-on-primary px-6 py-2.5 rounded-lg text-[13px] font-semibold hover:opacity-90 transition-all btn-press flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        {{ isset($testimonial) ? 'Perbarui' : 'Simpan' }}
                    </button>
                    <a href="{{ route('admin.testimonials.index') }}"
                       class="border border-card-border text-on-surface-variant px-5 py-2.5 rounded-lg text-[13px] font-medium hover:bg-surface-container transition-all">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
