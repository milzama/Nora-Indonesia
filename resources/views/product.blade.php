@extends('layouts.app')

@section('content')

    <section class="pt-6 pb-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs font-medium tracking-wider uppercase text-stone-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-terracotta-500 transition-colors">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="mx-2.5 text-stone-300">/</span>
                        <a href="{{ route('shop') }}" class="hover:text-terracotta-500 transition-colors">Shop</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <span class="mx-2.5 text-stone-300">/</span>
                        <span class="text-stone-700">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div x-data="{ 
            mainImage: '{{ asset($product->image) }}', 
            colorsData: {{ json_encode($product->colors->map(function($c) { return ['name' => $c->name, 'sizes' => $c->sizes, 'stock' => $c->stock]; })->toArray()) }},
            selectedColor: '{{ $product->colors->count() > 0 ? $product->colors[0]->name : '' }}',
            selectedSize: '',
            sizeGuideOpen: false,
            get currentStock() {
                if (this.selectedColor) {
                    const c = this.colorsData.find(c => c.name === this.selectedColor);
                    return c && c.stock !== undefined ? c.stock : {{ $product->stock }};
                }
                return {{ $product->stock }};
            },
            get availableSizes() {
                if (!this.selectedColor) return [];
                const color = this.colorsData.find(c => c.name === this.selectedColor);
                return (color && color.sizes) ? color.sizes : [];
            },
            init() {
                if (this.availableSizes.length > 0) {
                    this.selectedSize = this.availableSizes[0];
                }
                this.$watch('selectedColor', () => {
                    if (this.availableSizes.length > 0) {
                        this.selectedSize = this.availableSizes[0];
                    } else {
                        this.selectedSize = '';
                    }
                });
            },
            isAdding: false,
            isBuyingNow: false,
            buyNow(e) {
                if (this.isAdding || this.isBuyingNow) return;
                this.isBuyingNow = true;
                const form = e.target.closest('form');
                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        const initForm = document.createElement('form');
                        initForm.method = 'POST';
                        initForm.action = '{{ route("checkout.init") }}';
                        
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';
                        initForm.appendChild(csrfInput);
                        
                        const itemInput = document.createElement('input');
                        itemInput.type = 'hidden';
                        itemInput.name = 'selected_items[]';
                        itemInput.value = data.cart_key;
                        initForm.appendChild(itemInput);
                        
                        document.body.appendChild(initForm);
                        initForm.submit();
                    } else {
                        alert(data.message || 'Error processing request');
                        this.isBuyingNow = false;
                    }
                }).catch(err => {
                    console.error(err);
                    this.isBuyingNow = false;
                });
            },
            addToCart(e) {
                if (this.isAdding) return;
                this.isAdding = true;
                const form = e.target;
                const formData = new FormData(form);
                const submitBtn = form.querySelector('button[type=submit]');
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        this.animateToCart(submitBtn);
                        Alpine.store('cart').setCount(data.cart_count);
                    } else {
                        alert(data.message || 'Error adding to cart');
                    }
                }).catch(err => {
                    console.error(err);
                }).finally(() => {
                    this.isAdding = false;
                });
            },
            animateToCart(btn) {
                const cartIcon = document.getElementById('cart-icon-nav');
                if(!btn || !cartIcon) return;
                
                const btnRect = btn.getBoundingClientRect();
                const cartRect = cartIcon.getBoundingClientRect();
                
                const iconClone = document.createElement('div');
                iconClone.innerHTML = '<svg class=\'w-6 h-6 text-white\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\' stroke-width=\'1.5\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z\' /></svg>';
                
                iconClone.style.position = 'fixed';
                iconClone.style.top = (btnRect.top + btnRect.height / 2 - 20) + 'px';
                iconClone.style.left = (btnRect.left + btnRect.width / 2 - 20) + 'px';
                iconClone.style.width = '40px';
                iconClone.style.height = '40px';
                iconClone.style.backgroundColor = '#d97757'; // terracotta-500
                iconClone.style.borderRadius = '50%';
                iconClone.style.display = 'flex';
                iconClone.style.alignItems = 'center';
                iconClone.style.justifyContent = 'center';
                iconClone.style.zIndex = '9999';
                iconClone.style.transition = 'all 700ms cubic-bezier(0.77, 0, 0.175, 1)'; // Strong ease-in-out for on-screen movement
                iconClone.style.boxShadow = '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)';
                
                document.body.appendChild(iconClone);
                
                // Force reflow
                iconClone.getBoundingClientRect();
                
                setTimeout(() => {
                    iconClone.style.top = (cartRect.top - 8) + 'px';
                    iconClone.style.left = (cartRect.left - 8) + 'px';
                    iconClone.style.transform = 'scale(0.5)';
                    iconClone.style.opacity = '0.5';
                }, 10);
                
                setTimeout(() => {
                    iconClone.remove();
                    // Pulse cart icon using a mechanical spring-like bump
                    cartIcon.style.transition = 'transform 300ms cubic-bezier(0.23, 1, 0.32, 1), color 300ms ease';
                    cartIcon.style.transform = 'scale(1.25)';
                    cartIcon.classList.add('text-terracotta-500');
                    setTimeout(() => {
                        cartIcon.style.transform = 'scale(1)';
                        cartIcon.classList.remove('text-terracotta-500');
                    }, 300);
                    
                    // Show toast
                    const toast = document.getElementById('cart-toast');
                    if(toast) {
                        toast.classList.remove('translate-x-full', 'opacity-0');
                        setTimeout(() => toast.classList.add('translate-x-full', 'opacity-0'), 3000);
                    }
                }, 710);
            },
            animateToWishlist(btn) {
                const wishlistIcon = document.getElementById('wishlist-icon-nav');
                if(!btn || !wishlistIcon) return;
                
                const btnRect = btn.getBoundingClientRect();
                const targetRect = wishlistIcon.getBoundingClientRect();
                
                const iconClone = document.createElement('div');
                iconClone.innerHTML = '<svg class=\'w-6 h-6 text-white\' fill=\'currentColor\' viewBox=\'0 0 24 24\' stroke-width=\'1.5\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z\' /></svg>';
                
                iconClone.style.position = 'fixed';
                iconClone.style.top = (btnRect.top + btnRect.height / 2 - 20) + 'px';
                iconClone.style.left = (btnRect.left + btnRect.width / 2 - 20) + 'px';
                iconClone.style.width = '40px';
                iconClone.style.height = '40px';
                iconClone.style.backgroundColor = '#f43f5e'; // rose-500
                iconClone.style.borderRadius = '50%';
                iconClone.style.display = 'flex';
                iconClone.style.alignItems = 'center';
                iconClone.style.justifyContent = 'center';
                iconClone.style.zIndex = '9999';
                iconClone.style.transition = 'all 700ms cubic-bezier(0.77, 0, 0.175, 1)';
                iconClone.style.boxShadow = '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)';
                
                document.body.appendChild(iconClone);
                
                iconClone.getBoundingClientRect();
                
                setTimeout(() => {
                    iconClone.style.top = (targetRect.top - 8) + 'px';
                    iconClone.style.left = (targetRect.left - 8) + 'px';
                    iconClone.style.transform = 'scale(0.5)';
                    iconClone.style.opacity = '0.5';
                }, 10);
                
                setTimeout(() => {
                    iconClone.remove();
                    wishlistIcon.style.transition = 'transform 300ms cubic-bezier(0.23, 1, 0.32, 1), color 300ms ease';
                    wishlistIcon.style.transform = 'scale(1.25)';
                    wishlistIcon.classList.add('text-rose-500');
                    setTimeout(() => {
                        wishlistIcon.style.transform = 'scale(1)';
                        wishlistIcon.classList.remove('text-rose-500');
                    }, 300);
                }, 710);
            }
        }" class="grid grid-cols-1 gap-8 lg:gap-10 lg:grid-cols-12 max-w-5xl mx-auto">
            
            <!-- Product Images (Left side) -->
            <!-- Product Images (Left side) -->
            <style>
                .product-gallery-wrapper {
                    display: flex;
                    flex-direction: column;
                    gap: 1rem;
                }
                .product-thumbnails {
                    display: flex;
                    flex-direction: row;
                    overflow-x: auto;
                    gap: 0.75rem;
                    width: 100%;
                    padding-bottom: 1rem;
                }
                .product-thumbnails > div {
                    width: 4rem; /* 16 * 0.25rem = 4rem (w-16) */
                    flex-shrink: 0;
                }
                .product-main-image {
                    flex: 1 1 0%;
                }
            
                /* Desktop (md: 768px and up): Thumbnails on left, Main image on right */
                @media (min-width: 768px) {
                    .product-gallery-wrapper {
                        flex-direction: row-reverse;
                        justify-content: flex-end;
                        gap: 1.5rem;
                    }
                    .product-thumbnails {
                        flex-direction: column;
                        overflow-y: auto;
                        overflow-x: hidden;
                        width: 4rem;
                        max-height: 80vh;
                        padding-bottom: 0;
                    }
                    .product-thumbnails > div {
                        width: 100%;
                    }
                }
                
                @media (min-width: 1024px) {
                    .product-thumbnails {
                        width: 5rem; /* lg:w-20 */
                    }
                }
            </style>

            <div class="lg:col-span-7 product-gallery-wrapper">
                @php
                    $allImages = [asset($product->image)];
                    foreach($product->images as $img) {
                        $allImages[] = asset($img->image_url);
                    }
                @endphp

                <!-- Main Image Area (Appears on top for mobile, on right for desktop) -->
                <div class="product-main-image flex flex-col space-y-4">
                    <div x-data="{ 
                        isHovered: false,
                        originX: '50%',
                        originY: '50%',
                        updateOrigin(e, container) { 
                            if (!container) return;
                            const rect = container.getBoundingClientRect(); 
                            const x = e.clientX - rect.left; 
                            const y = e.clientY - rect.top; 
                            this.originX = (x / rect.width) * 100 + '%';
                            this.originY = (y / rect.height) * 100 + '%';
                        } 
                    }"
                    x-ref="zoomContainer"
                    @mouseenter="isHovered = true"
                    @mouseleave="isHovered = false"
                    @mousemove="updateOrigin($event, $refs.zoomContainer)"
                    class="w-full overflow-hidden rounded-2xl border border-cream-200/50 bg-white relative cursor-zoom-in shadow-sm mx-auto"
                    style="max-width: 500px; aspect-ratio: 1/1;">
                    
                    <img id="main-product-image" :src="mainImage" alt="{{ $product->name }}" 
                         class="h-full w-full object-cover transition-transform duration-300 ease-out"
                         :style="`transform-origin: ${originX} ${originY}; transform: scale(${isHovered ? 2.5 : 1});`">
                    </div>
                </div>

                <!-- Thumbnail Gallery (Appears on bottom for mobile, on left for desktop) -->
                <div class="product-thumbnails hide-scrollbar px-2 md:px-0 shrink-0">
                    @foreach($allImages as $imgUrl)
                    <div>
                        <button @click="mainImage = '{{ $imgUrl }}'" type="button" 
                                class="aspect-square w-full overflow-hidden rounded-md transition-all duration-200 focus:outline-none" 
                                :class="{'ring-2 ring-stone-900 ring-offset-2 opacity-100': mainImage === '{{ $imgUrl }}', 'opacity-60 hover:opacity-100': mainImage !== '{{ $imgUrl }}'}">
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover rounded-md">
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Product Purchase Details (Right side) -->
            <div class="lg:col-span-5 flex flex-col justify-center">
                <div class="border-b border-cream-200 pb-6">
                    <span class="text-[10px] sm:text-xs font-bold tracking-[0.25em] uppercase text-terracotta-400">NORA COLLECTIONS</span>
                    <h1 class="mt-2 font-serif-elegant text-2xl sm:text-3xl lg:text-4xl font-light text-stone-900 leading-tight">{{ $product->name }}</h1>
                    
                    <div class="mt-3 flex items-center">
                        <div class="flex text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($product->average_rating))
                                    <svg class="w-4 h-4 fill-current" style="color: #D4AF37;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="w-4 h-4" fill="white" style="stroke: #1c1917; stroke-width: 1.5px;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endif
                            @endfor
                        </div>
                        <span class="ml-2 text-xs text-stone-500 font-medium">{{ number_format($product->average_rating, 1) }} ({{ $product->reviews_count }} Ulasan)</span>
                    </div>
                    
                    <div class="mt-4 flex items-center justify-between">
                        <div class="font-sans text-lg sm:text-xl lg:text-2xl font-bold text-stone-900">
                            @if($product->is_on_sale)
                                <span class="text-stone-400 line-through text-sm mr-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-rose-600">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                            @else
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            @endif
                        </div>
                        
                        <!-- Wishlist Toggle -->
                        <button type="button" 
                                x-data="{ inWishlist: {{ in_array($product->id, session()->get('wishlist', [])) ? 'true' : 'false' }}, toggle(btn) {
                                    fetch('/wishlist/toggle/{{ $product->id }}', {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                    }).then(res => res.json()).then(data => {
                                        const wasAdded = data.action === 'added';
                                        this.inWishlist = wasAdded;
                                        $store.wishlist.count = data.count;
                                        if (wasAdded) {
                                            const parentContext = Alpine.$data(document.querySelector('.max-w-5xl.mx-auto'));
                                            if (parentContext && typeof parentContext.animateToWishlist === 'function') {
                                                parentContext.animateToWishlist(btn);
                                            }
                                        }
                                    })
                                }}"
                                @click="toggle($event.currentTarget)"
                                :class="inWishlist ? 'text-rose-500' : 'text-stone-400 hover:text-rose-500'"
                                class="flex items-center justify-center p-2 rounded-full hover:bg-rose-50 transition-colors duration-300 focus:outline-none" title="Save to Wishlist">
                            <svg class="h-7 w-7" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Stock info -->
                    <div class="mt-3 flex items-center space-x-2">
                        <template x-if="currentStock > 0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100" x-text="`In Stock (${currentStock} items)`"></span>
                            </div>
                        </template>
                        <template x-if="currentStock <= 0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span class="text-xs font-semibold text-rose-800 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-100">Out of Stock</span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6 border-b border-cream-200 pb-6">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-stone-700 mb-4">Deskripsi</h3>
                    <div class="text-sm font-medium text-stone-900 leading-relaxed font-sans">
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </div>
                </div>

                @if($product->colors && $product->colors->count() > 0)
                <div class="mt-6 border-b border-cream-200 pb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="text-xs font-bold tracking-widest uppercase text-stone-700">Warna / Color:</h3>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        @foreach($product->colors as $color)
                        <button type="button" @click="selectedColor = '{{ $color->name }}'; mainImage = '{{ asset($color->image) }}'"
                                class="flex flex-col items-center space-y-2 group focus:outline-none">
                            <div :class="selectedColor === '{{ $color->name }}' ? 'ring-2 ring-stone-900 ring-offset-2' : 'ring-1 ring-cream-300 group-hover:ring-stone-400'"
                                 class="relative w-16 h-20 rounded-md overflow-hidden transition-all duration-200">
                                <img src="{{ asset($color->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $color->name }}">
                            </div>
                            <span :class="selectedColor === '{{ $color->name }}' ? 'text-stone-900 font-bold' : 'text-stone-500 group-hover:text-stone-700'" class="text-[10px] uppercase tracking-wider text-center transition-colors">
                                {{ $color->name }}
                            </span>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif

                <template x-if="availableSizes.length > 0 || {{ $product->size_guide_image ? 'true' : 'false' }}">
                <div class="mt-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-bold tracking-widest uppercase text-stone-700">
                            <span x-show="availableSizes.length > 0">{{ __('messages.product.size') }}</span>
                            <span x-show="availableSizes.length === 0">Ukuran (All Size)</span>
                        </h3>
                        @if($product->size_guide_image)
                        <button type="button" @click.prevent="sizeGuideOpen = true" class="flex items-center space-x-1 text-xs text-stone-500 hover:text-stone-900 focus:outline-none transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                            <span class="underline decoration-1 underline-offset-2">{{ __('messages.product.size_guide') }}</span>
                        </button>
                        @endif
                    </div>
                    <template x-if="availableSizes.length > 0">
                        <div class="flex flex-wrap gap-3">
                            <template x-for="size in availableSizes" :key="size">
                                <button type="button" @click="selectedSize = size"
                                        :class="selectedSize === size ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-700 border-cream-300 hover:border-stone-500'"
                                        class="border rounded-md py-2 px-4 text-sm font-semibold transition-colors duration-200 focus:outline-none min-w-[3rem] text-center"
                                        x-text="size">
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
                </template>

                <!-- Add to Cart Form -->
                <template x-if="currentStock > 0">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" @submit.prevent="addToCart" class="mt-8 space-y-6">
                        @csrf
                        
                        <input type="hidden" name="size" :value="selectedSize">
                        <input type="hidden" name="color" :value="selectedColor">
                        
                        <!-- Quantity selector -->
                        <div class="flex items-center space-x-4">
                            <label for="quantity" class="font-sans text-xs font-bold tracking-widest uppercase text-stone-700">Quantity</label>
                            <div class="flex items-center border border-cream-300 rounded-md bg-white">
                                <button type="button" onclick="const qty = document.getElementById('quantity'); if(qty.value > 1) qty.value--;" class="px-3 py-1.5 text-stone-600 hover:text-stone-950 focus:outline-none font-bold transition-transform active:scale-90">&minus;</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center border-0 bg-transparent py-1 text-sm font-sans focus:outline-none focus:ring-0 text-stone-900 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" onclick="const qty = document.getElementById('quantity'); if(qty.value < {{ $product->stock }}) qty.value++;" class="px-3 py-1.5 text-stone-600 hover:text-stone-950 focus:outline-none font-bold transition-transform active:scale-90">&plus;</button>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col space-y-3 mt-6">
                            <div class="flex items-center space-x-3">
                                <button type="submit" :disabled="isAdding || isBuyingNow" class="flex flex-1 items-center justify-center rounded-md bg-stone-100 py-3 px-6 text-sm font-semibold tracking-widest uppercase text-stone-900 border border-stone-200 hover:bg-stone-200 transition-all duration-150 ease-out active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!isAdding">{{ __('messages.product.add_to_cart') }}</span>
                                    <span x-show="isAdding" x-cloak class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-stone-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        {{ __('messages.product.adding') }}...
                                    </span>
                                </button>
                                
                                <button type="button" @click="buyNow($event)" :disabled="isAdding || isBuyingNow" class="flex flex-1 items-center justify-center rounded-md bg-stone-900 py-3 px-6 text-sm font-semibold tracking-widest uppercase text-white hover:bg-stone-800 transition-all duration-150 ease-out active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!isBuyingNow">{{ __('messages.product.buy_now') }}</span>
                                    <span x-show="isBuyingNow" x-cloak class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        {{ __('messages.product.processing') }}...
                                    </span>
                                </button>
                            </div>

                            <div>
                                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20memesan%20{{ urlencode($product->name) }}" target="_blank" class="flex w-full items-center justify-center rounded-md border border-stone-200 bg-white py-3 px-6 text-sm font-semibold tracking-widest uppercase text-stone-700 hover:bg-stone-50 hover:text-stone-900 transition-all duration-150 ease-out active:scale-[0.97]">
                                    <svg class="w-4 h-4 mr-2 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    {{ __('messages.product.checkout_wa') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </template>
                <template x-if="currentStock <= 0">
                    <div class="mt-8">
                        <button type="button" disabled class="w-full bg-stone-200 text-stone-500 py-4 rounded-xl font-bold tracking-wider uppercase text-sm cursor-not-allowed">
                            Out of Stock
                        </button>
                    </div>
                </template>
            </div>

            <!-- Size Guide Modal -->
            @if($product->size_guide_image)
            <div x-show="sizeGuideOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-stone-900/70 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                <div @click.away="sizeGuideOpen = false" class="bg-white rounded-2xl w-[85%] sm:w-full max-w-xs sm:max-w-md max-h-[90vh] overflow-hidden flex flex-col shadow-2xl mx-auto"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                    
                    <div class="flex items-center justify-between p-4 sm:p-5 border-b border-cream-200 bg-cream-50/50">
                        <h3 class="font-serif-elegant text-xl text-stone-900">Panduan Ukuran</h3>
                        <button type="button" @click="sizeGuideOpen = false" class="text-stone-400 hover:text-stone-900 hover:bg-stone-100 p-1.5 rounded-full transition-colors focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto p-6 sm:p-6 bg-white flex justify-center items-center">
                        <img src="{{ asset($product->size_guide_image) }}" alt="Size Guide for {{ $product->name }}" class="w-[90%] sm:w-auto max-w-full max-h-[50vh] sm:max-h-[70vh] object-contain mx-auto rounded-md">
                    </div>
                </div>
            </div>
            @endif

        </div>

        <!-- Reviews Section -->
        <div class="mt-12 border-t border-cream-200 pt-12">
            <div class="flex items-center justify-center gap-4 md:gap-6">
                <h2 class="font-serif-elegant text-2xl sm:text-3xl font-light text-stone-900 tracking-wide text-center">{{ __('messages.product.customer_reviews') }}</h2>
            </div>
            <div class="mt-2 mx-auto h-[1px] w-20 bg-terracotta-300"></div>

            <div class="mt-8 max-w-2xl mx-auto">
                <!-- Review Summary -->
                <div class="flex justify-center mb-10">
                    @if($product->reviews_count > 0)
                    <div class="flex items-center gap-4 bg-white border border-cream-200 rounded-full px-6 py-2.5 shadow-sm">
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-serif-elegant font-bold text-stone-900">{{ number_format($product->average_rating, 1) }}</span>
                            <svg class="w-5 h-5 fill-current" style="color: #D4AF37;" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <div class="w-px h-5 bg-cream-300"></div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-stone-500">{{ $product->reviews_count }} {{ __('messages.product.reviews') }}</p>
                    </div>
                    @else
                    <div class="flex items-center gap-3 bg-white border border-cream-200 rounded-full px-6 py-2.5 shadow-sm">
                        <svg class="h-4 w-4 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-stone-500">{{ __('messages.product.no_reviews') }}</p>
                    </div>
                    @endif
                </div>

                @auth
                    @php
                        $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
                            ->where('status', 'completed')
                            ->whereHas('items', function ($query) use ($product) {
                                $query->where('product_id', $product->id);
                            })
                            ->exists();
                    @endphp

                    @if($hasPurchased)
                        <!-- Review Form -->
                        <div class="bg-white border border-cream-200 rounded-2xl p-6 md:p-8 shadow-sm mb-12">
                            <form action="{{ route('product.review.store', $product->id) }}" method="POST">
                                @csrf
                                <h3 class="font-serif-elegant text-xl text-stone-900 mb-6 text-center">{{ __('messages.product.leave_review') }}</h3>
                                
                                <div class="mb-5 flex flex-col items-center" x-data="{ rating: 0, hover: 0 }">
                                    <label class="block text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-3">{{ __('messages.product.rating') }}</label>
                                    <div class="flex gap-2">
                                        <template x-for="i in 5">
                                            <button type="button" 
                                                @click="rating = i" 
                                                @mouseenter="hover = i" 
                                                @mouseleave="hover = 0"
                                                class="focus:outline-none transition-transform hover:scale-110">
                                                <svg class="w-8 h-8 transition-colors" 
                                                     :fill="i <= (hover || rating) ? 'currentColor' : 'white'"
                                                     :style="i <= (hover || rating) ? 'color: #D4AF37;' : 'stroke: #1c1917; stroke-width: 1.5px;'"
                                                     viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </button>
                                        </template>
                                    </div>
                                    <input type="hidden" name="rating" :value="rating" required>
                                </div>

                                <div class="mb-6">
                                    <textarea name="comment" id="comment" rows="3" class="w-full rounded-xl border-cream-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 focus:border-terracotta-500 focus:ring-1 focus:ring-terracotta-500 focus:bg-white transition-colors placeholder:text-stone-400" placeholder="{{ __('messages.product.comment_placeholder') }}"></textarea>
                                </div>

                                <div class="flex justify-center">
                                    <button type="submit" class="rounded-full bg-stone-900 px-8 py-3 text-xs font-bold tracking-widest uppercase text-white shadow-sm hover:bg-stone-800 transition-colors">
                                        {{ __('messages.product.submit_review') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
                <!-- Review Summary Box Ends Here -->
            </div>

            <div class="mt-8">
                <!-- Review List -->
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data>

                    <div class="flex flex-nowrap overflow-x-auto gap-6 pb-6 snap-x snap-mandatory scroll-smooth hide-scrollbar px-2 md:px-10" style="scrollbar-width: none; -ms-overflow-style: none;">
                    @forelse($product->reviews as $review)
                        @php
                            // Determine the name to show
                            $displayName = $review->source === 'shopee' && $review->reviewer_name 
                                            ? $review->reviewer_name 
                                            : ($review->user ? $review->user->name : 'Unknown Customer');
                            
                            // Mask the name
                            if ($review->source === 'shopee') {
                                $firstName = $displayName;
                                $censoredName = mb_substr($firstName, 0, 1) . str_repeat('*', max(1, mb_strlen($firstName) - 2)) . (mb_strlen($firstName) > 1 ? mb_substr($firstName, -1) : '');
                            } else {
                                $parts = explode(' ', $displayName);
                                $firstName = $parts[0] ?? '';
                                $lastName = $parts[1] ?? '';
                                $censoredName = mb_substr($firstName, 0, 1) . str_repeat('*', max(1, mb_strlen($firstName) - 2)) . (mb_strlen($firstName) > 1 ? mb_substr($firstName, -1) : '');
                                if ($lastName) {
                                    $censoredName .= ' ' . mb_substr($lastName, 0, 1) . '.';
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
                                @if($review->comment)
                                <p class="font-sans text-sm text-stone-600 mb-4 leading-relaxed">
                                    "{{ $review->comment }}"
                                </p>
                                @endif
                                
                                <!-- Seller Response -->
                                @if($review->seller_response)
                                <div class="bg-stone-50 border-l-2 border-terracotta-300 p-2.5 mb-2 rounded-r-md">
                                    <p class="text-[10px] font-semibold text-stone-600 mb-0.5">Respon Penjual:</p>
                                    <p class="text-[10px] text-stone-500 italic leading-snug">"{{ $review->seller_response }}"</p>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Reviewer Info -->
                            <div class="flex items-center justify-between mt-auto border-t border-cream-100 pt-3">
                                <p class="text-xs font-bold tracking-wider uppercase text-stone-900">{{ $censoredName }}</p>
                                <p class="text-[10px] text-stone-400">{{ $review->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->count() > 0)
            <div class="mt-2 pt-6 border-t border-cream-200">
            <div class="flex items-center justify-center">
                <h2 class="font-serif-elegant text-2xl sm:text-3xl font-light text-stone-900 tracking-wide text-center">{{ __('messages.product.related_products') }}</h2>
            </div>
                <div class="mt-2 mx-auto h-[1px] w-20 bg-terracotta-300"></div>

                <style>
                    .hide-scrollbar::-webkit-scrollbar { display: none; }
                    .related-card { width: 200px; min-width: 200px; }
                    @media (min-width: 640px) { .related-card { width: 280px; min-width: 280px; } }
                </style>
                <div class="mt-12 flex overflow-x-auto gap-6 md:gap-8 pb-8 snap-x snap-mandatory scroll-smooth hide-scrollbar" style="scrollbar-width: none; -ms-overflow-style: none;">
                    @foreach($relatedProducts as $relProduct)
                        <div class="related-card shrink-0 snap-start group relative flex flex-col overflow-hidden rounded-2xl bg-white border border-cream-200/50 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500">
                            <!-- Image Wrapper -->
                            <div class="relative aspect-[4/5] bg-cream-200 overflow-hidden">
                                <img src="{{ asset($relProduct->image) }}" alt="{{ $relProduct->name }}" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out">
                                
                                <!-- Wishlist Icon -->
                                <button type="button" 
                                    x-data="{ inWishlist: {{ in_array($relProduct->id, session()->get('wishlist', [])) ? 'true' : 'false' }}, toggle() {
                                        fetch('/wishlist/toggle/{{ $relProduct->id }}', {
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
                                    class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 backdrop-blur-sm border border-white shadow-sm transition-transform hover:scale-110 focus:outline-none text-stone-400 hover:text-rose-500"
                                    :class="inWishlist ? '!text-rose-500' : ''">
                                    <svg class="h-5 w-5" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Details -->
                            <div class="flex flex-1 flex-col p-6">
                                <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-terracotta-400">NORA</span>
                                <h3 class="mt-1 font-serif-elegant text-lg text-stone-900 font-medium">
                                    <a href="{{ route('product.detail', $relProduct->slug) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $relProduct->name }}
                                    </a>
                                </h3>
                                <div class="mt-2 font-sans text-sm font-semibold text-stone-900">
                                    @if($relProduct->is_on_sale)
                                        <span class="text-stone-400 line-through text-xs mr-1">Rp {{ number_format($relProduct->price, 0, ',', '.') }}</span>
                                        <span class="text-rose-600">Rp {{ number_format($relProduct->sale_price, 0, ',', '.') }}</span>
                                    @else
                                        Rp {{ number_format($relProduct->price, 0, ',', '.') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- View All Card -->
                    <div class="shrink-0 snap-center group relative flex flex-col items-center justify-center transition-all duration-300 min-h-[300px]" style="width: 180px; min-width: 180px;">
                        <a href="{{ route('shop') }}" class="flex flex-col items-center justify-center p-6 text-stone-500 hover:text-stone-900">
                            <span class="mb-4 rounded-full border border-stone-200 bg-white p-4 group-hover:border-stone-900 group-hover:bg-stone-900 group-hover:text-white transition-all duration-300">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                            <span class="font-serif-elegant text-lg tracking-wide group-hover:text-stone-900 transition-colors">Lihat Semua</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif

    </section>

@endsection
