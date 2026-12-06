@extends('layouts.app')

@section('content')

    <section class="py-16 pb-32 lg:pb-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="cartApp()">
        <h1 class="font-serif-elegant text-3xl font-light text-stone-900 tracking-wide mb-12">{{ __('messages.cart.title') }}</h1>

        @if(empty($cart))
            <div class="rounded-2xl border border-dashed border-cream-300 bg-white/40 p-16 text-center">
                <svg class="mx-auto h-16 w-16 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                <h3 class="mt-4 font-serif-elegant text-xl font-medium text-stone-700">{{ __('messages.cart.empty') }}</h3>
                <p class="mt-2 text-sm text-stone-500 font-sans">{{ __('messages.cart.empty_desc') }}</p>
                <div class="mt-8">
                    <a href="{{ route('shop') }}" class="rounded-full bg-terracotta-500 px-8 py-3 text-sm font-semibold tracking-widest uppercase text-white hover:bg-terracotta-600 transition-colors">
                        {{ __('messages.cart.go_to_shop') }}
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                
                <!-- Items list -->
                <div class="lg:col-span-8">
                    <!-- Header -->
                    <div class="flex items-center gap-4 pb-4 mb-4 border-b border-cream-200 pl-4 sm:pl-6">
                        <div class="flex items-center justify-center shrink-0">
                            <input type="checkbox" @change="selected = $event.target.checked ? Object.keys(cart) : []" :checked="selected.length === Object.keys(cart).length && Object.keys(cart).length > 0" class="h-5 w-5 rounded border-stone-300 text-terracotta-600 focus:ring-terracotta-500 cursor-pointer">
                        </div>
                        <div class="text-sm font-bold text-stone-900 tracking-wide">
                            {{ __('messages.cart.select_all') }}
                        </div>
                    </div>

                    @foreach($cart as $id => $item)
                        <div class="flex gap-3 sm:gap-6 py-4 sm:py-6 border-b border-cream-200 bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-cream-200/40 mb-4">
                            <!-- Checkbox (Left side) -->
                            <div class="pt-2 shrink-0">
                                <input type="checkbox" x-model="selected" value="{{ $id }}" class="h-5 w-5 rounded border-stone-300 text-terracotta-600 focus:ring-terracotta-500 cursor-pointer">
                            </div>
                            
                            <!-- Main Content -->
                            <div class="flex-1 flex flex-col gap-3 sm:gap-4 min-w-0">
                                
                                <!-- Top Row (Image + Details) -->
                                <div class="flex gap-3 sm:gap-4">
                                    <!-- Image -->
                                    <div class="h-20 w-20 sm:h-24 sm:w-24 shrink-0 overflow-hidden rounded-md bg-stone-100 border border-cream-200">
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                                    </div>
                                    
                                    <!-- Details -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-serif-elegant text-sm sm:text-base text-stone-900 line-clamp-2 leading-snug">
                                            <a href="{{ route('product.detail', $item['slug']) }}" class="hover:text-terracotta-500 transition-colors">{{ $item['name'] }}</a>
                                        </h3>
                                        @if(isset($item['size']) && $item['size'] || isset($item['color']) && $item['color'])
                                            <p class="text-xs sm:text-sm text-stone-500 mt-1 font-sans truncate">
                                                @if(isset($item['size']) && $item['size']) {{ $item['size'] }} @endif
                                                @if(isset($item['color']) && $item['color']) @if(isset($item['size']) && $item['size']) | @endif {{ $item['color'] }} @endif
                                            </p>
                                        @endif
                                        <div class="font-sans text-sm sm:text-base font-bold text-stone-950 mt-1 sm:mt-2">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Bottom Row (Actions + Qty) -->
                                <div class="flex items-center justify-between mt-1 sm:mt-2">
                                    <!-- Actions -->
                                    <div class="flex items-center text-xs sm:text-sm font-semibold font-sans text-stone-800">
                                        <!-- Remove Button -->
                                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="underline hover:text-rose-500 transition-colors" title="{{ __('messages.cart.remove') }}">{{ __('messages.cart.remove') }}</button>
                                        </form>
                                    </div>
                                    
                                    <!-- Qty Control -->
                                    <div class="flex justify-center shrink-0">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center border border-stone-200 rounded-full bg-white px-1 shadow-sm">
                                            @csrf
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="px-2 sm:px-3 py-1 sm:py-1.5 text-stone-500 hover:text-stone-950 font-bold transition-colors">&minus;</button>
                                            <span class="w-6 sm:w-8 text-center text-xs sm:text-sm font-sans font-medium text-stone-900">{{ $item['quantity'] }}</span>
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 sm:px-3 py-1 sm:py-1.5 text-stone-500 hover:text-stone-950 font-bold transition-colors">&plus;</button>
                                        </form>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary Panel -->
                <div class="lg:col-span-4 sticky top-28 self-start z-10">
                    <div class="rounded-2xl bg-white border border-cream-200 p-6 sm:p-8 shadow-sm">
                        <h2 class="font-serif-elegant text-lg sm:text-xl font-semibold text-stone-900 border-b border-cream-200 pb-4">{{ __('messages.cart.summary') }}</h2>
                        
                        <!-- Promo Code Section -->
                        <div class="mt-4 sm:mt-6 mb-4 sm:mb-6 pb-4 sm:pb-6 border-b border-cream-200">
                            @if(session()->has('promo'))
                                <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 p-3 rounded-lg">
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5 text-emerald-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="text-xs sm:text-sm font-semibold text-emerald-800">{{ __('messages.cart.promo_code') }}: {{ session('promo.code') }}</span>
                                    </div>
                                    <form action="{{ route('cart.promo.remove') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] sm:text-xs font-semibold text-rose-600 hover:text-rose-800 underline">{{ __('messages.cart.remove') }}</button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('cart.promo.apply') }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="promo_code" placeholder="{{ __('messages.cart.enter_promo') }}" class="flex-1 rounded-md border-cream-300 bg-white px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 uppercase" required>
                                    <button type="submit" class="rounded-md bg-stone-900 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-stone-800 transition-colors">{{ __('messages.cart.apply') }}</button>
                                </form>
                            @endif
                        </div>

                        <div class="space-y-3 sm:space-y-4">
                            <div class="flex justify-between text-xs sm:text-sm text-stone-600">
                                <span>{{ __('messages.cart.subtotal') }}</span>
                                <span class="font-semibold text-stone-900" x-text="'Rp ' + formatRupiah(subtotal)">
                                    Rp {{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']), 0, ',', '.') }}
                                </span>
                            </div>
                            
                            @if(session()->has('promo'))
                            <div class="flex justify-between text-xs sm:text-sm text-rose-500 font-medium" x-show="discount > 0">
                                <span>{{ __('messages.cart.discount') }} ({{ session('promo.code') }})</span>
                                <span x-text="'- Rp ' + formatRupiah(discount)">
                                    - Rp 0
                                </span>
                            </div>
                            @endif

                            <div class="flex justify-between text-xs sm:text-sm text-stone-600 border-b border-cream-200 pb-3 sm:pb-4">
                                <span>{{ __('messages.cart.shipping') }}</span>
                                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-stone-500">{{ __('messages.cart.calculated') }}</span>
                            </div>
                            
                            <!-- Desktop Total (Hidden on Mobile) -->
                            <div class="hidden lg:flex justify-between text-base font-bold text-stone-950 pt-2">
                                <span>{{ __('messages.cart.total') }}</span>
                                <span x-text="'Rp ' + formatRupiah(total)">
                                </span>
                            </div>
                        </div>

                        <!-- Desktop Action Buttons -->
                        <div class="mt-8 space-y-3 hidden md:block">
                            <form action="{{ route('checkout.init') }}" method="POST">
                                @csrf
                                <template x-for="item in selected">
                                    <input type="hidden" name="selected_items[]" :value="item">
                                </template>
                                <button type="submit" :disabled="selected.length === 0" class="flex w-full items-center justify-center rounded-md bg-stone-900 py-4 px-6 text-sm font-semibold tracking-widest uppercase text-white hover:bg-stone-800 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm">
                                    {{ __('messages.cart.proceed') }}
                                </button>
                            </form>
                            
                            <a :href="selected.length > 0 ? whatsappUrl : '#'" :class="selected.length === 0 ? 'opacity-50 pointer-events-none' : ''" target="_blank" rel="noopener noreferrer" class="flex w-full items-center justify-center rounded-md border border-[#25D366] bg-white py-4 px-6 text-sm font-semibold tracking-widest uppercase text-[#25D366] hover:bg-[#25D366] hover:text-white transition-all duration-300">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                {{ __('messages.cart.checkout_wa') }}
                            </a>
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- Fixed Bottom Action Bar on Mobile -->
            <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-stone-200 z-50 block md:hidden shadow-md pb-[env(safe-area-inset-bottom,0px)]">
                <div class="flex items-stretch justify-between w-full overflow-hidden" style="height: 48px;">
                    <!-- Mobile Select All -->
                    <div class="flex items-center pl-6 sm:pl-8 pr-2 shrink-0">
                        <input type="checkbox" @change="selected = $event.target.checked ? Object.keys(cart) : []" :checked="selected.length === Object.keys(cart).length && Object.keys(cart).length > 0" class="h-4 w-4 rounded-sm border-stone-300 focus:ring-0 cursor-pointer" style="color: #ee4d2d;">
                        <span class="ml-2 text-xs text-stone-600 whitespace-nowrap">Semua</span>
                    </div>

                    <!-- Mobile Total -->
                    <div class="flex-1 min-w-0 overflow-hidden flex flex-col justify-center text-right">
                        <div class="flex items-center justify-end gap-1 flex-nowrap leading-tight min-w-0">
                            <span class="text-[10px] sm:text-xs text-stone-500 shrink-0">Total</span>
                            <span class="text-[13px] sm:text-sm font-bold truncate text-stone-900" x-text="'Rp ' + formatRupiah(total)"></span>
                        </div>
                        <div class="text-[9px] sm:text-[10px] truncate mt-0.5 text-terracotta-600 font-medium" x-show="discount > 0">
                            Hemat <span x-text="'Rp ' + formatRupiah(discount)"></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="shrink-0 h-full ml-3 sm:ml-4">
                        <form action="{{ route('checkout.init') }}" method="POST" class="h-full">
                            @csrf
                            <template x-for="item in selected">
                                <input type="hidden" name="selected_items[]" :value="item">
                            </template>
                            <button type="submit" :disabled="selected.length === 0" class="flex h-full items-center justify-center text-xs font-semibold text-white bg-stone-900 hover:bg-stone-800 transition-colors disabled:bg-stone-300 disabled:text-stone-100 disabled:cursor-not-allowed whitespace-nowrap px-4 sm:px-6" style="min-width: 90px;">
                                Checkout (<span x-text="selected.length"></span>)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </section>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cartApp', () => ({
                cart: @json($cart),
                selected: Object.keys(@json($cart)),
                promo: @json(session('promo')),
                
                get subtotal() {
                    let sum = 0;
                    for (let key of this.selected) {
                        if (this.cart[key]) {
                            sum += this.cart[key].price * this.cart[key].quantity;
                        }
                    }
                    return sum;
                },
                
                get discount() {
                    if (!this.promo) return 0;
                    let d = 0;
                    if (this.promo.type === 'percent') {
                        d = this.subtotal * (this.promo.value / 100);
                    } else {
                        d = this.promo.value;
                    }
                    return d > this.subtotal ? this.subtotal : d;
                },
                
                get total() {
                    return this.subtotal - this.discount;
                },
                
                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                },
                
                get whatsappUrl() {
                    let text = "Halo CS Nora! Saya ingin checkout pesanan berikut:\n";
                    for (let key of this.selected) {
                        if (this.cart[key]) {
                            let item = this.cart[key];
                            let size = item.size ? " Size: " + item.size : "";
                            let color = item.color ? " Color: " + item.color : "";
                            text += "- " + item.name + " (" + item.quantity + "x)" + size + color + "\n";
                        }
                    }
                    if (this.promo && this.discount > 0) {
                        text += "Promo Code: " + this.promo.code + "\n";
                    }
                    text += "Total (sebelum ongkir): Rp " + this.formatRupiah(this.total) + "\n\n";
                    text += "Tolong bantu proses pesanan saya, terima kasih!";
                    return "https://wa.me/6281234567890?text=" + encodeURIComponent(text);
                }
            }));
        });
    </script>

@endsection
