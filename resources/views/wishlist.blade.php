@extends('layouts.app')

@section('content')

    <!-- Wishlist Header -->
    <section class="bg-[#ECE6DB]/50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-serif-elegant text-4xl sm:text-5xl font-light text-stone-900 tracking-wide">{{ __('messages.wishlist.title') }}</h1>
            <p class="mt-3 font-sans text-sm text-stone-600 tracking-widest uppercase">{{ __('messages.wishlist.subtitle') }}</p>
        </div>
    </section>

    <!-- Wishlist Items -->
    <section class="py-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 min-h-[50vh]">
        @if($products->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl border border-cream-200/50 shadow-sm">
                <svg class="mx-auto h-16 w-16 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                <h3 class="mt-4 text-xl font-serif-elegant text-stone-900">{{ __('messages.wishlist.empty') }}</h3>
                <p class="mt-2 text-sm text-stone-500">{{ __('messages.wishlist.empty_desc') }}</p>
                <div class="mt-8">
                    <a href="{{ route('shop') }}" class="inline-flex rounded-full bg-stone-900 px-6 py-3 text-sm font-semibold tracking-widest uppercase text-white shadow-sm hover:bg-stone-800 transition-colors">
                        {{ __('messages.wishlist.explore') }}
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:gap-8 lg:grid-cols-4">
                @foreach($products as $product)
                    <div x-data="{ removed: false }" x-show="!removed" x-transition.opacity.duration.500ms
                         class="group relative flex flex-col overflow-hidden rounded-2xl bg-white border border-cream-200/50 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500">
                        
                        <!-- Image Wrapper -->
                        <div class="relative aspect-[4/5] bg-cream-200 overflow-hidden">
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out">
                            </a>
                            
                            <!-- Remove from Wishlist Button -->
                            <button type="button" 
                                @click.prevent="fetch('/wishlist/toggle/{{ $product->id }}', {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                    }).then(res => res.json()).then(data => {
                                        if(data.success) {
                                            removed = true;
                                            $store.wishlist.count = data.count;
                                        }
                                    })"
                                class="absolute top-4 right-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-rose-500 shadow-md transition-all duration-200 hover:scale-110 focus:outline-none hover:text-stone-600 hover:bg-cream-100" title="{{ __('messages.wishlist.remove') }}">
                                <svg class="h-5 w-5" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <!-- Quick Add overlay on hover -->
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-stone-900/60 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center">
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="quick-add-form">
                                    @csrf
                                    <button type="submit" class="rounded-full bg-white text-stone-950 font-sans text-xs tracking-widest uppercase px-6 py-2.5 font-medium shadow hover:bg-terracotta-500 hover:text-white transition-all duration-300">
                                        {{ __('messages.shop.quick_add') }}
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="flex flex-1 flex-col p-4 sm:p-6">
                            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400">NORA</span>
                            <h3 class="mt-1 font-serif-elegant text-sm sm:text-lg text-stone-900 font-medium leading-tight">
                                <a href="{{ route('product.detail', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="mt-2 flex items-center justify-between">
                                <p class="font-sans text-xs sm:text-sm font-semibold text-stone-900">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] sm:text-xs text-stone-500">{{ $product->sold_count }} {{ __('messages.shop.sold') }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

@endsection
