@extends('layouts.app')

@section('content')

    <section class="py-20 mx-auto max-w-md px-4">
        <div class="bg-white rounded-3xl border border-cream-200 p-8 shadow-md">
            
            <div class="text-center pb-6 border-b border-cream-100">
                <span class="font-serif-elegant text-2xl tracking-[0.2em] text-stone-900">NORA</span>
                <h1 class="mt-2 font-serif-elegant text-3xl font-light text-stone-900">{{ __('messages.auth.welcome_back') }}</h1>
                <p class="mt-1 text-xs text-stone-500 font-sans tracking-wide">{{ __('messages.auth.login_desc') }}</p>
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

            <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-6">
                @csrf

                <!-- Email -->
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder=" " required autofocus class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                    <label for="email" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.email') }}</label>
                </div>

                <!-- Password -->
                <div>
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-6 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                        <label for="password" class="absolute left-4 top-2 text-[10px] font-bold tracking-widest uppercase text-stone-700 transition-all duration-300 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-xs peer-placeholder-shown:text-stone-500 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-[10px] peer-focus:text-terracotta-500 peer-focus:font-bold pointer-events-none">{{ __('messages.auth.password') }}</label>
                    </div>
                    <div class="flex items-center justify-end mt-1">
                        <a href="#" class="text-[10px] tracking-widest uppercase font-bold text-terracotta-500 hover:underline">{{ __('messages.auth.forgot_password') }}</a>
                    </div>
                </div>

                <!-- Remember me -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-stone-300 text-terracotta-600 focus:ring-terracotta-500">
                    <label for="remember" class="ml-2 block text-xs text-stone-600 font-sans cursor-pointer">{{ __('messages.auth.remember_me') }}</label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="flex w-full items-center justify-center rounded-full bg-terracotta-500 py-3.5 px-6 text-sm font-semibold tracking-widest uppercase text-white shadow hover:bg-terracotta-600 hover:scale-[1.01] active:scale-95 transition-all duration-300">
                        {{ __('messages.auth.sign_in') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-xs text-stone-500 border-t border-cream-100 pt-6">
                {{ __('messages.auth.no_account') }} 
                <a href="{{ route('register') }}" class="font-bold text-terracotta-500 hover:underline ml-1">{{ __('messages.auth.register_here') }}</a>
            </div>

        </div>
    </section>

@endsection
