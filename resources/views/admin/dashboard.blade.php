@extends('admin.layout')

@section('page_title', 'Overview')

@section('admin_content')

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-10">
        
        <!-- Total Sales Card -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase">Total Sales (Paid)</span>
                <span class="block text-2xl font-bold text-stone-900 mt-2">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
            </div>
            <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase">Total Orders</span>
                <span class="block text-2xl font-bold text-stone-900 mt-2">{{ $totalOrders }}</span>
            </div>
            <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-stone-500 tracking-wider uppercase">Pending Verification</span>
                <span class="block text-2xl font-bold text-stone-900 mt-2">{{ $pendingOrders }}</span>
            </div>
            <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        
        <!-- Recent Orders (Left side table) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <h3 class="font-serif-elegant text-xl font-semibold text-stone-900 mb-6">Recent Orders</h3>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-cream-100 text-sm text-left">
                    <thead>
                        <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                            <th class="pb-3">Invoice</th>
                            <th class="pb-3">Customer</th>
                            <th class="pb-3">Total Amount</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="py-4 font-bold text-stone-900">#NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4">
                                    <div class="font-medium text-stone-900">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-stone-500">{{ $order->customer_phone }}</div>
                                </td>
                                <td class="py-4 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="py-4">
                                    @if($order->status === 'pending')
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-1 text-xs font-medium text-amber-800 border border-amber-250">Pending</span>
                                    @elseif($order->status === 'paid')
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-800 border border-blue-250">Paid</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-800 border border-indigo-250">Shipped</span>
                                    @elseif($order->status === 'completed')
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-800 border border-emerald-250">Completed</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-1 text-xs font-medium text-rose-800 border border-rose-250">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-stone-500">No orders received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory / Low Stock Alert (Right side list) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <h3 class="font-serif-elegant text-xl font-semibold text-stone-900 mb-6 flex items-center justify-between">
                <span>Stock Alerts</span>
                @if($lowStockProducts->count() > 0)
                    <span class="rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold px-2 py-0.5">{{ $lowStockProducts->count() }} Alert(s)</span>
                @endif
            </h3>
            
            <div class="space-y-4">
                @forelse($lowStockProducts as $lowProd)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-rose-50/50 border border-rose-100">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-8 shrink-0 overflow-hidden rounded bg-cream-100">
                                <img src="{{ asset($lowProd->image) }}" alt="" class="h-full w-full object-cover">
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-stone-850 truncate max-w-[120px]">{{ $lowProd->name }}</h4>
                                <span class="text-[10px] text-stone-500 font-medium">Category: {{ $lowProd->category->name }}</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-rose-600 bg-white border border-rose-200 px-2.5 py-1 rounded">Stock: {{ $lowProd->stock }}</span>
                    </div>
                @empty
                    <div class="text-center py-8 text-stone-500 flex flex-col items-center">
                        <svg class="h-12 w-12 text-emerald-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs font-semibold">All products have sufficient stock levels.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

@endsection
