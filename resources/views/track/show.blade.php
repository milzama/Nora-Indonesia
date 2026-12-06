@extends('layouts.app')

@section('content')

    <section class="py-12 sm:py-20 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12 sm:mb-16 relative">
            <a href="{{ route('track.index') }}" class="absolute left-0 top-1/2 -translate-y-1/2 hidden md:flex items-center text-sm font-semibold text-stone-500 hover:text-stone-900 transition-colors group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Track Another
            </a>
            <h1 class="font-serif-elegant text-3xl sm:text-4xl font-light text-stone-900 tracking-wide mb-2">Order #NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-xs sm:text-sm text-stone-500 font-sans tracking-wide uppercase">Placed on {{ $order->created_at->format('F j, Y') }}</p>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 items-start">
            
            <!-- Left Column: Main Info (8 cols) -->
            <div class="lg:col-span-7 xl:col-span-8 space-y-10">
                
                <!-- Status Timeline Box -->
                <div class="bg-white rounded-2xl border border-cream-200 p-8 sm:p-10 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.03)]">
                    <h2 class="text-xs font-bold text-stone-400 tracking-widest uppercase mb-8 text-center sm:text-left">Order Status</h2>
                    
                    @php
                        $statuses = ['pending', 'paid', 'shipped', 'completed'];
                        $currentIndex = array_search($order->status, $statuses);
                        $isCancelled = ($currentIndex === false && $order->status === 'cancelled');
                        $percentage = $currentIndex !== false ? ($currentIndex / (count($statuses) - 1)) * 100 : 0;
                    @endphp
                    
                    @if($isCancelled)
                        <div class="flex flex-col items-center justify-center py-6 text-rose-600 bg-rose-50 rounded-xl border border-rose-100">
                            <svg class="w-10 h-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-serif-elegant text-xl">Order Cancelled</span>
                        </div>
                    @else
                        <!-- Stepper -->
                        <div class="relative px-4 sm:px-8 mt-4 mb-6">
                            <!-- Background Line -->
                            <div class="absolute top-5 left-8 right-8 h-[2px] bg-cream-100 -translate-y-1/2 z-0 hidden sm:block"></div>
                            <!-- Active Line -->
                            <div class="absolute top-5 left-8 h-[2px] bg-stone-900 -translate-y-1/2 z-0 transition-all duration-700 hidden sm:block" style="width: calc({{ $percentage }}% - 4rem);"></div>
                            
                            <!-- Steps -->
                            <div class="relative z-10 flex flex-col sm:flex-row justify-between gap-6 sm:gap-0">
                                @foreach(['Pending', 'Paid', 'Shipped', 'Completed'] as $index => $label)
                                    @php
                                        $isActive = $currentIndex >= $index;
                                        $isCurrent = $currentIndex === $index;
                                    @endphp
                                    <div class="flex flex-row sm:flex-col items-center sm:w-20 text-left sm:text-center relative gap-4 sm:gap-0">
                                        <!-- Vertical Mobile Line -->
                                        @if(!$loop->last)
                                            <div class="absolute top-10 left-5 w-[2px] h-full bg-cream-100 sm:hidden z-[-1]"></div>
                                            @if($currentIndex > $index)
                                                <div class="absolute top-10 left-5 w-[2px] h-full bg-stone-900 sm:hidden z-[-1]"></div>
                                            @endif
                                        @endif

                                        <div class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center transition-colors duration-500 {{ $isActive ? 'bg-stone-900 text-white shadow-md' : 'bg-white border-2 border-cream-200 text-cream-300' }} {{ $isCurrent ? 'ring-4 ring-stone-900/10' : '' }}">
                                            @if($isActive)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            @else
                                                <span class="font-sans text-sm font-semibold">{{ $index + 1 }}</span>
                                            @endif
                                        </div>
                                        <div class="sm:mt-4">
                                            <span class="block text-sm font-bold uppercase tracking-widest {{ $isActive ? 'text-stone-900' : 'text-stone-400' }}">{{ $label }}</span>
                                            @if($isCurrent)
                                                <span class="hidden sm:block text-[10px] text-stone-500 mt-1">Current Status</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Shipping Info (If Shipped) -->
                @if($order->status === 'shipped' || $order->status === 'completed')
                <div class="bg-white rounded-2xl border border-cream-200 p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 rounded-full bg-cream-100 flex items-center justify-center text-stone-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </div>
                        <h2 class="font-serif-elegant text-xl font-light text-stone-900">Tracking Information</h2>
                    </div>
                    
                    <div class="bg-stone-50 rounded-xl p-5 border border-cream-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-stone-500 tracking-wider uppercase mb-1">Receipt Number</p>
                            <p class="text-lg font-bold text-stone-900 tracking-wide font-mono">{{ $order->tracking_number ?? 'Processing...' }}</p>
                        </div>
                        @if($order->tracking_number)
                        <button onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); alert('Tracking number copied!')" class="shrink-0 inline-flex justify-center items-center space-x-2 text-xs font-bold uppercase tracking-widest text-stone-700 hover:text-stone-900 bg-white border border-stone-200 px-5 py-2.5 rounded-full shadow-sm active:scale-95 transition-all hover:border-stone-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span>Copy Resi</span>
                        </button>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Items Ordered -->
                <div class="bg-white rounded-2xl border border-cream-200 overflow-hidden shadow-sm">
                    <div class="p-6 sm:p-8 border-b border-cream-100 bg-stone-50/50">
                        <h2 class="font-serif-elegant text-xl font-light text-stone-900">Items Ordered</h2>
                    </div>
                    <div class="p-6 sm:p-8 divide-y divide-cream-100">
                        @foreach($order->items as $item)
                            <div class="flex justify-between py-5 items-center gap-6 min-w-0 first:pt-0 last:pb-0">
                                <div class="flex items-center space-x-5 min-w-0">
                                    <div class="h-20 w-16 shrink-0 overflow-hidden rounded-lg bg-cream-100 border border-cream-200">
                                        <img src="{{ asset($item->product->image ?? 'images/placeholder.jpg') }}" alt="" class="h-full w-full object-cover text-transparent">
                                    </div>
                                    <div class="text-sm font-sans text-stone-700 min-w-0">
                                        <a href="{{ route('product.detail', $item->product->slug) }}" class="font-semibold text-stone-900 block truncate hover:text-terracotta-600 transition-colors" title="{{ $item->product->name }}">{{ $item->product->name }}</a>
                                        <div class="flex items-center gap-3 mt-1.5 text-xs text-stone-500">
                                            <span class="bg-cream-100 px-2 py-0.5 rounded text-stone-700 font-medium">Qty: {{ $item->quantity }}</span>
                                            <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-stone-900 shrink-0 whitespace-nowrap">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                
            </div>

            <!-- Right Column: Payment & Shipping Details (4 cols) -->
            <div class="lg:col-span-5 xl:col-span-4 space-y-8">
                
                <!-- Payment Summary -->
                <div class="bg-white rounded-2xl border border-cream-200 p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <h2 class="font-serif-elegant text-xl font-light text-stone-900 mb-6">Payment Summary</h2>
                    
                    <div class="space-y-4 mb-6 text-sm border-b border-cream-100 pb-6">
                        <div class="flex justify-between text-stone-600 gap-4">
                            <span>Subtotal</span>
                            <span class="font-medium text-stone-900 shrink-0">Rp {{ number_format($order->total_amount + $order->discount_amount - (preg_match('/Courier:\s*([^\s|]+)\s*\|\s*Notes:/', $order->notes) ? 15000 : 0), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600 gap-4">
                            <span>Shipping</span>
                            <span class="font-medium text-stone-900 shrink-0">Calculated</span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-terracotta-500 gap-4">
                            <span>Discount</span>
                            <span class="shrink-0">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-lg font-bold text-stone-900 pt-3 mt-3 gap-4">
                            <span>Total</span>
                            <span class="shrink-0">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold text-stone-400 tracking-widest uppercase mb-1.5">Payment Method</p>
                        <p class="text-sm font-semibold text-stone-900">{{ $order->payment_method }}</p>
                        
                        <div class="mt-5">
                            <p class="text-[10px] font-bold text-stone-400 tracking-widest uppercase mb-1.5">Payment Status</p>
                            @if($order->payment_status === 'paid')
                                <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">PAID</span>
                            @elseif($order->payment_status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">PENDING</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold bg-stone-100 text-stone-600 border border-stone-200">{{ strtoupper($order->payment_status) }}</span>
                            @endif
                        </div>

                        <!-- Actions -->
                        @if($order->payment_status === 'pending' && $order->status !== 'cancelled')
                            <div class="mt-8 border-t border-cream-100 pt-6">
                                @if($order->payment_method === 'Midtrans' && $order->snap_token)
                                    <button id="pay-button" class="w-full flex items-center justify-center rounded-full bg-stone-900 py-3.5 px-6 text-xs font-bold tracking-widest uppercase text-white hover:bg-stone-800 active:scale-95 transition-all shadow-md">
                                        Pay Now
                                    </button>
                                    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-DUMMYKEY') }}"></script>
                                    <script type="text/javascript">
                                        document.getElementById('pay-button').onclick = function(){
                                            snap.pay('{{ $order->snap_token }}', {
                                                onSuccess: function(result){ alert("Payment success!"); window.location.reload(); },
                                                onPending: function(result){ alert("Waiting for your payment!"); },
                                                onError: function(result){ alert("Payment failed!"); },
                                                onClose: function(){ alert('You closed the popup without finishing the payment'); }
                                            });
                                        };
                                    </script>
                                @elseif($order->payment_method === 'Bank Transfer')
                                    <a href="https://wa.me/62812345678?text=Halo%20Nora%20Hijab,%20saya%20ingin%20konfirmasi%20pembayaran%20untuk%20invoice%20%23NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}" target="_blank" class="w-full flex items-center justify-center space-x-2 rounded-full bg-[#25D366] text-white py-3.5 px-6 text-xs font-bold uppercase tracking-widest hover:bg-[#20ba59] active:scale-95 transition-all shadow-md">
                                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.289 3.507 8.491-.005 6.66-5.342 11.997-11.953 11.997-2.005 0-3.973-.504-5.729-1.463L0 24zm6.59-4.846c1.6.95 3.197 1.451 4.76 1.452 5.432 0 9.851-4.42 9.855-9.852.002-2.63-1.023-5.101-2.885-6.963C16.56 1.93 14.093.905 11.465.905c-5.436 0-9.855 4.42-9.859 9.853-.001 1.716.467 3.39 1.353 4.887l-.995 3.635 3.732-.977zm11.237-7.7c-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.15-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.568-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414-.074-.124-.272-.198-.57-.347z"/></svg>
                                        <span>Confirm via WA</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-2xl border border-cream-200 overflow-hidden shadow-sm">
                    <div class="p-6 sm:p-8 border-b border-cream-100 bg-stone-50/50">
                        <h2 class="font-serif-elegant text-xl font-light text-stone-900">Customer Details</h2>
                    </div>
                    <div class="p-6 sm:p-8 space-y-6">
                        <div>
                            <p class="text-[10px] font-bold text-stone-400 tracking-widest uppercase mb-1.5">Contact</p>
                            <p class="text-sm font-semibold text-stone-900">{{ $order->customer_name }}</p>
                            <p class="text-xs text-stone-500 mt-1">{{ $order->customer_phone }}</p>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $order->customer_email }}</p>
                        </div>
                        
                        <div class="pt-2 border-t border-cream-100">
                            <p class="text-[10px] font-bold text-stone-400 tracking-widest uppercase mt-4 mb-2">Shipping Address</p>
                            <p class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $order->shipping_address }}</p>
                            @if($order->notes)
                                <div class="mt-4 p-4 bg-cream-50 rounded-lg border border-cream-200">
                                    <p class="text-[10px] font-bold text-stone-400 tracking-widest uppercase mb-1">Notes</p>
                                    <p class="text-xs text-stone-600 italic">"{{ $order->notes }}"</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
