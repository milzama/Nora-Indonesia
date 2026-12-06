@extends('layouts.app')

@section('content')

    <!-- About Header -->
    <section class="bg-white py-6 sm:py-8 flex items-center justify-center">
        <div class="text-center flex flex-col items-center px-4 max-w-4xl mx-auto">
            <span class="font-sans text-[9px] sm:text-[10px] font-bold tracking-[0.4em] uppercase text-stone-400 mb-2">{{ $setting->subtitle ?? __('messages.about.subtitle') }}</span>
            <h1 class="font-serif-elegant text-4xl sm:text-5xl lg:text-5xl font-light text-stone-800 tracking-wider">{{ $setting->title ?? __('messages.about.title') }}</h1>
            @if(isset($setting) && $setting->description)
                <p class="text-xs text-stone-500 max-w-xl mx-auto font-sans leading-relaxed mt-4">{{ $setting->description }}</p>
            @endif
        </div>
    </section>

    <section class="pt-8 pb-20 mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center space-y-8 font-sans">
        <p class="text-lg text-stone-700 leading-relaxed font-light">
            {{ $setting->paragraph_1 ?? __('messages.about.p1') }}
        </p>
        <p class="text-stone-600 leading-relaxed text-sm">
            {{ $setting->paragraph_2 ?? __('messages.about.p2') }}
        </p>

        <div class="pt-8">
            <a href="{{ route('shop') }}" class="inline-block rounded-full bg-terracotta-500 px-8 py-3.5 text-sm font-semibold tracking-widest uppercase text-white shadow-lg hover:bg-terracotta-600 transition-colors">
                {{ __('messages.about.explore') }}
            </a>
        </div>
    </section>

@endsection
