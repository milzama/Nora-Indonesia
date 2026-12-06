@extends('admin.layout')

@section('page_title', 'Hero Slider Management')

@section('admin_content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-serif-elegant font-bold text-stone-900">Hero Slider</h2>
        <p class="text-sm text-stone-500 mt-1">Manage images and videos that appear on the homepage slider.</p>
    </div>
    <div>
        <button @click="$dispatch('open-modal')" class="bg-stone-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-terracotta-500 transition-colors">
            Add New Slide
        </button>
    </div>
</div>

<div class="bg-white shadow-sm border border-cream-200 rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-cream-200 text-sm text-left">
            <thead>
                <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                    <th class="pb-3 px-4 pt-3">Media</th>
                    <th class="pb-3 px-4 pt-3">Type</th>
                    <th class="pb-3 px-4 pt-3">Order</th>
                    <th class="pb-3 px-4 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($slides as $slide)
                    <tr class="hover:bg-stone-50/50">
                        <td class="py-4 px-4 font-medium text-stone-900">
                            <div class="h-16 w-24 bg-cream-100 rounded overflow-hidden">
                                @if($slide->type === 'video')
                                    <video src="{{ asset($slide->media_path) }}" class="h-full w-full object-cover" muted></video>
                                @else
                                    <img src="{{ asset($slide->media_path) }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 text-stone-500 uppercase text-xs tracking-wider font-bold">
                            {{ $slide->type }}
                        </td>
                        <td class="py-4 px-4 text-stone-500">
                            {{ $slide->sort_order }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-right font-medium flex justify-end items-center space-x-3">
                            <!-- Move Up -->
                            <form action="{{ route('admin.hero_slides.move-up', $slide->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Up">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            </form>
                            
                            <!-- Move Down -->
                            <form action="{{ route('admin.hero_slides.move-down', $slide->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Down">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </form>

                            <form action="{{ route('admin.hero_slides.delete', $slide->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this slide?');">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-stone-500">No slides found.</td>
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
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form action="{{ route('admin.hero_slides.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-4" id="modal-title">Add New Slide</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Upload Media (Image or Video)</label>
                            <input type="file" name="media" required accept="image/*,video/*" class="mt-1 block w-full text-sm text-stone-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-cream-50 file:text-stone-700
                                hover:file:bg-cream-100">
                            <p class="mt-1 text-xs text-stone-500">Allowed formats: JPG, PNG, WEBP, MP4, MOV. Max size: 20MB.</p>
                        </div>
                    </div>
                    <div class="bg-cream-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-stone-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 sm:ml-3 sm:w-auto">Upload Slide</button>
                        <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-stone-900 shadow-sm ring-1 ring-inset ring-cream-300 hover:bg-cream-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
