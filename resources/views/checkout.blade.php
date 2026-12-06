@extends('layouts.app')

@section('content')

    <section class="py-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif-elegant text-3xl font-light text-stone-900 tracking-wide mb-8">Checkout</h1>

        @php
            $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
            $discount = 0;
            if (session()->has('promo')) {
                if (session('promo.type') == 'percent') {
                    $discount = $subtotal * (session('promo.value') / 100);
                } else {
                    $discount = session('promo.value');
                }
                if ($discount > $subtotal) $discount = $subtotal;
            }
        @endphp
        
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start" x-data="checkoutData()">
            
            <!-- Checkout Form (Left) -->
            <div class="lg:col-span-7 space-y-8">
                <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" @submit="isSubmitting = true">
                    @csrf
                    <input type="hidden" name="shipping_cost" :value="shippingCost">
                    <input type="hidden" name="shipping_service" :value="shippingService">
                    
                    <!-- Section 1: Contact -->
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-cream-200 shadow-sm space-y-6">
                        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-cream-100">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-white font-bold text-sm">1</div>
                            <h2 class="font-serif-elegant text-xl font-medium text-stone-900">Contact Information</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="relative">
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->check() ? auth()->user()->name : '') }}" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                                <label for="customer_name" class="absolute left-4 top-2 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Full Name</label>
                            </div>

                            <div class="relative">
                                <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required placeholder=" " class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans" @input="$event.target.value = $event.target.value.replace(/[^0-9+]/g, '')">
                                <label for="customer_phone" class="absolute left-4 top-2 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Phone Number</label>
                            </div>
                        </div>

                        <div class="relative">
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->check() ? auth()->user()->email : '') }}" placeholder=" " required class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                            <label for="customer_email" class="absolute left-4 top-2 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-2 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Email Address</label>
                        </div>
                    </div>

                    <!-- Section 2: Shipping -->
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-cream-200 shadow-sm space-y-6 mt-8">
                        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-cream-100">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-white font-bold text-sm">2</div>
                            <h2 class="font-serif-elegant text-xl font-medium text-stone-900">Shipping Details</h2>
                        </div>
                        
                        <div class="relative w-full z-20" @click.away="showAreaDropdown = false">
                            <label class="block font-sans text-xs font-bold tracking-widest uppercase text-stone-700">Search District / City</label>
                            <p class="text-[10px] text-stone-500 mt-0.5 mb-2 font-medium">Ketik nama Kecamatan, lalu pilih area yang Kode Pos-nya sesuai dengan kelurahan Anda.</p>
                            <div class="relative mt-2">
                             <input type="text" x-model="areaSearch" @input="debounceSearch" @focus="showAreaDropdown = areaResults.length > 0" placeholder="Type your district or city (e.g., Tebet)..." class="w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 py-2.5 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans" required autocomplete="off">
                                
                                <div x-show="isSearchingArea" class="absolute right-3 top-2.5">
                                    <svg class="animate-spin h-5 w-5 text-stone-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </div>
                            </div>

                            <!-- Dropdown -->
                            <div x-show="showAreaDropdown" class="absolute z-50 w-full mt-1 bg-white border border-cream-200 rounded-md shadow-lg max-h-60 overflow-y-auto" x-cloak>
                                <template x-for="area in areaResults" :key="area.id">
                                    <div @click="selectArea(area)" class="px-4 py-3 cursor-pointer hover:bg-cream-50 border-b border-cream-100 last:border-0">
                                        <p class="text-sm font-medium text-stone-900" x-text="area.name"></p>
                                    </div>
                                </template>
                                <div x-show="areaResults.length === 0 && areaSearch.length >= 3 && !isSearchingArea" class="px-4 py-3 text-sm text-stone-500">
                                    No areas found.
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="destination_area_id" :value="selectedAreaId">
                        <input type="hidden" name="destination_province" :value="selectedProvince">

                        <div>
                            <label for="shipping_address" class="block font-sans text-xs font-bold tracking-widest uppercase text-stone-700">Detailed Address</label>
                            <p class="text-[10px] text-stone-500 mt-0.5 mb-2 font-medium">Wajib diisi: Nama Jalan, Gang, RT/RW, Kelurahan/Desa, No. Rumah, dan patokan spesifik (contoh: pagar hitam sebelah Indomaret).</p>
                            <textarea name="shipping_address" id="shipping_address" rows="3" required placeholder="Street name, house number, details..." class="mt-2 w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 py-2.5 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">{{ old('shipping_address') }}</textarea>
                        </div>
                        
                        <!-- Courier Selection -->
                        <div x-show="availableRates.length > 0" class="pt-4 border-t border-cream-100" x-cloak>
                            <label class="block font-sans text-xs font-bold tracking-widest uppercase text-stone-700 mb-4">Select Courier Service</label>
                            <div class="space-y-3">
                                <template x-for="(rate, index) in availableRates" :key="index">
                                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none transition-colors duration-200"
                                           :class="selectedRateIndex == index ? 'border-terracotta-500 bg-terracotta-50/30' : 'border-cream-300 hover:border-terracotta-300'">
                                        <input type="radio" name="rate_index" :value="index" x-model="selectedRateIndex" class="sr-only" required>
                                        <div class="flex flex-1 justify-between items-center">
                                            <div class="flex flex-col">
                                                <span class="block text-sm font-bold text-stone-900" x-text="rate.service"></span>
                                                <span class="mt-1 flex items-center text-xs text-stone-500" x-text="'Est. Delivery: ' + rate.etd"></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="text-sm font-semibold text-terracotta-600" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(rate.cost)"></div>
                                                
                                                <!-- Active Indicator -->
                                                <div x-show="selectedRateIndex == index" class="text-terracotta-500">
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                                                </div>
                                                <!-- Empty spacer so price text doesn't jump when selected -->
                                                <div x-show="selectedRateIndex != index" class="w-5 h-5"></div>
                                            </div>
                                        </div>
                                    </label>
                                </template>
                            </div>
                        </div>
                        
                        <div x-show="isLoadingShipping" class="flex items-center justify-center py-6 text-stone-500" x-cloak>
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-terracotta-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-sm font-medium">Fetching best rates...</span>
                        </div>
                    </div>

                    <!-- Section 3: Payment -->
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-cream-200 shadow-sm space-y-6 mt-8">
                        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-cream-100">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-white font-bold text-sm">3</div>
                            <h2 class="font-serif-elegant text-xl font-medium text-stone-900">Payment</h2>
                        </div>
                        
                        <div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <!-- QRIS -->
                                <label class="relative flex flex-col items-center justify-center text-center cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none transition-colors duration-200"
                                       :class="paymentMethod === 'QRIS' ? 'border-terracotta-500 bg-terracotta-50/30' : 'border-cream-300 hover:border-terracotta-300'">
                                    <input type="radio" name="payment_method" value="QRIS" x-model="paymentMethod" @change="selectedChannel = 'QRIS'" class="sr-only" required>
                                    <div class="h-10 flex items-center justify-center mb-2">
                                        <svg class="w-8 h-8 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    </div>
                                    <span class="block text-sm font-bold text-stone-900">QRIS</span>
                                    <span class="mt-1 block text-[10px] text-stone-500 uppercase tracking-wide">0.7% Fee</span>
                                </label>

                                <!-- E-Wallets -->
                                <label class="relative flex flex-col items-center justify-center text-center cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none transition-colors duration-200"
                                       :class="paymentMethod === 'E-Wallet' ? 'border-terracotta-500 bg-terracotta-50/30' : 'border-cream-300 hover:border-terracotta-300'">
                                    <input type="radio" name="payment_method" value="E-Wallet" x-model="paymentMethod" @change="selectedChannel = ''" class="sr-only">
                                    <div class="h-10 flex items-center justify-center mb-2">
                                        <svg class="w-8 h-8 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="block text-sm font-bold text-stone-900">E-Wallets</span>
                                    <span class="mt-1 block text-[10px] text-stone-500 uppercase tracking-wide">Dynamic Fee</span>
                                </label>
                            </div>
                        </div>

                        <input type="hidden" name="payment_channel" :value="selectedChannel">
                        <input type="hidden" name="admin_fee" :value="adminFee">


                        <!-- E-Wallet Sub-options -->
                        <div x-show="paymentMethod === 'E-Wallet'" x-collapse class="mt-4 pt-4 border-t border-cream-100" x-cloak>
                            <label class="block font-sans text-xs font-bold tracking-widest uppercase text-stone-700 mb-4">Select E-Wallet</label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 text-left">
                                <template x-for="(fee, wallet) in ewallets" :key="wallet">
                                    <label class="relative flex items-center justify-between cursor-pointer rounded border p-4 shadow-sm focus:outline-none transition-colors duration-200"
                                           :class="selectedChannel === wallet ? 'border-terracotta-500 bg-terracotta-50' : 'border-cream-300 bg-white hover:border-terracotta-300'">
                                        <input type="radio" :name="paymentMethod === 'E-Wallet' ? 'payment_channel_radio' : ''" :value="wallet" x-model="selectedChannel" class="sr-only" :required="paymentMethod === 'E-Wallet'">
                                        <span class="block text-sm font-bold text-stone-800" x-text="wallet"></span>
                                        <span class="block text-xs font-medium text-stone-500" x-text="'Fee: ' + parseFloat((fee * 100).toFixed(2)) + '%'"></span>
                                    </label>
                                </template>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="relative pt-4 border-t border-cream-100">
                            <input type="text" name="notes" id="notes" value="{{ old('notes') }}" placeholder=" " class="peer w-full rounded-md border border-cream-300 bg-cream-50/50 px-4 pt-5 pb-2 text-stone-900 focus:outline-none focus:ring-1 focus:ring-terracotta-500 text-sm font-sans">
                            <label for="notes" class="absolute left-4 top-6 text-xs font-semibold text-stone-600 transition-all duration-200 peer-placeholder-shown:top-7.5 peer-placeholder-shown:text-sm peer-placeholder-shown:text-stone-400 peer-placeholder-shown:font-normal peer-focus:top-6 peer-focus:text-xs peer-focus:text-terracotta-500 peer-focus:font-semibold pointer-events-none">Additional Notes (Optional)</label>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Review Panel (Right, Sticky) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24 mt-8 lg:mt-0">
                <div class="rounded-2xl bg-stone-900 text-white p-8 shadow-xl relative overflow-hidden">
                    <!-- Decor element -->
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-stone-800 rounded-full opacity-50 blur-3xl pointer-events-none"></div>
                    
                    <h2 class="font-serif-elegant text-xl font-semibold mb-6 pb-4 border-b border-stone-700 relative z-10">Order Summary</h2>
                    
                    <!-- Items Summary List -->
                    <div class="mt-4 divide-y divide-stone-800 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar relative z-10">
                        @foreach($cart as $id => $item)
                            <div class="flex items-center justify-between py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="h-16 w-12 shrink-0 overflow-hidden rounded bg-stone-800 border border-stone-700">
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover opacity-90">
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium">{{ $item['name'] }}</h4>
                                        <span class="text-xs text-stone-400">Qty: {{ $item['quantity'] }}</span>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="border-t border-stone-700 pt-6 mt-6 space-y-4 relative z-10">
                        <div class="flex justify-between text-sm text-stone-300">
                            <span>Subtotal</span>
                            <span class="font-medium text-white">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @if($discount > 0)
                        <div class="flex justify-between text-sm text-terracotta-400 font-medium">
                            <span>Discount ({{ session('promo.code') }})</span>
                            <span>
                                - Rp {{ number_format($discount, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                        <div class="flex justify-between text-sm text-stone-300">
                            <span class="flex items-center gap-2">
                                Shipping 
                                <span x-show="shippingService" class="text-[10px] bg-stone-800 px-2 py-0.5 rounded text-stone-300 font-semibold border border-stone-700" x-text="shippingService"></span>
                            </span>
                            <span x-show="!isLoadingShipping" class="font-medium text-white" x-text="shippingCost > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost) : '-'"></span>
                            <span x-show="isLoadingShipping" class="text-xs text-stone-400 italic">Calculating...</span>
                        </div>
                        
                        <div x-show="adminFee > 0" class="flex justify-between text-sm text-stone-300 pt-2" x-cloak>
                            <span>Admin Fee <span x-show="selectedChannel" class="text-[10px] text-stone-400" x-text="'(' + selectedChannel + ')'"></span></span>
                            <span class="font-medium text-white" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(adminFee)"></span>
                        </div>
                        
                        <div class="flex justify-between text-lg font-bold text-white pt-4 border-t border-stone-700">
                            <span>Total</span>
                            <span class="text-terracotta-400" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal - discount + shippingCost + adminFee)">
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 relative z-10">
                        <button type="button" @click="submitForm" :disabled="isSubmitting || (availableRates.length > 0 && selectedRateIndex === null) || (['Bank Transfer', 'E-Wallet'].includes(paymentMethod) && !selectedChannel)" class="group flex w-full items-center justify-center rounded-lg bg-terracotta-500 py-4 px-6 text-sm font-bold tracking-widest uppercase text-white hover:bg-terracotta-600 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-terracotta-500/30">
                            <span x-show="!isSubmitting">Complete Order</span>
                            <span x-show="isSubmitting" class="flex items-center gap-2" x-cloak>
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Processing...
                            </span>
                            <svg x-show="!isSubmitting" class="ml-2 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                        
                        <p x-show="availableRates.length > 0 && selectedRateIndex === null" class="mt-3 text-center text-xs text-rose-400 font-medium" x-cloak>
                            Please select a shipping service first.
                        </p>
                    </div>
                </div>
                
                <!-- Trust Badges -->
                <div class="mt-6 flex items-center justify-center gap-6 opacity-60">
                    <div class="flex items-center gap-2 text-xs font-semibold text-stone-600 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Secure
                    </div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-stone-600 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Guaranteed
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05); 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2); 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.4); 
    }
