@extends('layouts.app')

@section('content')

    <section class="bg-[#ECE6DB]/50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-serif-elegant text-4xl sm:text-5xl font-light text-stone-900 tracking-wide">{{ __('messages.contact.title') }}</h1>
            <p class="mt-3 font-sans text-sm text-stone-600 tracking-widest uppercase">{{ __('messages.contact.subtitle') }}</p>
        </div>
    </section>

    <section class="py-20 mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            
            <!-- Contact Info -->
            <div class="space-y-8 flex flex-col justify-center">
                <div>
                    <h2 class="font-serif-elegant text-2xl font-light text-stone-900 mb-4">{{ __('messages.contact.support') }}</h2>
                    <p class="text-sm text-stone-600 font-sans leading-relaxed">
                        {{ __('messages.contact.desc') }}
                    </p>
                </div>

                <div class="space-y-4 text-sm text-stone-700 font-sans">
                    <div class="flex items-center space-x-3">
                        <svg class="h-5 w-5 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 00-2 2z"/></svg>
                        <span>support@norahijab.com</span>
                    </div>

                    <div class="flex items-center space-x-3">
                        <svg class="h-5 w-5 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+62 812-3456-7890</span>
                    </div>

                    <div class="flex items-center space-x-3">
                        <svg class="h-5 w-5 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Nora Showroom, Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>

            <!-- Simple Contact Form -->
            <div class="bg-white p-8 rounded-2xl border border-cream-200 shadow-sm">
                <form class="space-y-4" onsubmit="event.preventDefault(); alert('{{ __('messages.contact.success') }}');">
                    <div>
                        <label for="c-name" class="block text-xs font-bold tracking-wider uppercase text-stone-750">{{ __('messages.contact.name') }}</label>
                        <input type="text" id="c-name" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>
                    <div>
                        <label for="c-email" class="block text-xs font-bold tracking-wider uppercase text-stone-750">{{ __('messages.contact.email') }}</label>
                        <input type="email" id="c-email" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>
                    <div>
                        <label for="c-msg" class="block text-xs font-bold tracking-wider uppercase text-stone-750">{{ __('messages.contact.message') }}</label>
                        <textarea id="c-msg" rows="4" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500" placeholder="{{ __('messages.contact.placeholder') }}"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-full bg-stone-900 text-white py-3 text-xs font-semibold uppercase tracking-wider hover:bg-stone-850 transition-colors">
                        {{ __('messages.contact.send') }}
                    </button>
                </form>
            </div>

        </div>
    </section>

@endsection
