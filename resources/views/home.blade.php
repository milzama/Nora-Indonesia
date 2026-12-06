@extends('layouts.app')

@section('content')

    <!-- Hero Section with Video Background -->
    <style>
        .hero-custom-height { height: auto; aspect-ratio: 3/4; }
        @media (min-width: 768px) { .hero-custom-height { height: 100vh; min-height: 650px; aspect-ratio: auto; } }
        
        /* Mobile specific adjustments */
        @media (max-width: 767px) { 
            .hero-nav-buttons { 
                top: auto !important;
                bottom: 1.5rem !important;
                transform: none !important;
                justify-content: flex-end !important;
                padding-right: 1.5rem !important;
            }
            .hero-nav-btn {
                background: rgba(255,255,255,0.25);
                border-radius: 50%;
                margin-left: 0.5rem;
                padding: 0.5rem !important;
                backdrop-filter: blur(4px);
            }
            .hero-nav-btn svg {
                width: 1.5rem !important;
                height: 1.5rem !important;
                stroke-width: 2 !important;
            }
            .hero-image {
                object-position: 25% center !important; 
            }
        }
    </style>
    <section id="hero-section" class="relative hero-custom-height overflow-hidden bg-cream-200 cursor-default">
        
        <!-- Swiper Slider Background (z-0) -->
        <div class="absolute inset-0 z-0">
            <div class="swiper hero-swiper h-full w-full">
                <div class="swiper-wrapper">
                    @forelse($heroSlides as $slide)
                        <div class="swiper-slide h-full w-full">
                            @if($slide->type === 'video')
                                <video autoplay loop muted playsinline class="hero-image h-full w-full object-cover object-[75%_top] filter brightness-[0.7] contrast-[1.05]">
                                    <source src="{{ asset($slide->media_path) }}" type="video/mp4">
                                </video>
                            @else
                                <img src="{{ asset($slide->media_path) }}" class="hero-image h-full w-full object-cover object-[75%_top] filter brightness-[0.7] contrast-[1.05]" alt="Hero Image">
                            @endif
                        </div>
                    @empty
                        <div class="swiper-slide h-full w-full">
                            <div class="h-full w-full bg-stone-800"></div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Overlay (z-10) -->
        <div class="absolute inset-0 pointer-events-none bg-stone-900/20" style="z-index: 10;"></div>
        
        <!-- Hero Content (z-40) -->
        <div class="absolute inset-0 pointer-events-none pb-6 sm:pb-16 md:pb-20" style="z-index: 40;">
            
            <!-- Mobile Button (Kiri) -->
            <div class="w-full h-full flex items-end justify-start pl-6 md:hidden">
                <div class="pointer-events-auto inline-block text-left"> 
                    <a href="{{ route('shop') }}" class="btn-pulse inline-block bg-terracotta-500 font-semibold tracking-widest uppercase text-white shadow-lg transition-all duration-300" style="padding: clamp(0.6rem, 2vw, 0.875rem) clamp(1.25rem, 4vw, 2rem); border-radius: 9999px; font-size: clamp(0.65rem, 2vw, 0.875rem);">
                        {{ __('messages.home.explore_collection') }}
                    </a>
                </div>
            </div>

            <!-- Desktop Button (Tengah) -->
            <div class="w-full h-full hidden md:flex items-end justify-center px-8 mx-auto" style="max-width: 80rem;">
                <div class="pointer-events-auto inline-block text-center"> 
                    <a href="{{ route('shop') }}" class="btn-pulse inline-block bg-terracotta-500 font-semibold tracking-widest uppercase text-white shadow-lg transition-all duration-300" style="padding: clamp(0.6rem, 2vw, 0.875rem) clamp(1.25rem, 4vw, 2rem); border-radius: 9999px; font-size: clamp(0.65rem, 2vw, 0.875rem);">
                        {{ __('messages.home.explore_collection') }}
                    </a>
                </div>
            </div>
            
        </div>

        <!-- Navigation Buttons (z-50) -->
        <div class="hero-nav-buttons absolute pointer-events-none flex justify-between px-4 sm:px-8" style="z-index: 50; top: 50%; transform: translateY(-50%); width: 100%; left: 0;">
            <div class="swiper-button-prev-custom hero-nav-btn pointer-events-auto cursor-pointer transition-all duration-300 hover:opacity-100 hover:scale-110" style="color: #292524; opacity: 0.6; display: flex; align-items: center; justify-content: center; padding: 1rem;">
                <svg style="width: 2.5rem; height: 2.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/></svg>
            </div>
            <div class="swiper-button-next-custom hero-nav-btn pointer-events-auto cursor-pointer transition-all duration-300 hover:opacity-100 hover:scale-110" style="color: #292524; opacity: 0.6; display: flex; align-items: center; justify-content: center; padding: 1rem;">
                <svg style="width: 2.5rem; height: 2.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="pb-24 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative" style="padding-top: 2rem;">
        <div class="text-center scroll-reveal flex flex-col items-center">
            <div class="relative flex items-center justify-center gap-4 sm:gap-8">
                <h2 class="font-serif-elegant font-bold text-[#B8A696] tracking-[0.2em] uppercase relative z-10" style="font-size: clamp(1.5rem, 5vw, 2.5rem);">{{ __('messages.nav.new_in') }}</h2>
            </div>
            <div class="mt-6 mx-auto h-[1px] w-20 bg-terracotta-300"></div>
        </div>

        <!-- Horizontal Carousel (Zara / Massimo Dutti Style) -->
        <div class="mt-6 -mx-4 px-4 sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <div class="flex overflow-x-auto snap-x snap-mandatory hide-scrollbar gap-6 pb-12 w-full" style="-webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
                @forelse($featuredProducts as $index => $product)
                    
                    <!-- Product Card Template -->
                    <div class="flex-none w-[60vw] sm:w-[35vw] md:w-[28vw] lg:w-[22vw] snap-start product-card group relative flex flex-col bg-white rounded-3xl p-4 transition-all duration-700 hover:-translate-y-2 scroll-reveal delay-{{ ($index % 4 + 1) * 100 }}" style="box-shadow: 0 8px 24px rgba(0,0,0,0.08); border: 1px solid rgba(0,0,0,0.04);">
                        
                        <!-- Image Wrapper -->
                        <div class="relative aspect-[3/4] md:aspect-[4/5] rounded-2xl overflow-hidden bg-cream-200 transition-all duration-700">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-1000 ease-out {{ $product->stock <= 0 ? 'grayscale' : '' }}">
                            
                            @if($product->stock <= 0)
                                <div class="absolute inset-0 flex items-center justify-center bg-stone-900/60 z-10 pointer-events-none transition-colors duration-300">
                                    <span class="text-white font-sans text-sm sm:text-base font-bold tracking-[0.25em] uppercase drop-shadow-lg">Out of Stock</span>
                                </div>
                            @endif
                            
                            <!-- Dynamic Wishlist Button -->
                            <button type="button" 
                                x-data="{ inWishlist: {{ in_array($product->id, session()->get('wishlist', [])) ? 'true' : 'false' }}, toggle() {
                                    fetch('/wishlist/toggle/{{ $product->id }}', {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                    }).then(res => res.json()).then(data => {
                                        if(data.success) {
                                            this.inWishlist = data.action === 'added';
                                            $store.wishlist.count = data.count;
                                        }
                                    })
                                }}"
                                @click.prevent="toggle()"
                                class="absolute top-6 right-6 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-stone-500 shadow-md transition-all duration-300 hover:scale-110 focus:outline-none hover:text-rose-500"
                                :class="inWishlist ? '!text-rose-500 bg-rose-50/95' : ''" title="Save to Wishlist">
                                <svg class="h-5 w-5" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <!-- Quick Add overlay on hover -->
                            @if($product->stock > 0)
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-stone-900/60 to-transparent p-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex justify-center z-20">
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="quick-add-form w-full max-w-[200px]">
                                    @csrf
                                    <button type="submit" class="w-full rounded-full bg-white text-stone-950 font-sans text-xs tracking-widest uppercase py-3.5 font-semibold shadow hover:bg-terracotta-500 hover:text-white transition-all duration-300">
                                        {{ __('messages.shop.quick_add') }}
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="flex flex-col pt-6 pb-2 pl-2">
                            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400">NORA</span>
                            <h3 class="mt-2 font-serif-elegant text-xl text-stone-900 font-medium group-hover:text-terracotta-500 transition-colors">
                                <a href="{{ route('product.detail', $product->slug) }}">
                                    <span class="absolute inset-0"></span>
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <!-- Price & Sold -->
                            <div class="mt-3 flex items-center justify-between pr-2">
                                <div class="font-sans text-base font-bold text-stone-900">
                                    @if($product->is_on_sale)
                                        <span class="text-stone-400 line-through text-xs mr-1">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="text-rose-600">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                    @else
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    @endif
                                </div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">{{ $product->sold_count }} terjual</p>
                            </div>
                            <!-- Rating -->
                            <div class="mt-3 flex items-center gap-1 border-t border-stone-200/60 pt-3">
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
                                <span class="text-xs font-medium text-stone-600">{{ number_format($product->average_rating, 1) }}</span>
                                <span class="text-xs text-stone-400">({{ $product->reviews_count }})</span>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="w-full text-center py-12 text-stone-500">
                        {{ __('messages.home.no_featured') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Shop by Category Section -->
    <section class="py-16 bg-white scroll-reveal">
        <div class="text-center mb-12">
            <h2 class="font-serif-elegant font-bold text-[#B8A696] tracking-[0.2em] uppercase" style="font-size: clamp(1.5rem, 5vw, 2.5rem);">Shop by Category</h2>
        </div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4 sm:gap-10">
                @foreach($categories as $category)
                    @php
                        $firstProduct = $category->products->first();
                        $image = $category->image_url ? asset($category->image_url) : ($firstProduct ? asset($firstProduct->image) : asset('images/product_beige.png'));
                    @endphp
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group flex flex-col items-center text-center w-20 sm:w-32">
                        <div class="w-20 h-20 sm:w-32 sm:h-32 rounded-full overflow-hidden mb-3 sm:mb-4 shadow-sm border border-stone-100 transition-all duration-500 group-hover:shadow-lg group-hover:-translate-y-1 group-hover:border-[#B8A696] bg-white">
                            <img src="{{ $image }}" alt="{{ $category->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <span class="font-sans text-[10px] sm:text-sm font-semibold text-stone-600 tracking-wide group-hover:text-[#B8A696] transition-colors leading-tight">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    <section class="py-8 sm:py-16 bg-white border-y border-cream-200 scroll-reveal">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex overflow-x-auto md:overflow-visible justify-start snap-x md:snap-none hide-scrollbar md:divide-x divide-cream-100 pb-4 md:pb-0 w-full" style="scrollbar-width: none; -ms-overflow-style: none;">
                <div class="shrink-0 w-[65%] sm:w-[45%] md:flex-1 snap-center p-2 md:p-4 flex flex-col items-center justify-start group relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-cream-50 flex items-center justify-center mb-3 md:mb-4 text-terracotta-500 border border-cream-200 shadow-sm group-hover:scale-110 group-hover:bg-terracotta-50 transition-all duration-300 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" /></svg>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold tracking-wide md:tracking-widest uppercase text-stone-800 leading-tight text-center px-2">Premium</div>
                    <div class="mt-1 text-[10px] text-stone-500 uppercase tracking-normal md:tracking-wider leading-tight text-center px-2">100% Premium Materials</div>
                </div>
                <div class="shrink-0 w-[65%] sm:w-[45%] md:flex-1 snap-center p-2 md:p-4 flex flex-col items-center justify-start group relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-cream-50 flex items-center justify-center mb-3 md:mb-4 text-terracotta-500 border border-cream-200 shadow-sm group-hover:scale-110 group-hover:bg-terracotta-50 transition-all duration-300 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99-2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" /></svg>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold tracking-wide md:tracking-widest uppercase text-stone-800 leading-tight text-center px-2">Exclusive Design</div>
                    <div class="mt-1 text-[10px] text-stone-500 uppercase tracking-normal md:tracking-wider leading-tight text-center px-2">Exclusive Design by NORA</div>
                </div>
                <div class="shrink-0 w-[65%] sm:w-[45%] md:flex-1 snap-center p-2 md:p-4 flex flex-col items-center justify-start group relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-cream-50 flex items-center justify-center mb-3 md:mb-4 text-terracotta-500 border border-cream-200 shadow-sm group-hover:scale-110 group-hover:bg-terracotta-50 transition-all duration-300 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold tracking-wide md:tracking-widest uppercase text-stone-800 leading-tight text-center px-2">Worldwide Shipping</div>
                    <div class="mt-1 text-[10px] text-stone-500 uppercase tracking-normal md:tracking-wider leading-tight text-center px-2">Nationwide Shipping</div>
                </div>
                <div class="shrink-0 w-[65%] sm:w-[45%] md:flex-1 snap-center p-2 md:p-4 flex flex-col items-center justify-start group relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-cream-50 flex items-center justify-center mb-3 md:mb-4 text-terracotta-500 border border-cream-200 shadow-sm group-hover:scale-110 group-hover:bg-terracotta-50 transition-all duration-300 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold tracking-wide md:tracking-widest uppercase text-stone-800 leading-tight text-center px-2">Return Guarantee</div>
                    <div class="mt-1 text-[10px] text-stone-500 uppercase tracking-normal md:tracking-wider leading-tight text-center px-2">Easy 7-Days Returns</div>
                </div>
            </div>
        </div>
    </section>

    <!-- OOTD Inspiration Section -->
    <section class="pt-8 pb-24 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center flex flex-col items-center">
            <div class="relative flex items-center justify-center gap-4 sm:gap-8">
                <h2 class="font-serif-elegant font-bold text-[#B8A696] tracking-[0.2em] uppercase" style="font-size: clamp(1.5rem, 5vw, 2.5rem);">OOTD Inspiration</h2>
            </div>
            <div class="mt-6 mx-auto h-[1px] w-20 bg-terracotta-300"></div>
            <p class="mt-4 text-stone-500 font-sans tracking-wide text-[10px] sm:text-xs uppercase bg-[#ECE6DB]/30 rounded-full px-4 py-1">Discover your daily hijab styles</p>
        </div>

        <!-- Square Grid Layout -->
        <div class="mt-12 grid grid-cols-2 sm:grid-cols-3 gap-4 lg:gap-6 max-w-5xl mx-auto">
            @forelse($ootdInspirations as $ootd)
            <a href="{{ $ootd->product ? route('product.detail', $ootd->product->slug) : '#' }}" class="group relative aspect-square overflow-hidden rounded-3xl bg-stone-200 shadow-sm hover:shadow-xl transition-shadow duration-500">
                <img src="{{ asset($ootd->image_url) }}" alt="{{ $ootd->title }}" class="absolute inset-0 h-full w-full object-cover object-top transition-transform duration-1000 group-hover:scale-105">
                <div class="absolute inset-0 bg-stone-900/10 group-hover:bg-stone-900/40 transition-colors duration-500"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                    <h3 class="font-serif-elegant text-lg sm:text-2xl lg:text-3xl text-white font-light tracking-widest uppercase drop-shadow-md transform transition-transform duration-700 group-hover:-translate-y-2">{{ $ootd->title }}</h3>
                    @if($ootd->subtitle)
                    <p class="mt-2 text-[10px] sm:text-xs text-white font-bold tracking-[0.2em] uppercase opacity-0 transform translate-y-4 transition-all duration-700 group-hover:opacity-100 group-hover:translate-y-0">{{ $ootd->subtitle }}</p>
                    @endif
                </div>
            </a>
            @empty
            <div class="col-span-full text-center text-stone-500 py-12">
                <p>No OOTD Inspirations yet.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-12 bg-cream-200/30 border-t border-b border-cream-200/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(isset($featuredReviews) && $featuredReviews->count() > 0)
            <div class="text-center mb-10 flex flex-col items-center">
                <div class="relative flex items-center justify-center gap-4 sm:gap-6">
                    <h2 class="font-serif-elegant font-bold text-[#B8A696] tracking-[0.2em] uppercase" style="font-size: clamp(1.5rem, 5vw, 2.5rem);">Customer Reviews</h2>
                </div>
                <div class="mt-4 mx-auto h-[1px] w-20 bg-terracotta-300"></div>
            </div>
            
            <div class="relative group mt-8" x-data="{
                    scrollLeft() {
                        this.$refs.slider.scrollBy({ left: -(this.$refs.slider.offsetWidth / 1.5), behavior: 'smooth' });
                    },
                    scrollRight() {
                        this.$refs.slider.scrollBy({ left: this.$refs.slider.offsetWidth / 1.5, behavior: 'smooth' });
                    }
                }">
                <!-- Slider Navigation removed -->
                <div x-ref="slider" class="flex flex-nowrap overflow-x-auto gap-6 pb-6 snap-x snap-mandatory scroll-smooth hide-scrollbar px-2 md:px-6" style="scrollbar-width: none; -ms-overflow-style: none;">
                @foreach($featuredReviews as $review)
                    @php
                        // Determine the name to show
                        $displayName = $review->source === 'shopee' && $review->reviewer_name 
                                        ? $review->reviewer_name 
                                        : ($review->user ? $review->user->name : 'Unknown Customer');
                        
                        // Mask the name
                        if ($review->source === 'shopee') {
                            $firstName = $displayName;
                            $censoredName = substr($firstName, 0, 1) . str_repeat('*', max(1, strlen($firstName) - 2)) . (strlen($firstName) > 1 ? substr($firstName, -1) : '');
                        } else {
                            $parts = explode(' ', $displayName);
                            $firstName = $parts[0] ?? '';
                            $lastName = $parts[1] ?? '';
                            $censoredName = substr($firstName, 0, 1) . str_repeat('*', max(1, strlen($firstName) - 2)) . (strlen($firstName) > 1 ? substr($firstName, -1) : '');
                            if ($lastName) {
                                $censoredName .= ' ' . substr($lastName, 0, 1) . '.';
                            }
                        }
                    @endphp
                    <div class="shrink-0 snap-center rounded-xl border border-cream-200 bg-white p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden" style="width: calc(33.333% - 16px); min-width: 320px;">
                        
                        @if($review->source === 'shopee')
                            <!-- Shopee Badge -->
                            <div class="absolute top-0 right-0 bg-orange-50 text-orange-600 text-[10px] font-bold px-3 py-1 rounded-bl-lg border-b border-l border-orange-100 flex items-center space-x-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/></svg>
                                <span>Shopee Verified</span>
                            </div>
                        @endif

                        <div>
                            <!-- Stars -->
                            <div class="flex mb-3 {{ $review->source === 'shopee' ? 'mt-2' : '' }}">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <svg class="w-4 h-4 fill-current" style="color: #D4AF37;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="white" style="stroke: #1c1917; stroke-width: 1.5px;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @endif
                                @endfor
                            </div>
                            <!-- Comment -->
                            <p class="font-sans text-sm text-stone-600 mb-4 leading-relaxed">
                                "{{ $review->comment }}"
                            </p>
                            
                            <!-- Seller Response -->
                            @if($review->seller_response)
                            <div class="bg-stone-50 border-l-2 border-terracotta-300 p-2.5 mb-2 rounded-r-md">
                                <p class="text-[10px] font-semibold text-stone-600 mb-0.5">Respon Penjual:</p>
                                <p class="text-[10px] text-stone-500 italic leading-snug">"{{ $review->seller_response }}"</p>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Reviewer & Product Info -->
                        <div class="flex items-center mt-auto border-t border-cream-100 pt-3">
                            <div class="h-10 w-10 shrink-0 overflow-hidden rounded bg-cream-100 mr-3">
                                <img src="{{ asset($review->product->image) }}" alt="{{ $review->product->name }}" class="h-full w-full object-cover">
                            </div>
                            <div>
                                <p class="text-xs font-bold tracking-wider uppercase text-stone-900">{{ $censoredName }}</p>
                                <p class="text-[10px] text-stone-500 truncate max-w-[150px]"><a href="{{ route('product.detail', $review->product->slug) }}" class="hover:underline">{{ $review->product->name }}</a></p>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>



@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroSwiper = new Swiper('.hero-swiper', {
            loop: true,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 1000,
            navigation: {
                nextEl: '.swiper-button-next-custom',
                prevEl: '.swiper-button-prev-custom',
            },
        });
    });
</script>
@endpush
