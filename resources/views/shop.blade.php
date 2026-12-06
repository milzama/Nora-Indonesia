@extends('layouts.app')

@section('content')

    <!-- Shop Title Header -->
    <section class="bg-white py-6 sm:py-8 flex items-center justify-center">
        <div class="text-center flex flex-col items-center px-4 max-w-4xl mx-auto">
            <span class="font-sans text-[8px] sm:text-[10px] font-bold tracking-[0.2em] sm:tracking-[0.4em] uppercase text-stone-400 mb-2">{{ $pageHeader->subtitle ?? __('messages.shop.subtitle') }}</span>
            <h1 class="font-serif-elegant text-3xl sm:text-4xl md:text-5xl font-light text-stone-800 tracking-wider">{{ $pageHeader->title ?? __('messages.shop.title') }}</h1>
            @if(isset($pageHeader) && $pageHeader->description)
                <p class="text-xs text-stone-500 max-w-xl mx-auto font-sans leading-relaxed mt-4">{{ $pageHeader->description }}</p>
            @endif
        </div>
    </section>

    <!-- Catalog Filters & Grid -->
    <section class="py-8 mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
        
        <!-- Top Filter Bar -->
        <form action="{{ route('shop') }}" method="GET" id="filter-form" class="w-full mb-10">
            <div class="bg-white border border-cream-200 rounded-2xl p-4 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
                
                <!-- Search Input -->
                <div class="w-full md:w-1/3 relative">
                    <div class="absolute left-0 pl-4 flex items-center pointer-events-none text-stone-400" style="top: 50%; transform: translateY(-50%);">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full bg-cream-50/50 border border-cream-200 text-stone-800 py-3 pr-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500 focus:border-terracotta-500 font-sans text-sm transition-all shadow-inner" style="padding-left: 2.75rem;" placeholder="{{ __('messages.shop.search_placeholder') }}">
                </div>

                <!-- Category and Sort (Side by side) -->
                <div class="w-full md:w-1/2 flex gap-3">
                    
                    <!-- Custom Category Dropdown -->
                    <div x-data="{ open: false, expandedCat: '{{ request('category') }}' }" class="flex-1 relative group" @click.away="open = false">
                        <input type="hidden" name="category" id="cat-input" value="{{ request('category') }}">
                        
                        <!-- Trigger Button -->
                        <button type="button" @click="open = !open" class="w-full bg-cream-50/50 border border-cream-200 text-stone-800 py-3 pl-4 pr-10 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500 font-sans text-xs sm:text-sm text-left font-medium hover:bg-white hover:shadow-sm shadow-inner truncate transition-all">
                            @php
                                $currentCat = $categories->flatMap(function($c) { return collect([$c])->merge($c->children); })->firstWhere('slug', request('category'));
                                $catName = $currentCat ? $currentCat->name : __('messages.shop.all_categories');
                            @endphp
                            {{ $catName }}
                        </button>
                        <div class="pointer-events-none absolute right-0 flex items-center pr-3 sm:pr-4 text-stone-400" style="top: 50%; transform: translateY(-50%);">
                            <svg class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>

                        <!-- Dropdown Panel -->
                        <div x-show="open" 
                             x-transition.opacity.duration.200ms
                             style="display: none;"
                             class="absolute z-50 w-full mt-2 bg-white border border-cream-200 rounded-xl shadow-[0_4px_25px_-5px_rgba(0,0,0,0.1)] max-h-[60vh] overflow-y-auto py-2">
                             
                             <button type="button" 
                                     @click="document.getElementById('cat-input').value = ''; document.getElementById('filter-form').submit();"
                                     class="w-full text-left px-4 py-2.5 text-sm transition-colors {{ request('category') == '' ? 'font-bold text-terracotta-600 bg-cream-50' : 'text-stone-700 hover:bg-cream-50 hover:text-terracotta-600' }}">
                                 {{ __('messages.shop.all_categories') }}
                             </button>
                             
                             @foreach($categories as $category)
                                 <div>
                                     <!-- Parent Row -->
                                     <div class="flex items-center justify-between hover:bg-cream-50 group/item transition-colors">
                                         @if($category->children->count() > 0)
                                             <button type="button" 
                                                     @click="expandedCat = expandedCat === '{{ $category->slug }}' ? null : '{{ $category->slug }}'" 
                                                     class="flex-1 text-left px-4 py-2.5 text-sm transition-colors {{ request('category') == $category->slug || $category->children->contains('slug', request('category')) ? 'font-bold text-terracotta-600' : 'text-stone-700 group-hover/item:text-terracotta-600' }}">
                                                 {{ $category->name }}
                                             </button>
                                             <button type="button" 
                                                     @click="expandedCat = expandedCat === '{{ $category->slug }}' ? null : '{{ $category->slug }}'" 
                                                     class="p-2.5 text-stone-400 hover:text-terracotta-500 transition-colors">
                                                 <svg class="w-4 h-4 transition-transform duration-200" :class="expandedCat === '{{ $category->slug }}' ? 'rotate-180 text-terracotta-500' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                             </button>
                                         @else
                                             <button type="button" 
                                                     @click="document.getElementById('cat-input').value = '{{ $category->slug }}'; document.getElementById('filter-form').submit();"
                                                     class="w-full text-left px-4 py-2.5 text-sm transition-colors {{ request('category') == $category->slug ? 'font-bold text-terracotta-600' : 'text-stone-700 hover:bg-cream-50 hover:text-terracotta-600' }}">
                                                 {{ $category->name }}
                                             </button>
                                         @endif
                                     </div>
                                     
                                     <!-- Subcategories Panel -->
                                     @if($category->children->count() > 0)
                                         <div x-show="expandedCat === '{{ $category->slug }}'" 
                                              x-transition
                                              style="display: {{ request('category') == $category->slug || $category->children->contains('slug', request('category')) ? 'block' : 'none' }};"
                                              class="bg-cream-50/40 pb-2">
                                             <button type="button" 
                                                     @click="document.getElementById('cat-input').value = '{{ $category->slug }}'; document.getElementById('filter-form').submit();"
                                                     class="w-full text-left pr-4 py-2 text-[13px] transition-colors {{ request('category') == $category->slug ? 'font-bold text-terracotta-600' : 'text-stone-500 hover:text-terracotta-600 hover:bg-cream-100' }}"
                                                     style="padding-left: 2.5rem;">
                                                 Semua {{ $category->name }}
                                             </button>
                                             @foreach($category->children as $child)
                                                 <button type="button" 
                                                         @click="document.getElementById('cat-input').value = '{{ $child->slug }}'; document.getElementById('filter-form').submit();"
                                                         class="w-full text-left pr-4 py-2 text-[13px] transition-colors {{ request('category') == $child->slug ? 'font-bold text-terracotta-600' : 'text-stone-500 hover:text-terracotta-600 hover:bg-cream-100' }}"
                                                         style="padding-left: 2.5rem;">
                                                     {{ $child->name }}
                                                 </button>
                                             @endforeach
                                         </div>
                                     @endif
                                 </div>
                             @endforeach
                        </div>
                    </div>

                    <!-- Custom Sort Dropdown -->
                    <div x-data="{ open: false }" class="flex-1 relative group" @click.away="open = false">
                        <input type="hidden" name="sort" id="sort-input" value="{{ request('sort') }}">
                        
                        <button type="button" @click="open = !open" class="w-full bg-cream-50/50 border border-cream-200 text-stone-800 py-3 pl-4 pr-10 rounded-xl focus:outline-none focus:ring-2 focus:ring-terracotta-500 font-sans text-xs sm:text-sm text-left font-medium hover:bg-white hover:shadow-sm shadow-inner truncate transition-all">
                            @php
                                $sortOptions = [
                                    '' => __('messages.shop.sort_newest'),
                                    'best_selling' => 'Terlaris',
                                    'price_asc' => 'Harga: Rendah ke Tinggi',
                                    'price_desc' => 'Harga: Tinggi ke Rendah'
                                ];
                                $currentSort = $sortOptions[request('sort')] ?? $sortOptions[''];
                            @endphp
                            {{ $currentSort }}
                        </button>
                        <div class="pointer-events-none absolute right-0 flex items-center pr-3 sm:pr-4 text-stone-400" style="top: 50%; transform: translateY(-50%);">
                            <svg class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>

                        <!-- Dropdown Panel -->
                        <div x-show="open" 
                             x-transition.opacity.duration.200ms
                             style="display: none;"
                             class="absolute z-50 w-full mt-2 bg-white border border-cream-200 rounded-xl shadow-[0_4px_25px_-5px_rgba(0,0,0,0.1)] py-2">
                            @foreach($sortOptions as $val => $label)
                                <button type="button" 
                                        @click="document.getElementById('sort-input').value = '{{ $val }}'; document.getElementById('filter-form').submit();"
                                        class="w-full text-left px-4 py-2.5 text-sm transition-colors {{ request('sort') == $val || (request('sort') == '' && $val == '') ? 'font-bold text-terracotta-600 bg-cream-50' : 'text-stone-700 hover:bg-cream-50 hover:text-terracotta-600' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
            
            @if(request()->anyFilled(['search', 'category', 'sort', 'color']))
                <div class="mt-3 flex justify-end">
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-bold tracking-widest uppercase text-terracotta-500 hover:text-terracotta-600 transition-colors bg-rose-50 hover:bg-rose-100 px-4 py-2 rounded-full shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        {{ __('messages.shop.clear_filters') }}
                    </a>
                </div>
            @endif
        </form>

        <!-- Product Grid -->
        <div class="w-full">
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
                                    class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-stone-600 shadow-md transition-all duration-200 hover:scale-110 focus:outline-none hover:text-rose-500"
                                    :class="inWishlist ? '!text-rose-500 bg-rose-50/95' : ''" title="Save to Wishlist">
                                    <svg class="h-5 w-5" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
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
                            <div class="flex flex-1 flex-col p-4 sm:p-6">
                                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400">NORA</span>
                                <h3 class="mt-1 font-serif-elegant text-lg text-stone-900 font-medium">
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                
                                <!-- Rating -->
                                <div class="mt-2 flex items-center justify-between">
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
                                <div class="mt-1 flex items-center gap-1.5">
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
                        <div class="col-span-3 text-center py-12 text-stone-500">
                            {{ __('messages.shop.no_products') }}
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Links -->
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            </div>
    </section>

@endsection
