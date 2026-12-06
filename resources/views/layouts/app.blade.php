<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'NORA - Premium Hijab Fashion Brand')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo.jpg') }}">
    
    <!-- Swiper JS & CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine JS for simple micro-interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Global Alpine Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('wishlist', {
                count: {{ count(session()->get('wishlist', [])) }}
            })
        })
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream-100 font-sans text-stone-800 antialiased selection:bg-terracotta-200 selection:text-terracotta-900">

    <!-- Header Navigation -->
    <header x-data="{ scrolled: false, mobileMenuOpen: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" 
            :class="scrolled ? 'bg-cream-100/95 backdrop-blur-md border-cream-200/50 shadow-sm py-0' : '{{ request()->routeIs('home') ? 'bg-transparent' : 'bg-cream-100' }} border-transparent py-2'" 
            class="{{ request()->routeIs('home') ? 'fixed w-full' : 'sticky' }} top-0 z-50 border-b transition-all duration-500">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="group flex items-center relative py-2">
                        <span class="font-serif-elegant text-2xl sm:text-3xl font-medium tracking-[0.2em] sm:tracking-[0.4em] text-[#B8A696] group-hover:opacity-80 transition-opacity">NORA</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex space-x-10 items-center">
                    <a href="{{ route('new-in') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 hover:scale-105 transition-all duration-300">{{ __('messages.nav.new_in') }}</a>
                    
                    <!-- Mega Menu for Shop -->
                    <div class="relative group" x-data="{ shopOpen: false }" @mouseenter="shopOpen = true" @mouseleave="shopOpen = false">
                        <a href="{{ route('shop') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-all duration-300 flex items-center gap-1">
                            {{ __('messages.nav.shop') }}
                            <svg class="w-3 h-3 transition-transform duration-300" :class="shopOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </a>
                        
                        <!-- Dropdown Panel -->
                        <div x-show="shopOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute top-full left-1/2 -translate-x-1/2 pt-6 w-[500px] z-50" style="display: none;">
                            <div class="bg-white/95 backdrop-blur-md border border-cream-200 rounded-xl shadow-xl">
                                <div class="grid grid-cols-2 gap-6 p-8">
                                    <div>
                                        <h4 class="font-serif-elegant text-lg text-stone-900 mb-4 border-b border-cream-200 pb-2">{{ __('messages.nav.categories') }}</h4>
                                        <ul class="space-y-3 relative z-20">
                                            @foreach($layoutCategories as $cat)
                                                <li x-data="{ subOpen: false }" @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="relative">
                                                    <a href="{{ route('shop') }}?category={{ $cat->slug }}" class="flex justify-between items-center text-sm text-stone-600 hover:text-terracotta-500 hover:translate-x-1 transition-all">
                                                        {{ $cat->name }}
                                                        @if($cat->children->count() > 0)
                                                            <svg class="w-4 h-4 text-stone-400 transition-colors" :class="subOpen ? 'text-terracotta-500' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                        @endif
                                                    </a>
                                                    
                                                    @if($cat->children->count() > 0)
                                                        <!-- Submenu (Appears below the parent category) -->
                                                        <div x-show="subOpen" x-transition.opacity.duration.200ms class="mt-2 ml-4 pl-3 border-l border-cream-200" style="display: none;">
                                                            <ul class="space-y-2">
                                                                @foreach($cat->children as $child)
                                                                    <li>
                                                                        <a href="{{ route('shop') }}?category={{ $child->slug }}" class="flex items-center text-sm text-stone-500 hover:text-terracotta-500 hover:translate-x-1 transition-all gap-2">
                                                                            <span class="text-cream-400 text-[10px]">-</span> {{ $child->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="bg-cream-100 rounded-lg p-6 flex flex-col justify-center items-center text-center relative overflow-hidden group/promo">
                                        <div class="absolute inset-0 bg-stone-900/5 opacity-0 group-hover/promo:opacity-100 transition-opacity"></div>
                                        <h4 class="font-serif-elegant text-xl text-stone-900 mb-2 relative z-10">{{ __('messages.nav.signature_silk') }}</h4>
                                        <p class="text-xs text-stone-600 mb-4 relative z-10">{{ __('messages.nav.discover_scarves') }}</p>
                                        <a href="{{ route('shop') }}?category=hijab" class="text-xs font-bold uppercase tracking-widest text-terracotta-600 border-b border-terracotta-600 pb-1 hover:text-terracotta-700 relative z-10">{{ __('messages.nav.shop_now') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('sale') }}" class="font-sans text-sm font-bold tracking-widest text-rose-600 hover:text-rose-700 hover:scale-105 transition-all duration-300">{{ __('messages.nav.sale') }}</a>
                    <a href="{{ route('lookbook') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 hover:scale-105 transition-all duration-300">Lookbook</a>
                    <a href="{{ route('about') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 hover:scale-105 transition-all duration-300">{{ __('messages.nav.about') }}</a>
                    <a href="{{ route('track.index') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 hover:scale-105 transition-all duration-300">Track Order</a>
                </nav>

                <!-- Icons (Search, User, Cart, Hamburger) -->
                <div class="flex items-center space-x-2 sm:space-x-4 md:space-x-6">
                    
                    <!-- Language Switcher -->
                    <div class="hidden md:flex items-center space-x-2 text-xs font-bold tracking-widest text-stone-500">
                        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-terracotta-600' : 'hover:text-stone-800 transition-colors' }}">EN</a>
                        <span>|</span>
                        <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'text-terracotta-600' : 'hover:text-stone-800 transition-colors' }}">ID</a>
                    </div>

                    <!-- Search -->
                    <div class="relative" x-data="{ query: '', results: [], show: false, search() {
                        if(this.query.length < 2) { this.results = []; this.show = false; return; }
                        fetch('/api/search?q=' + this.query)
                            .then(res => res.json())
                            .then(data => { this.results = data; this.show = true; });
                    }}">
                        <form action="{{ route('shop') }}" method="GET" class="flex items-center border-b py-1 transition-colors duration-300" 
                             :class="(!scrolled && {{ request()->routeIs('home') ? 'true' : 'false' }}) ? 'border-white' : 'border-stone-300'">
                            <input type="text" name="search" x-model="query" @input.debounce.300ms="search" @focus="if(results.length > 0) show = true" @click.away="show = false" placeholder="{{ __('messages.nav.search') }}" 
                                   class="bg-transparent border-none focus:outline-none focus:ring-0 text-sm w-16 sm:w-24 md:w-32 p-0 transition-colors duration-300 font-medium text-stone-900 placeholder-stone-900" />
                            <button type="submit" class="focus:outline-none">
                                <svg class="h-4 w-4 transition-colors duration-300 text-stone-900 hover:text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.604 10.604z" />
                                </svg>
                            </button>
                        </form>
                        
                        <div x-show="show" style="display: none;" class="absolute top-full mt-2 right-0 w-64 bg-white rounded-md shadow-lg border border-cream-200 overflow-hidden z-50">
                            <template x-for="product in results" :key="product.id">
                                <a :href="'/product/' + product.slug" class="flex items-center p-3 hover:bg-cream-50 transition-colors border-b border-cream-100 last:border-b-0">
                                    <img :src="'/' + product.image" alt="" class="h-10 w-10 object-cover rounded bg-cream-100 mr-3">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-bold text-stone-800 truncate" x-text="product.name"></h4>
                                        <template x-if="product.is_on_sale">
                                            <p class="text-[10px] font-semibold text-rose-600">
                                                <span class="text-stone-400 line-through mr-1" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(product.price)"></span>
                                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(product.sale_price)"></span>
                                            </p>
                                        </template>
                                        <template x-if="!product.is_on_sale">
                                            <p class="text-[10px] text-stone-500 font-semibold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(product.price)"></p>
                                        </template>
                                    </div>
                                </a>
                            </template>
                            <div x-show="results.length === 0 && query.length >= 2" class="p-4 text-center text-xs text-stone-500">
                                No products found.
                            </div>
                        </div>
                    </div>

                    <!-- User Account / Admin Link -->
                    <div class="relative" x-data="{ open: false }">
                        @auth
                            <button @click="open = !open" class="flex items-center space-x-1 text-stone-700 hover:text-terracotta-500 transition-colors focus:outline-none" title="Account">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                <span class="hidden lg:inline text-xs font-medium max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            </button>
                            <!-- Dropdown menu -->
                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none" style="display: none;">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-cream-100">Admin Panel</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="block w-full">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-stone-700 hover:bg-cream-100">{{ __('messages.nav.logout') }}</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-stone-700 hover:text-terracotta-500 transition-colors" title="{{ __('messages.nav.login') }}">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </a>
                        @endauth
                    </div>

                    <!-- Wishlist -->
                    <a id="wishlist-icon-nav" href="{{ route('wishlist.index') }}" class="relative text-stone-700 hover:text-rose-500 transition-all duration-300" title="Wishlist">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                        <span x-data x-show="$store.wishlist.count > 0" x-cloak class="absolute -top-2 -right-2 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white" x-text="$store.wishlist.count">
                        </span>
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" id="cart-icon-nav" class="relative text-stone-700 hover:text-terracotta-500 transition-all duration-300" title="Cart">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span x-data x-show="$store.cart.count > 0" x-cloak id="cart-badge" class="absolute -top-2 -right-2 flex h-5 w-5 items-center justify-center rounded-full bg-terracotta-500 text-[10px] font-bold text-white transition-transform duration-300" x-text="$store.cart.count">
                        </span>
                    </a>
                    
                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-stone-900 hover:text-terracotta-500 transition-colors focus:outline-none" title="Menu">
                        <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-md border-b border-cream-200 shadow-lg py-4 px-6 flex flex-col space-y-2" style="display: none;">
            <a href="{{ route('new-in') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-colors border-b border-cream-100 pb-2">{{ __('messages.nav.new_in') }}</a>
            <a href="{{ route('shop') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-colors border-b border-cream-100 pb-2">{{ __('messages.nav.shop') }}</a>
            <a href="{{ route('sale') }}" class="font-sans text-sm font-bold tracking-widest text-rose-600 hover:text-rose-700 transition-colors border-b border-cream-100 pb-2">{{ __('messages.nav.sale') }}</a>
            <a href="{{ route('lookbook') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-colors border-b border-cream-100 pb-2">Lookbook</a>
            <a href="{{ route('about') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-colors border-b border-cream-100 pb-2">{{ __('messages.nav.about') }}</a>
            <a href="{{ route('track.index') }}" class="font-sans text-sm tracking-widest text-stone-900 font-medium hover:text-terracotta-500 transition-colors border-b border-cream-100 pb-2">Track Order</a>
        </div>
    </header>

    <!-- Banner Notifications / Alerts -->
    @if(session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 2000)" x-show="show" x-transition.duration.500ms 
             class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 px-4 py-3 text-center text-sm font-medium relative z-50">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 2000)" x-show="show" x-transition.duration.500ms 
             class="bg-rose-50 border-b border-rose-200 text-rose-800 px-4 py-3 text-center text-sm font-medium relative z-50">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content Area -->
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @stack('scripts')

    <!-- Footer -->
    <footer class="bg-stone-950 text-stone-400 pt-16 pb-8 mt-auto border-t border-stone-900">
        <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-8 gap-y-12 lg:gap-16">
                <!-- Column 1: Brand Story -->
                <div class="col-span-2 md:col-span-1">
                    <div class="mb-4">
                        <h2 class="font-serif-elegant text-3xl font-medium tracking-[0.4em] text-white">NORA</h2>
                    </div>
                    <p class="text-sm leading-relaxed mb-6 font-light">
                        Menghadirkan koleksi busana muslim dan hijab premium yang memadukan keanggunan, kenyamanan, dan kualitas bahan terbaik untuk setiap wanita.
                    </p>
                    <div class="flex flex-col space-y-4">

                        <!-- Instagram -->
                         <a href="https://www.instagram.com/nora.idn?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-3 text-stone-500 hover:text-terracotta-400 transition-colors">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            <span class="text-sm font-light">Instagram</span>
                        </a>
                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@nora.idn?_r=1&_t=ZS-98xwGxzGd2D" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-3 text-stone-500 hover:text-terracotta-400 transition-colors">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.03 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.74-3.95-1.72-.1.65-.06 1.32-.06 1.98 0 2.53-.94 5.09-2.85 6.76-1.89 1.69-4.57 2.37-7.05 1.83-2.6-.54-4.92-2.39-5.91-4.88-.99-2.58-.65-5.69 1.04-7.94 1.62-2.14 4.35-3.32 7.02-2.92v4.06c-1.28-.19-2.67.15-3.56 1.14-.94 1.07-1.07 2.7-.37 3.97.71 1.25 2.19 1.99 3.6 1.81 1.55-.17 2.77-1.49 2.89-3.04.04-2.86-.01-5.71.01-8.57z"/></svg>
                            <span class="text-sm font-light">TikTok</span>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Shop -->
                <div class="col-span-1">
                    <h3 class="text-[11px] font-semibold text-white tracking-[0.2em] uppercase mb-5">Shop</h3>
                    <ul class="space-y-3 font-light">
                        <li><a href="{{ route('new-in') }}" class="text-sm hover:text-white transition-colors">{{ __('messages.nav.new_in') }}</a></li>
                        <li><a href="{{ route('shop') }}" class="text-sm hover:text-white transition-colors">{{ __('messages.nav.shop') }}</a></li>
                        <li><a href="{{ route('sale') }}" class="text-sm hover:text-white transition-colors">{{ __('messages.nav.sale') }}</a></li>
                        <li><a href="{{ route('lookbook') }}" class="text-sm hover:text-white transition-colors">{{ __('messages.nav.lookbook') }}</a></li>
                    </ul>
                </div>

                <!-- Column 3: Customer Care -->
                <div class="col-span-1">
                    <h3 class="text-[11px] font-semibold text-white tracking-[0.2em] uppercase mb-5">Customer Care</h3>
                    <ul class="space-y-3 font-light">
                        <li><a href="{{ route('about') }}" class="text-sm hover:text-white transition-colors">{{ __('messages.nav.about') }}</a></li>
                        <li><a href="{{ route('track.index') }}" class="text-sm hover:text-white transition-colors">Track Order</a></li>
                        <li><a href="#" class="text-sm hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="text-sm hover:text-white transition-colors">Shipping & Returns</a></li>
                        <li><a href="#" class="text-sm hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div class="col-span-2 md:col-span-1">
                    <h3 class="text-[11px] font-semibold text-white tracking-[0.2em] uppercase mb-5">Newsletter</h3>
                    <p class="text-xs font-light mb-4">Dapatkan info koleksi terbaru dan penawaran eksklusif dari kami.</p>
                    <form class="flex group">
                        <input type="email" placeholder="Alamat Email Anda" class="w-full bg-stone-900 border border-stone-800 rounded-l-md px-4 py-2 text-sm text-white focus:outline-none focus:border-stone-600 focus:ring-0 transition-colors">
                        <button type="button" class="bg-stone-800 hover:bg-stone-700 border border-l-0 border-stone-800 rounded-r-md px-4 py-2 text-white transition-colors flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                    
                    <div class="mt-8 flex flex-wrap gap-3 opacity-60 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-300">
                        <!-- Simple payment icons text -->
                        <span class="text-[10px] font-bold tracking-wider uppercase border border-stone-800 px-2 py-1 rounded">BCA</span>
                        <span class="text-[10px] font-bold tracking-wider uppercase border border-stone-800 px-2 py-1 rounded">Mandiri</span>
                        <span class="text-[10px] font-bold tracking-wider uppercase border border-stone-800 px-2 py-1 rounded">QRIS</span>
                        <span class="text-[10px] font-bold tracking-wider uppercase border border-stone-800 px-2 py-1 rounded">GoPay</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="mt-16 border-t border-stone-900 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-[10px] font-light tracking-widest uppercase">&copy; {{ date('Y') }} {{ __('messages.footer.brand') }} / Terracotta.</p>
                <div class="flex gap-4">
                    <a href="#" class="text-[10px] hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-[10px] hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Chat Menu (Hanya di Beranda) -->
    @if(request()->is('/'))
    <div x-data="{ open: false, showChat: false }" 
         x-init="showChat = window.scrollY > (document.getElementById('hero-section') ? document.getElementById('hero-section').offsetHeight : 100)"
         @scroll.window="showChat = window.scrollY > (document.getElementById('hero-section') ? document.getElementById('hero-section').offsetHeight : 100)"
         x-show="showChat"
         x-transition.opacity.duration.300ms
         style="display: none;"
         class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3"
         @click.away="open = false">
         
         <!-- Menu Items -->
         <div x-show="open" 
              x-transition:enter="transition ease-out duration-200 origin-bottom"
              x-transition:enter-start="opacity-0 translate-y-4 scale-95"
              x-transition:enter-end="opacity-100 translate-y-0 scale-100"
              x-transition:leave="transition ease-in duration-150 origin-bottom"
              x-transition:leave-start="opacity-100 translate-y-0 scale-100"
              x-transition:leave-end="opacity-0 translate-y-4 scale-95"
              class="flex flex-col gap-3 items-end mb-2">
             
             <!-- Instagram -->
             <a href="https://www.instagram.com/nora.idn?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" 
                class="flex items-center gap-3 group">
                 <span class="bg-white text-stone-600 text-xs font-bold px-3 py-1.5 rounded-lg shadow-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Instagram</span>
                 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-900 text-white shadow-lg hover:scale-110 transition-transform">
                     <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                 </div>
             </a>
             
             <!-- WhatsApp -->
             <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" 
                class="flex items-center gap-3 group">
                 <span class="bg-white text-stone-600 text-xs font-bold px-3 py-1.5 rounded-lg shadow-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">WhatsApp</span>
                 <div class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-900 text-white shadow-lg hover:scale-110 transition-transform">
                     <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                 </div>
             </a>
         </div>

        <!-- Toggle Button -->
        <button type="button" @click="open = !open"
                class="flex h-14 w-14 items-center justify-center rounded-full bg-stone-900 text-white shadow-lg hover:scale-110 hover:shadow-xl transition-transform duration-300 focus:outline-none" 
                title="Contact Us">
            <!-- Generic Chat Icon -->
            <svg x-show="!open" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <!-- Close Icon -->
            <svg x-show="open" x-cloak class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    @endif

    <!-- Toast Notification for Cart -->
    <div id="cart-toast" class="fixed top-24 right-4 z-50 transform transition-all duration-300 translate-x-full opacity-0 bg-white border-l-4 border-emerald-500 shadow-xl rounded-md px-6 py-4 flex items-center space-x-3 pointer-events-none">
        <svg class="h-6 w-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <div>
            <h4 class="text-sm font-bold text-stone-900">{{ __('messages.nav.cart_added_title') }}</h4>
            <p class="text-xs text-stone-500">{{ __('messages.nav.cart_added_desc') }}</p>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('cart', {
                count: {{ session('cart') ? count(session('cart')) : 0 }},
                setCount(newCount) {
                    this.count = newCount;
                }
            });
        });
    </script>
</body>
</html>
