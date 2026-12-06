<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nora Admin - Dashboard Portal</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('head')
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-stone-50 font-sans text-stone-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar Navigation -->
        <div :class="sidebarOpen ? 'fixed flex' : 'hidden md:flex md:flex-shrink-0'"
             x-bind:style="sidebarOpen ? 'top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;' : ''">
            
            <!-- Overlay (mobile only) -->
            <div x-show="sidebarOpen" class="fixed md:hidden bg-stone-900" style="top: 0; left: 0; right: 0; bottom: 0; opacity: 0.8;" @click="sidebarOpen = false"></div>

            <div class="relative flex flex-col w-64 bg-stone-900 border-r border-stone-850 h-full" style="z-index: 10000;">
                <!-- Close Button (Mobile Only) -->
                <button @click="sidebarOpen = false" class="absolute top-6 right-4 text-stone-400 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                
                <div class="flex items-center h-20 px-6 bg-stone-950">
                    <span class="font-serif-elegant text-2xl tracking-[0.2em] text-white">NORA ADMIN</span>
                </div>
                <div class="flex-1 flex flex-col overflow-y-auto">
                    <nav class="flex-1 px-4 py-6 space-y-2">
                        
                        <!-- Dashboard link -->
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.dashboard' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/></svg>
                            Overview
                        </a>

                        <!-- Products link -->
                        <a href="{{ route('admin.products') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.products' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            Manage Products
                        </a>

                        <!-- Categories link -->
                        <a href="{{ route('admin.categories') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.categories' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            Manage Categories
                        </a>

                        <!-- Orders link -->
                        <a href="{{ route('admin.orders') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.orders' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Manage Orders
                        </a>


                        <!-- Posts link -->
                        <a href="{{ route('admin.posts') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.posts' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15M9 11l3 3L22 4"/></svg>
                            Manage Blog
                        </a>

                        <!-- OOTD Inspirations link -->
                        <a href="{{ route('admin.ootd_inspirations') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.ootd_inspirations' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            OOTD Inspirations
                        </a>
                        
                        <!-- Hero Slider link -->
                        <a href="{{ route('admin.hero_slides') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.hero_slides' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Manage Hero Slider
                        </a>
                        <!-- About Settings link -->
                        <a href="{{ route('admin.about_settings') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.about_settings' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15M9 11l3 3L22 4"/></svg>
                            About Page Settings
                        </a>
                        
                        <!-- Page Headers link -->
                        <a href="{{ route('admin.page_headers') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.page_headers' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15M9 11l3 3L22 4"/></svg>
                            Page Headers
                        </a>

                        <!-- Reviews link -->
                        <a href="{{ route('admin.reviews') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.reviews' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                            Manage Reviews
                        </a>

                        <!-- Promos link -->
                        <a href="{{ route('admin.promos') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.promos' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                            Manage Promos
                        </a>

                        <!-- Lookbooks link -->
                        <a href="{{ route('admin.lookbooks') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.lookbooks' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Manage Lookbooks
                        </a>


                        <!-- Sales Report link -->
                        <a href="{{ route('admin.reports.sales') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ Route::currentRouteName() === 'admin.reports.sales' ? 'bg-terracotta-500 text-white' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Sales Report
                        </a>

                        <!-- Frontend Site Link -->
                        <a href="{{ route('home') }}" class="flex items-center px-4 py-3 text-sm font-medium text-stone-400 rounded-lg hover:bg-stone-800 hover:text-white transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            View Live Shop
                        </a>

                    </nav>
                </div>
            </div>
        </div>

        <!-- Main Portal Container -->
        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            
            <!-- Top bar -->
            <div class="relative z-10 flex-shrink-0 flex h-20 bg-white border-b border-cream-200 shadow-sm">
                <!-- Mobile sidebar toggle -->
                <button @click="sidebarOpen = true" class="px-4 border-r border-stone-200 text-stone-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-terracotta-500 md:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Profile summary -->
                <div class="flex-1 px-8 flex justify-between">
                    <div class="flex items-center">
                        <h2 class="text-lg font-medium text-stone-700">@yield('page_title', 'Dashboard')</h2>
                    </div>
                    <div class="ml-4 flex items-center md:ml-6 space-x-4">

                        <span class="text-xs text-stone-500 font-medium">Logged in as: <span class="font-bold text-stone-700">{{ auth()->user()->name }}</span></span>
                        
                        <!-- Logout form -->
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 px-4 py-2 text-xs font-semibold uppercase tracking-wider transition-colors">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none p-8">
                
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-250 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-250 text-rose-800 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('admin_content')

            </main>
        </div>

    </div>

    @yield('scripts')
</body>
</html>
