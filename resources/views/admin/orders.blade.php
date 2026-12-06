@extends('admin.layout')

@section('page_title', 'Manage Orders')

@section('admin_content')

    <!-- Order Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        @php
            $tabs = [
                'all' => 'Semua',
                'unpaid' => 'Belum Bayar',
                'to_ship' => 'Perlu Dikirim',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled_returned' => 'Pembatalan Pengembalian',
                'failed_delivery' => 'Pengiriman Gagal'
            ];
            $currentTab = $tab ?? 'all';
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.orders', ['tab' => $key]) }}" 
               class="px-4 py-2 rounded-md text-sm font-semibold transition-colors {{ $currentTab == $key ? 'bg-stone-900 text-white shadow-md' : 'bg-white text-stone-600 border border-cream-200 hover:bg-cream-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm" x-data="{ detailsModalOpen: false, selectedOrder: { items: [] } }">
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cream-100 text-sm text-left">
                <thead>
                    <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                        <th class="pb-3">Invoice & Resi</th>
                        <th class="pb-3">Customer Details</th>
                        <th class="pb-3">Payment Method</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status Configuration</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="py-4">
                                <div class="font-bold text-stone-900">#NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                @if($order->tracking_number)
                                    <div class="text-xs text-stone-600 mt-1">Resi: <span class="font-semibold">{{ $order->tracking_number }}</span></div>
                                    <a href="{{ route('admin.orders.print_label', $order->id) }}" target="_blank" class="inline-block mt-2 text-[10px] font-bold uppercase tracking-wider text-terracotta-600 bg-terracotta-50 hover:bg-terracotta-100 px-2 py-1 rounded">Cetak Label</a>
                                @else
                                    <form action="{{ route('admin.orders.generate_resi', $order->id) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold uppercase tracking-wider text-stone-600 bg-stone-100 hover:bg-stone-200 px-2 py-1 rounded border border-stone-200">Buat Resi</button>
                                    </form>
                                @endif
                            </td>
                            
                            <!-- Customer details -->
                            <td class="py-4">
                                <div class="font-semibold text-stone-900">{{ $order->customer_name }}</div>
                                <div class="text-xs text-stone-500">{{ $order->customer_phone }} | {{ $order->customer_email }}</div>
                            </td>

                            <!-- Payment details -->
                            <td class="py-4">
                                <span class="font-medium text-stone-700">{{ $order->payment_method }}</span>
                            </td>

                            <!-- Total payment -->
                            <td class="py-4 font-semibold text-stone-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>

                            <!-- Status forms -->
                            <td class="py-4">
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    <!-- Order status -->
                                    <select name="status" onchange="this.form.submit()" class="rounded border-cream-300 bg-stone-50 px-2 py-1 text-xs focus:ring-terracotta-500">
                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid (Perlu Dikirim)</option>
                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        <option value="returned" {{ $order->status === 'returned' ? 'selected' : '' }}>Returned</option>
                                        <option value="failed" {{ $order->status === 'failed' ? 'selected' : '' }}>Failed</option>
                                    </select>

                                    <!-- Payment status -->
                                    <select name="payment_status" onchange="this.form.submit()" class="rounded border-cream-300 bg-stone-50 px-2 py-1 text-xs focus:ring-terracotta-500">
                                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Unpaid</option>
                                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                </form>
                            </td>

                            <!-- Action button to see items -->
                            <td class="py-4 text-right">
                                <button @click="selectedOrder = {
                                    id: {{ $order->id }},
                                    name: '{{ addslashes($order->customer_name) }}',
                                    email: '{{ addslashes($order->customer_email) }}',
                                    phone: '{{ addslashes($order->customer_phone) }}',
                                    address: '{{ addslashes(str_replace([chr(10), chr(13)], " ", $order->shipping_address)) }}',
                                    total: 'Rp {{ number_format($order->total_amount, 0, ",", ".") }}',
                                    notes: '{{ addslashes($order->notes) }}',
                                    items: [
                                        @foreach($order->items as $item)
                                            {
                                                name: '{{ addslashes($item->product->name) }}',
                                                qty: {{ $item->quantity }},
                                                price: 'Rp {{ number_format($item->price, 0, ',', '.') }}',
                                                total: 'Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}'
                                            },
                                        @endforeach
                                    ]
                                }; detailsModalOpen = true" class="text-xs font-semibold text-stone-900 bg-stone-100 hover:bg-stone-250 px-3 py-1.5 rounded">
                                    View Items
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-stone-500">No customer orders recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>

        <!-- DETAILS MODAL -->
        <div x-show="detailsModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm" style="display: none;">
            <div @click.away="detailsModalOpen = false" class="bg-white rounded-2xl border border-cream-200 shadow-xl max-w-lg w-full p-8 max-h-[90vh] overflow-y-auto">
                <h3 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">
                    Order Details <span class="font-sans text-sm font-bold text-stone-500" x-text="'#NORA-' + String(selectedOrder.id).padStart(5, '0')"></span>
                </h3>
                
                <div class="space-y-6">
                    
                    <!-- Customer destination details -->
                    <div>
                        <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase">Shipping Info</span>
                        <div class="mt-2 text-sm text-stone-900 font-sans">
                            <span class="font-bold" x-text="selectedOrder.name"></span><br>
                            <span x-text="selectedOrder.phone + ' | ' + selectedOrder.email"></span><br>
                            <span class="text-stone-600 block mt-1" x-text="selectedOrder.address"></span>
                        </div>
                    </div>

                    <!-- Notes -->
                    <template x-if="selectedOrder.notes">
                        <div>
                            <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase">Order Notes</span>
                            <p class="mt-1 text-sm text-stone-600 font-sans" x-text="selectedOrder.notes"></p>
                        </div>
                    </template>

                    <!-- Items List -->
                    <div>
                        <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase border-b border-cream-150 pb-1 mb-2">Items</span>
                        <div class="divide-y divide-cream-100 max-h-[200px] overflow-y-auto pr-1">
                            <template x-for="item in selectedOrder.items">
                                <div class="flex justify-between py-2 text-sm">
                                    <div>
                                        <span class="font-medium text-stone-900" x-text="item.name"></span>
                                        <span class="text-stone-500 text-xs ml-1" x-text="'x' + item.qty"></span>
                                    </div>
                                    <span class="font-semibold text-stone-900" x-text="item.total"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Grand Total -->
                    <div class="flex justify-between items-center border-t border-cream-200 pt-4">
                        <span class="text-sm font-bold text-stone-700">Grand Total:</span>
                        <span class="text-lg font-bold text-terracotta-500" x-text="selectedOrder.total"></span>
                    </div>

                    <!-- Close button -->
                    <div class="flex justify-end pt-4 border-t border-cream-200">
                        <button type="button" @click="detailsModalOpen = false" class="rounded-md bg-stone-900 text-white px-6 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-stone-850">Close</button>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