</style>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutData', () => ({
            subtotal: {{ $subtotal }}, 
            discount: {{ $discount }}, 
            
            areaSearch: '',
            areaResults: [],
            isSearchingArea: false,
            showAreaDropdown: false,
            selectedAreaId: '',
            selectedProvince: '',
            selectedAreaName: '',
            searchTimeout: null,
            
            availableRates: [],
            selectedRateIndex: null,
            
            paymentMethod: '',
            selectedChannel: '',
            ewallets: {
                'GoPay': 0.02,
                'ShopeePay': 0.02,
                'DANA': 0.015,
                'OVO': 0.015
            },
            
            get adminFee() {
                if (this.paymentMethod === 'QRIS') {
                    const rawTotal = this.subtotal - this.discount + this.shippingCost;
                    return Math.ceil(rawTotal * 0.007);
                } else if (this.paymentMethod === 'E-Wallet' && this.selectedChannel && this.ewallets[this.selectedChannel]) {
                    const feeRate = this.ewallets[this.selectedChannel];
                    const rawTotal = this.subtotal - this.discount + this.shippingCost;
                    return Math.round(rawTotal * feeRate);
                }
                return 0;
            },
            
            isLoadingShipping: false,
            isSubmitting: false,
            
            get shippingCost() {
                if(this.selectedRateIndex !== null && this.availableRates[this.selectedRateIndex]) {
                    return this.availableRates[this.selectedRateIndex].cost;
                }
                return 0;
            },
            
            get shippingService() {
                if(this.selectedRateIndex !== null && this.availableRates[this.selectedRateIndex]) {
                    return this.availableRates[this.selectedRateIndex].service;
                }
                return '';
            },

            debounceSearch() {
                this.selectedAreaId = ''; 
                this.selectedProvince = '';
                this.selectedAreaName = '';
                this.availableRates = [];
                this.selectedRateIndex = null;
                
                if (this.areaSearch.length < 3) {
                    this.areaResults = [];
                    this.showAreaDropdown = false;
                    return;
                }
                
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    this.isSearchingArea = true;
                    fetch('/api/biteship/search-areas?q=' + encodeURIComponent(this.areaSearch))
                        .then(res => res.json())
                        .then(data => {
                            if(data.success && data.areas) {
                                this.areaResults = data.areas;
                                this.showAreaDropdown = true;
                            }
                        })
                        .finally(() => { this.isSearchingArea = false; });
                }, 500);
            },
            
            selectArea(area) {
                this.selectedAreaId = area.id;
                this.selectedProvince = area.administrative_division_level_1_name;
                this.selectedAreaName = area.name;
                this.areaSearch = area.name;
                this.showAreaDropdown = false;
                
                this.fetchRates();
            },
            
            fetchRates() {
                this.availableRates = [];
                this.selectedRateIndex = null;
                this.isLoadingShipping = true;
                
                fetch('/api/shipping-rates', {
                    method: 'POST', 
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{csrf_token()}}' },
                    body: JSON.stringify({ 
                        destination_area_id: this.selectedAreaId,
                        destination_province: this.selectedProvince
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success && data.rates && data.rates.length > 0) {
                        this.availableRates = data.rates;
                        this.selectedRateIndex = 0;
                    }
                })
                .finally(() => { this.isLoadingShipping = false; });
            },

            init() {
                // Initialize component
            },
            
            submitForm() {
                const form = document.getElementById('checkout-form');
                if(form.reportValidity()) {
                    if (this.availableRates.length > 0 && this.selectedRateIndex === null) {
                        return; // Prevent if rate not selected
                    }
                    this.isSubmitting = true;
                    form.submit();
                }
            }
        }))
    });
</script>
@endpush
