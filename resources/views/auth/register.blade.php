@extends('layouts.app')

@section('content')

    <section class="py-20 mx-auto max-w-md px-4">
        <div class="bg-white rounded-3xl border border-cream-200 p-8 shadow-md">
            
            <div class="text-center pb-6 border-b border-cream-100">
                <span class="font-serif-elegant text-2xl tracking-[0.2em] text-stone-900">NORA</span>
                <h1 class="mt-2 font-serif-elegant text-3xl font-light text-stone-900">{{ __('messages.auth.create_account') }}</h1>
                <p class="mt-1 text-xs text-stone-500 font-sans tracking-wide">{{ __('messages.auth.register_desc') }}</p>
            </div>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mt-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-800 text-xs font-sans">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <!-- Name -->
                <div class="relative">
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder=" " required autofocus class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="name" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.full_name') }}</label>
                </div>

                <!-- Email -->
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="email" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.email') }}</label>
                </div>

                <!-- Password -->
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="password" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.password') }}</label>
                </div>

                <!-- Confirm Password -->
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="password_confirmation" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.confirm_password') }}</label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="flex w-full items-center justify-center rounded-full bg-terracotta-500 py-3.5 px-6 text-sm font-semibold tracking-widest uppercase text-white shadow hover:bg-terracotta-600 hover:scale-[1.01] active:scale-95 transition-all duration-300">
                        {{ __('messages.auth.create_account') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-xs text-stone-500 border-t border-cream-100 pt-6">
                {{ __('messages.auth.has_account') }} 
                <a href="{{ route('login') }}" class="font-bold text-terracotta-500 hover:underline ml-1">{{ __('messages.auth.login_here') }}</a>
            </div>

        </div>
    </section>

@endsection
