@extends('layouts.app')

@section('content')

    <section class="pt-6 pb-16 mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center">
        
        <!-- Only show Thank You header if NOT pending Midtrans payment -->
        @if(! (in_array($order->payment_method, ['QRIS', 'E-Wallet']) && $order->payment_status === 'pending') )
            <!-- Success Check Icon -->
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 mb-6">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>

            <h1 class="font-serif-elegant text-4xl font-light text-stone-900 tracking-wide">Thank You for Your Order!</h1>
            <p class="mt-3 text-stone-650 text-sm font-sans tracking-wide uppercase">Your order is now being processed.</p>
            <p class="mt-1 text-xs text-stone-500 font-sans">Order Invoice: <span class="font-bold text-stone-800">#NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span></p>
        @endif

        <!-- Payment Details -->
        <!-- Payment Details -->
        @if(in_array($order->payment_method, ['QRIS', 'E-Wallet']))
            @php
                $snapToken = $order->snap_token;
                $paymentInfo = json_decode($order->payment_info, true);
                $qrUrl = $paymentInfo['qrUrl'] ?? null;
                
                // Try to find VA number or payment code if it's not a QR
                $payCode = $paymentInfo['payCode'] ?? $paymentInfo['va_number'] ?? $paymentInfo['payment_code'] ?? null;
                $expirationTime = $order->created_at->addMinutes(10)->timestamp * 1000;
            @endphp

            @if($snapToken && $order->payment_status === 'pending')
                <div class="bg-white rounded-2xl border border-cream-200 p-6 sm:p-12 text-center shadow-sm flex flex-col items-center justify-center w-full"
                     x-data="{ 
                        timeLeft: '00:00', 
                        expired: false,
                        init() {
                            const countDownDate = {{ $expirationTime }};
                            const x = setInterval(() => {
                                const now = new Date().getTime();
                                const distance = countDownDate - now;
                                
                                if (distance < 0) {
                                    clearInterval(x);
                                    this.expired = true;
                                    this.timeLeft = '00:00';
                                    setTimeout(() => window.location.reload(), 1500);
                                } else {
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    this.timeLeft = minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0');
                                }
                            }, 1000);
                        }
                     }">
                    
                    <h2 class="font-serif-elegant text-2xl font-light text-stone-900 mb-2">Selesaikan Pembayaran Anda</h2>
                    <p class="text-sm text-stone-650 leading-relaxed font-sans mb-6">
                        Silakan selesaikan pembayaran sesuai instruksi berikut.
                    </p>
                    
                    <!-- Countdown Timer -->
                    <div class="mb-6 p-4 rounded-xl inline-block" :class="expired ? 'bg-rose-50 text-rose-600' : 'bg-terracotta-50 text-terracotta-700'">
                        <p class="text-xs uppercase tracking-widest font-bold mb-1" x-text="expired ? 'Waktu Habis' : 'Sisa Waktu Pembayaran'"></p>
                        <p class="text-3xl font-mono font-bold tracking-widest" x-text="timeLeft"></p>
                    </div>
                    
                    @if($qrUrl)
                        <!-- Native QR Code Display -->
                        <div class="mb-6 p-4 bg-white border border-stone-200 rounded-xl shadow-sm inline-block">
                            <img src="{{ $qrUrl }}" alt="QRIS Code" class="w-64 h-64 object-contain mx-auto">
                            <p class="mt-4 text-sm text-stone-500 uppercase tracking-wide">Total Pembayaran</p>
                            <p class="font-bold text-2xl text-terracotta-600 tracking-wider">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    @elseif($payCode)
                        <!-- Native VA / Pay Code Display -->
                        <div class="mb-6 p-6 bg-stone-50 border border-stone-200 rounded-xl shadow-sm inline-block w-full max-w-md"
                             x-data="{ copied: false, copyCode() { navigator.clipboard.writeText('{{ $payCode }}'); this.copied = true; setTimeout(() => this.copied = false, 2000); } }">
                            <p class="text-sm text-stone-500 mb-2 uppercase tracking-wide">Kode Pembayaran / Nomor VA</p>
                            <div @click="copyCode()" class="flex items-center justify-between gap-3 bg-white p-3 sm:p-4 rounded-lg border border-stone-200 cursor-pointer hover:border-terracotta-300 transition-colors group overflow-hidden" title="Klik untuk menyalin">
                                <div class="flex-1 min-w-0 text-[16px] sm:text-2xl lg:text-3xl font-mono font-bold text-terracotta-600 tracking-wider break-all text-left">
                                    {{ $payCode }}
                                </div>
                                <div class="shrink-0 text-stone-400 group-hover:text-terracotta-600 transition-colors" :class="{ 'text-emerald-500 group-hover:text-emerald-500': copied }">
                                    <svg x-show="!copied" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <svg x-show="copied" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                            <p x-show="copied" x-transition.opacity x-cloak class="text-emerald-600 text-xs mt-2 font-medium text-left">Nomor VA berhasil disalin!</p>
                        </div>
                    @else
                        <!-- Raw Display for Debugging or Unknown API Format -->
                        <div class="mb-6 p-6 bg-stone-50 border border-stone-200 rounded-xl shadow-sm inline-block w-full max-w-2xl text-left overflow-auto">
                            <p class="text-sm text-stone-500 mb-2 uppercase tracking-wide">Data Pembayaran:</p>
                            <pre class="text-xs text-stone-700 font-mono">{{ json_encode($paymentInfo, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif

                </div>
            @elseif($order->payment_status === 'canceled')
                <div class="mt-12 bg-white rounded-2xl border border-cream-200 p-8 text-center shadow-sm">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h2 class="font-serif-elegant text-2xl font-light text-stone-900 mb-2">Order Canceled</h2>
                    <p class="text-sm text-stone-650 leading-relaxed font-sans">
                        Waktu pembayaran telah habis atau pesanan dibatalkan. Silakan membuat pesanan baru.
                    </p>
                </div>
            @elseif($order->payment_status === 'paid')
                <div class="mt-12 bg-white rounded-2xl border border-cream-200 p-8 text-center shadow-sm">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="font-serif-elegant text-2xl font-light text-stone-900 mb-2">Payment Successful</h2>
                    <p class="text-sm text-stone-650 leading-relaxed font-sans">
                        Your payment via Midtrans has been verified.
                    </p>
                </div>
            @else
                <div class="mt-12 bg-white rounded-2xl border border-cream-200 p-8 text-left shadow-sm">
                    <h2 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Online Payment</h2>
                    <p class="text-sm text-stone-650 leading-relaxed font-sans text-rose-600">
                        Failed to generate payment token from Payment Gateway. Please contact support.
                    </p>
                </div>
            @endif
        @else
            <!-- COD Details -->
            <div class="mt-12 bg-white rounded-2xl border border-cream-200 p-8 text-left shadow-sm">
                <h2 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Cash on Delivery (COD) Information</h2>
                <p class="text-sm text-stone-650 leading-relaxed font-sans">
                    Please prepare the cash payment of <span class="font-bold text-stone-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span> to be paid to the courier when your package arrives at your shipping address.
                </p>
            </div>
        @endif

        <!-- Shipping & Order Items summary -->
        <div class="mt-8 bg-white rounded-2xl border border-cream-200 p-8 text-left shadow-sm">
            <h3 class="font-serif-elegant text-xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-4">Shipping Destination</h3>
            <p class="text-sm font-semibold text-stone-900 font-sans">{{ $order->customer_name }}</p>
            <p class="text-xs text-stone-500 font-sans mt-0.5">{{ $order->customer_phone }} | {{ $order->customer_email }}</p>
            <p class="text-sm text-stone-600 font-sans mt-2 whitespace-pre-line">{{ $order->shipping_address }}</p>
        </div>

        <!-- Order Items Detail List -->
        <div class="mt-8 bg-white rounded-2xl border border-cream-200 p-8 text-left shadow-sm">
            <h3 class="font-serif-elegant text-xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-4">Items Ordered</h3>
            <div class="divide-y divide-cream-100">
                @foreach($order->items as $item)
                    <div class="flex justify-between py-3 items-center">
                        <div class="text-sm font-sans text-stone-700">
                            <span class="font-semibold text-stone-900">{{ $item->product->name }}</span>
                            <span class="text-xs text-stone-500 ml-2">x{{ $item->quantity }}</span>
                        </div>
                        <span class="text-sm font-semibold text-stone-900 font-sans">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Back to Home -->
        <div class="mt-12 mb-32 pb-12">
            <a href="{{ route('home') }}" class="inline-block rounded-full border border-stone-850 bg-white px-8 py-3 text-sm font-semibold tracking-widest uppercase text-stone-900 hover:bg-stone-900 hover:text-white transition-all duration-300 shadow-sm">
                Return to Homepage
            </a>
        </div>
    </section>

@endsection
 