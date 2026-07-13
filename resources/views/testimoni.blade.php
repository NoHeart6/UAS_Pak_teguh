@extends('layouts.app')

@section('title', 'Testimoni - Mebel Maaff')

@section('meta_description', 'Dengar dari pelanggan kami tentang pengalaman furnitur kustom mereka bersama Mebel Maaff.')

@section('content')
    <section class="my-xl px-margin-mobile md:px-margin-desktop max-w-[1280px] mx-auto">
        <div class="text-center mb-xl">
            <h1 class="font-display text-headline-md text-primary">Kata Pelanggan Kami</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl mx-auto">
                Cerita nyata dari pelanggan nyata yang mempercayakan visi furnitur mereka kepada kami.
            </p>
        </div>

        @if($testimonials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
                @foreach($testimonials as $testimonial)
                    <div class="bg-surface p-md rounded-lg border border-outline-variant hover:shadow-md transition-shadow duration-300 flex flex-col">
                        {{-- Header: Avatar + Name + Rating --}}
                        <div class="flex items-center gap-3 mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial->customer_name) }}&background=904c2e&color=fff&size=64"
                                 alt="{{ $testimonial->customer_name }}"
                                 class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                            <div class="min-w-0">
                                <h3 class="font-title-md text-title-md text-primary truncate">{{ $testimonial->customer_name }}</h3>
                                @if($testimonial->product_name)
                                    <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $testimonial->product_name }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Star Rating --}}
                        <div class="flex items-center gap-0.5 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $testimonial->rating)
                                    <span class="material-symbols-outlined text-secondary text-[20px]">star</span>
                                @else
                                    <span class="material-symbols-outlined text-on-surface-variant text-[20px]">star_border</span>
                                @endif
                            @endfor
                            <span class="font-label-sm text-label-sm text-on-surface-variant ml-2">{{ $testimonial->rating }}/5</span>
                        </div>

                        {{-- Content --}}
                        <p class="font-body-md text-body-md text-on-surface-variant flex-grow leading-relaxed">
                            "{{ $testimonial->content }}"
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-xl">
                <span class="material-symbols-outlined text-[48px] text-on-surface-variant mb-4">feedback</span>
                <p class="font-body-lg text-body-lg text-on-surface-variant">Belum ada testimoni. Jadilah yang pertama berbagi pengalaman Anda!</p>
            </div>
        @endif
    </section>
@endsection
