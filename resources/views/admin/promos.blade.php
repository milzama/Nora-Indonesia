@extends('admin.layout')

@section('page_title', 'Manage Promos')

@section('admin_content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-cream-200">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-serif-elegant text-xl font-semibold text-stone-900">Promos</h3>
        <button x-data @click="$dispatch('open-modal')" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 transition-colors">
            Add New Promo
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-cream-200 text-sm text-left">
            <thead>
                <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                    <th class="pb-3 px-4">Code</th>
                    <th class="pb-3 px-4">Type</th>
                    <th class="pb-3 px-4">Value</th>
                    <th class="pb-3 px-4">Status</th>
                    <th class="pb-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($promos as $promo)
                    <tr class="hover:bg-stone-50/50">
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-stone-100 text-stone-800 uppercase tracking-widest">
                                {{ $promo->code }}
                            </span>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-stone-500 capitalize">
                            {{ $promo->type }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap font-medium text-stone-900">
                            @if($promo->type == 'percent')
                                {{ number_format($promo->value, 0) }}%
                            @else
                                Rp {{ number_format($promo->value, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($promo->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Active</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-rose-100 text-rose-800">Inactive</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-right font-medium">
                            <button @click="$dispatch('edit-modal-{{ $promo->id }}')" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <form action="{{ route('admin.promos.delete', $promo->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this promo?');">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-stone-500">No promos found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $promos->links() }}
    </div>
</div>

<!-- Create Modal -->
<div x-data="{ open: false }" @open-modal.window="open = true" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-stone-900/75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form action="{{ route('admin.promos.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-4" id="modal-title">Add New Promo</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Code</label>
                            <input type="text" name="code" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm uppercase" placeholder="e.g. SALE20">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Type</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                <option value="fixed">Fixed Amount (Rp)</option>
                                <option value="percent">Percentage (%)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-stone-700">Value</label>
                            <input type="number" name="value" required min="0" step="0.01" class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                        </div>

                        <div class="flex items-center mt-4">
                            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-cream-300 text-terracotta-600 focus:ring-terracotta-500">
                            <label class="ml-2 block text-sm text-stone-900">Active</label>
                        </div>
                    </div>
                    <div class="bg-cream-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-stone-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 sm:ml-3 sm:w-auto">Save</button>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-stone-900 shadow-sm ring-1 ring-inset ring-cream-300 hover:bg-cream-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($promos as $promo)
<div x-data="{ open: false }" @edit-modal-{{ $promo->id }}.window="open = true" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-stone-900/75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-4" id="modal-title">Edit Promo</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Code</label>
                            <input type="text" name="code" value="{{ $promo->code }}" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm uppercase">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Type</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                <option value="fixed" {{ $promo->type == 'fixed' ? 'selected' : '' }}>Fixed Amount (Rp)</option>
                                <option value="percent" {{ $promo->type == 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-stone-700">Value</label>
                            <input type="number" name="value" value="{{ $promo->value }}" required min="0" step="0.01" class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                        </div>

                        <div class="flex items-center mt-4">
                            <input type="checkbox" name="is_active" value="1" {{ $promo->is_active ? 'checked' : '' }} class="h-4 w-4 rounded border-cream-300 text-terracotta-600 focus:ring-terracotta-500">
                            <label class="ml-2 block text-sm text-stone-900">Active</label>
                        </div>
                    </div>
                    <div class="bg-cream-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-stone-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 sm:ml-3 sm:w-auto">Update</button>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-stone-900 shadow-sm ring-1 ring-inset ring-cream-300 hover:bg-cream-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
