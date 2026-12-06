@extends('admin.layout')

@section('page_title', 'Sales Report')

@section('admin_content')
<div class="px-8 py-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-serif-elegant text-stone-900">Laporan Pendapatan</h1>
            <p class="text-stone-500 text-sm mt-1">Rincian pendapatan per produk berdasarkan rentang waktu.</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-cream-200 p-6 mb-8">
        <form action="{{ route('admin.reports.sales') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 w-full">
                <label for="start_date" class="block text-xs font-bold text-stone-700 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="w-full rounded-md border-cream-300 bg-stone-50 px-4 py-2 text-sm text-stone-900 focus:border-terracotta-500 focus:ring-1 focus:ring-terracotta-500">
            </div>
            <div class="flex-1 w-full">
                <label for="end_date" class="block text-xs font-bold text-stone-700 uppercase tracking-widest mb-2">Tanggal Akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="w-full rounded-md border-cream-300 bg-stone-50 px-4 py-2 text-sm text-stone-900 focus:border-terracotta-500 focus:ring-1 focus:ring-terracotta-500">
            </div>
            <div class="flex gap-3 mt-4 md:mt-0 w-full md:w-auto">
                <button type="submit" class="flex-1 md:flex-none rounded-lg bg-stone-900 px-6 py-2 text-sm font-semibold text-white hover:bg-stone-800 transition-colors">
                    Filter
                </button>
                <button type="submit" name="export" value="csv" class="flex-1 md:flex-none rounded-lg bg-emerald-600 px-6 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export CSV
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-cream-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cream-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-stone-500 uppercase tracking-widest">
                            Nama Produk
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-stone-500 uppercase tracking-widest text-center">
                            Total Terjual
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-stone-500 uppercase tracking-widest text-right">
                            Total Pendapatan
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-cream-100">
                    @php
                        $grandTotalQuantity = 0;
                        $grandTotalRevenue = 0;
                    @endphp
                    @forelse($reportData as $row)
                        @php
                            $grandTotalQuantity += $row->total_quantity;
                            $grandTotalRevenue += $row->total_revenue;
                        @endphp
                        <tr class="hover:bg-stone-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-stone-900">
                                {{ $row->product_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-cream-100 text-stone-800">
                                    {{ $row->total_quantity }} pcs
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-stone-900 text-right">
                                Rp {{ number_format($row->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-stone-500">
                                <p class="text-sm">Tidak ada data penjualan pada rentang waktu ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($reportData) > 0)
                <tfoot class="bg-stone-50 border-t border-cream-200">
                    <tr>
                        <th scope="row" class="px-6 py-4 text-sm font-bold text-stone-900 text-right uppercase tracking-wider">
                            Total Keseluruhan
                        </th>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-stone-900 text-center">
                            {{ $grandTotalQuantity }} pcs
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-terracotta-600 text-right text-lg">
                            Rp {{ number_format($grandTotalRevenue, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
