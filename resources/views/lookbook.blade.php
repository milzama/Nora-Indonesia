@extends('layouts.app')

@section('page_title', 'Lookbook')

@section('content')

    <!-- Lookbook Header -->
    <section class="bg-white py-6 sm:py-8 flex items-center justify-center">
        <div class="text-center flex flex-col items-center px-4 max-w-4xl mx-auto">
            <span class="font-sans text-[9px] sm:text-[10px] font-bold tracking-[0.4em] uppercase text-stone-400 mb-2">{{ $pageHeader->subtitle ?? 'Inspirasi Gaya' }}</span>
            <h1 class="font-serif-elegant text-4xl sm:text-5xl lg:text-5xl font-light text-stone-800 tracking-wider">{{ $pageHeader->title ?? 'NORA Lookbook' }}</h1>
            <p class="text-xs text-stone-500 max-w-xl mx-auto font-sans leading-relaxed mt-4">{{ $pageHeader->description ?? 'Temukan inspirasi padu padan hijab premium kami untuk berbagai momen kehidupan Anda sehari-hari.' }}</p>
        </div>
    </section>

    <!-- Lookbook Masonry Grid -->
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-6">
            @forelse($collections as $collection)
                <a href="{{ route('lookbook.detail', $collection->slug) }}" class="group block break-inside-avoid relative overflow-hidden rounded-2xl mb-6 shadow-sm hover:shadow-2xl transition-all duration-500">
                    
                    @if($collection->image_url)
                        <img src="{{ asset($collection->image_url) }}" alt="{{ $collection->name }}" class="w-full h-auto object-cover transition-transform duration-700 ease-out group-hover:scale-110 group-hover:brightness-90">
                    @else
                        <!-- Fallback Placeholder -->
                        <div class="w-full aspect-[3/4] flex items-center justify-center bg-cream-200 text-stone-400 transition-transform duration-700 ease-out group-hover:scale-110 group-hover:brightness-90">
                            <span class="font-serif-elegant text-2xl tracking-widest uppercase">NORA</span>
                        </div>
                    @endif
                    
                    <!-- Vogue/Pinterest Style Overlay -->
                    <div class="absolute inset-0 flex flex-col justify-end p-6 md:p-8 opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-gradient-to-t from-stone-900/90 via-stone-900/30 to-transparent">
                        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400 mb-2">Editorial</span>
                        <h3 class="text-2xl font-serif-elegant text-white tracking-wide leading-tight">{{ $collection->name }}</h3>
                        <p class="mt-2 text-sm text-white/80 line-clamp-2 font-sans">{{ $collection->description }}</p>
                        <div class="mt-4 inline-flex items-center text-xs font-semibold tracking-widest uppercase text-white hover:text-terracotta-400 transition-colors">
                            View Collection <span aria-hidden="true" class="ml-2">&rarr;</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 text-center break-inside-avoid">
                    <p class="text-stone-500 text-lg">Belum ada foto lookbook. Tambahkan *Collections* di Admin Panel.</p>
                </div>
            @endforelse
        </div>
    </div>

@endsection
