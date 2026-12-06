@extends('admin.layout')

@section('page_title', 'Manage Lookbooks')

@section('admin_content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-cream-200">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-serif-elegant text-xl font-semibold text-stone-900">Lookbook Collections</h3>
        <button x-data @click="$dispatch('open-modal')" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 transition-colors">
            Add New Lookbook
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-cream-200 text-sm text-left">
            <thead>
                <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                    <th class="pb-3 px-4 w-20">Image</th>
                    <th class="pb-3 px-4">Name</th>
                    <th class="pb-3 px-4">Description</th>
                    <th class="pb-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($lookbooks as $lookbook)
                    <tr class="hover:bg-stone-50/50">
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($lookbook->image_url)
                                <img src="{{ asset($lookbook->image_url) }}" alt="{{ $lookbook->name }}" class="h-12 w-12 object-cover rounded bg-cream-100">
                            @else
                                <div class="h-12 w-12 rounded bg-cream-100 flex items-center justify-center text-xs text-stone-400">No Img</div>
                            @endif
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap font-medium text-stone-900">
                            {{ $lookbook->name }}
                        </td>
                        <td class="py-4 px-4 text-stone-500 truncate max-w-xs">
                            {{ Str::limit($lookbook->description, 50) }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-right font-medium flex justify-end items-center space-x-3">
                            <!-- Move Up -->
                            <form action="{{ route('admin.lookbooks.move-up', $lookbook->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Up">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            </form>
                            
                            <!-- Move Down -->
                            <form action="{{ route('admin.lookbooks.move-down', $lookbook->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Down">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </form>

                            <button @click="$dispatch('edit-modal-{{ $lookbook->id }}')" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                            <form action="{{ route('admin.lookbooks.delete', $lookbook->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this lookbook?');">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-stone-500">No lookbooks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Create Modal -->
<div x-data="{ open: false }" @open-modal.window="open = true" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-stone-900/75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
                <form action="{{ route('admin.lookbooks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-6" id="modal-title">Add New Lookbook</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Lookbook Name</label>
                                <input type="text" name="name" required class="block w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:border-terracotta-500 focus:outline-none focus:ring-1 focus:ring-terracotta-500" placeholder="e.g. Alena Pouch">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Description</label>
                                <textarea name="description" rows="2" class="block w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:border-terracotta-500 focus:outline-none focus:ring-1 focus:ring-terracotta-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Image</label>
                                <input type="file" name="image_upload" accept="image/*" class="block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-cream-100 file:text-terracotta-700 hover:file:bg-cream-200 cursor-pointer border border-cream-300 rounded-md">
                            </div>
                        </div>
                    </div>
                    <div class="bg-cream-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-stone-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 sm:ml-3 sm:w-auto">Save Lookbook</button>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-stone-900 shadow-sm ring-1 ring-inset ring-cream-300 hover:bg-cream-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($lookbooks as $lookbook)
<div x-data="{ open: false }" @edit-modal-{{ $lookbook->id }}.window="open = true" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-stone-900/75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
                <form action="{{ route('admin.lookbooks.update', $lookbook->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-6" id="modal-title">Edit Lookbook: {{ $lookbook->name }}</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Lookbook Name</label>
                                <input type="text" name="name" value="{{ $lookbook->name }}" required class="block w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:border-terracotta-500 focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Description</label>
                                <textarea name="description" rows="2" class="block w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:border-terracotta-500 focus:outline-none focus:ring-1 focus:ring-terracotta-500">{{ $lookbook->description }}</textarea>
                            </div>
                            
                            @if($lookbook->image_url)
                                <div class="mb-4">
                                    <label class="block text-xs font-semibold text-stone-500 tracking-widest uppercase mb-2">Current Image</label>
                                    <img src="{{ asset($lookbook->image_url) }}" alt="Lookbook Image" class="w-32 h-auto rounded-md shadow-sm border border-cream-200">
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-stone-700 mb-1">Update Image (Optional)</label>
                                <input type="file" name="image_upload" accept="image/*" class="block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-cream-100 file:text-terracotta-700 hover:file:bg-cream-200 cursor-pointer border border-cream-300 rounded-md">
                            </div>
                        </div>
                    </div>
                    <div class="bg-cream-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-stone-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 sm:ml-3 sm:w-auto">Update Lookbook</button>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-stone-900 shadow-sm ring-1 ring-inset ring-cream-300 hover:bg-cream-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
