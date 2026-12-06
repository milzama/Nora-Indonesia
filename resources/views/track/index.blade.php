@extends('layouts.app')

@section('content')

    <section class="py-16 mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 sm:p-10 rounded-2xl border border-cream-200 shadow-sm text-center">
            
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cream-100 text-stone-900 mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>

            <h1 class="font-serif-elegant text-3xl font-light text-stone-900 tracking-wide mb-3">Track Your Order</h1>
            <p class="text-sm text-stone-600 font-sans mb-8">
                Enter your Order ID and the Email Address or Phone Number used during checkout to check the status of your package.
            </p>

            @if(session('error'))
                <div class="mb-6 p-4 text-sm text-rose-700 bg-rose-50 rounded-lg border border-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('track.process') }}" method="POST" class="space-y-6 text-left">
                @csrf
                
                <div class="relative">
                    <input type="text" name="order_id" id="order_id" value="{{ old('order_id') }}" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans uppercase">
                    <label for="order_id" class="absolute left-4 top-2 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Order ID (e.g., NORA-00012)</label>
                </div>

                <div class="relative">
                    <input type="text" name="contact" id="contact" value="{{ old('contact') }}" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="contact" class="absolute left-4 top-2 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Email Address or Phone Number</label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex items-center justify-center rounded-lg bg-stone-900 py-3.5 px-6 text-sm font-bold tracking-widest uppercase text-white hover:bg-stone-850 active:scale-95 transition-all shadow-md hover:shadow-lg">
                        Track Order
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
