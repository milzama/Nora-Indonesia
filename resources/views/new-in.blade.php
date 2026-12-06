@extends('layouts.app')

@section('page_title', 'New In')

@section('content')

    <!-- New In Header -->
    <section class="bg-white py-6 sm:py-8 flex items-center justify-center">
        <div class="text-center flex flex-col items-center px-4 max-w-4xl mx-auto">
            <span class="font-sans text-[9px] sm:text-[10px] font-bold tracking-[0.4em] uppercase text-stone-400 mb-2">{{ $pageHeader->subtitle ?? __('messages.new_in.subtitle') }}</span>
            <h1 class="font-serif-elegant text-4xl sm:text-5xl lg:text-5xl font-light text-stone-800 tracking-wider">{{ $pageHeader->title ?? __('messages.nav.new_in') }}</h1>
            @if(isset($pageHeader) && $pageHeader->description)
                <p class="text-xs text-stone-500 max-w-xl mx-auto font-sans leading-relaxed mt-4">{{ $pageHeader->description }}</p>
            @endif
        </div>
    </section>

    <!-- Product Grid -->
    <section class="py-16 mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
        <div class="grid grid-cols-2 gap-y-12 gap-x-8 lg:grid-cols-4">
            @forelse($products as $product)
                <div class="group relative flex flex-col overflow-hidden rounded-2xl bg-white border border-cream-200/50 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500">
                    <!-- Image Wrapper -->
                    <div class="relative aspect-[4/5] bg-cream-200 overflow-hidden">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out {{ $product->stock <= 0 ? 'grayscale' : '' }}">
                        
                        @if($product->stock <= 0)
                            <div class="absolute inset-0 flex items-center justify-center bg-stone-900/60 z-10 pointer-events-none transition-colors duration-300">
                                <span class="text-white font-sans text-sm sm:text-base font-bold tracking-[0.25em] uppercase drop-shadow-lg">Out of Stock</span>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 bg-terracotta-500 text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full shadow-sm">
                            {{ __('messages.new_in.badge') }}
                        </div>

                        <button class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-stone-600 shadow-md hover:bg-rose-50 hover:text-rose-500 active:scale-90 transition-all duration-200" title="Add to Wishlist">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </button>

                        @if($product->stock > 0)
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-stone-900/60 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center z-20">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-full bg-white text-stone-950 font-sans text-[10px] sm:text-xs tracking-widest uppercase px-4 py-2 sm:px-6 sm:py-2.5 font-medium shadow hover:bg-terracotta-500 hover:text-white transition-all duration-300">
                                    {{ __('messages.shop.quick_add') }}
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="flex flex-1 flex-col p-4 sm:p-6 text-center">
                        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400">NORA</span>
                        <h3 class="mt-1 font-serif-elegant text-lg text-stone-900 font-medium">
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <span class="absolute inset-0"></span>
                                {{ $product->name }}
                            </a>
                        </h3>
                        <!-- Price & Sold -->
                        <div class="mt-2 flex flex-col items-center gap-1">
                            <div class="font-sans text-sm font-semibold text-stone-900">
                                @if($product->is_on_sale)
                                    <span class="text-stone-400 line-through text-xs mr-1">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <span class="text-rose-600">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                @else
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                @endif
                            </div>
                            <p class="text-xs text-stone-500">{{ $product->sold_count }} {{ __('messages.shop.sold') }}</p>
                        </div>
                        <!-- Rating -->
                        <div class="mt-1 flex items-center justify-center gap-1.5">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    @php
                                        $fillPercent = max(0, min(100, ($product->average_rating - $i + 1) * 100));
                                    @endphp
                                        <div class="relative w-4 h-4">
                                            <!-- Background Star (Empty) -->
                                            <svg class="absolute inset-0 w-4 h-4" fill="#d6d3d1" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <!-- Foreground Yellow Star -->
                                            <div class="absolute inset-0 overflow-hidden" style="width: {{ $fillPercent }}%;">
                                                <svg class="w-4 h-4 fill-current max-w-none" style="color: #D4AF37;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </div>
                                        </div>
                                @endfor
                            </div>
                            <span class="text-[11px] font-medium text-stone-600">{{ number_format($product->average_rating, 1) }}</span>
                            <span class="text-[10px] text-stone-400">({{ $product->reviews_count }})</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-stone-500">
                    {{ __('messages.new_in.no_products') }}
                </div>
            @endforelse
        </div>
    </section>

@endsection
