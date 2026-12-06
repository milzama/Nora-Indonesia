@extends('admin.layout')

@section('page_title', 'Manage Categories')

@section('admin_content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-cream-200">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-serif-elegant text-xl font-semibold text-stone-900">Categories</h3>
        <button x-data @click="$dispatch('open-modal')" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-terracotta-500 transition-colors">
            Add New Category
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-cream-200 text-sm text-left">
            <thead>
                <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                    <th class="pb-3 px-4">Name</th>
                    <th class="pb-3 px-4">Slug</th>
                    <th class="pb-3 px-4">Products Count</th>
                    <th class="pb-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-stone-50/50">
                        <td class="py-4 px-4 whitespace-nowrap font-medium text-stone-900 flex items-center">
                            @if($category->image_url)
                                <img src="{{ asset($category->image_url) }}" alt="{{ $category->name }}" class="w-10 h-10 rounded-full object-cover mr-3 border border-cream-200">
                            @else
                                <div class="w-10 h-10 rounded-full bg-cream-100 mr-3 flex items-center justify-center text-stone-400 border border-cream-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div>
                                {{ $category->name }}
                                @if($category->parent)
                                    <span class="ml-2 inline-flex items-center rounded-md bg-stone-100 px-2 py-1 text-xs font-medium text-stone-600 ring-1 ring-inset ring-stone-500/10">{{ $category->parent->name }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-stone-500">
                            {{ $category->slug }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-stone-500">
                            {{ $category->products_count }} products
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap text-right font-medium flex justify-end items-center space-x-3">
                            <!-- Move Up -->
                            <form action="{{ route('admin.categories.move-up', $category->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Up">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            </form>
                            
                            <!-- Move Down -->
                            <form action="{{ route('admin.categories.move-down', $category->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors" title="Move Down">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </form>

                            <button @click="$dispatch('edit-modal-{{ $category->id }}')" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category? \n\nWARNING: This will ALSO delete all products inside this category!');">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-stone-500">No categories found.</td>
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
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-4" id="modal-title">Add New Category</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Category Name</label>
                            <input type="text" name="name" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm" placeholder="e.g. Silk Hijab">
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-stone-700">Parent Category</label>
                            <select name="parent_id" class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                <option value="">None (Top Level)</option>
                                @foreach($categories as $parentCat)
                                    @if($parentCat->parent_id == null)
                                        <option value="{{ $parentCat->id }}">{{ $parentCat->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-stone-700">Category Image (Optional)</label>
                            <input type="hidden" name="cropped_image_base64" id="cropped_image_base64_create">
                            <div class="mb-2">
                                <img id="preview_create" src="" alt="Preview" class="w-16 h-16 rounded-full object-cover border border-cream-200 hidden">
                            </div>
                            <input type="file" accept="image/*" @change="$store.cropperState.open($event, 'cropped_image_base64_create', 'preview_create')" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cream-50 file:text-terracotta-600 hover:file:bg-cream-100">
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
@foreach($categories as $category)
<div x-data="{ open: false }" @edit-modal-{{ $category->id }}.window="open = true" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-stone-900/75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div @click.away="open = false" class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-serif-elegant font-semibold text-stone-900 mb-4" id="modal-title">Edit Category</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-stone-700">Category Name</label>
                            <input type="text" name="name" value="{{ $category->name }}" required class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-stone-700">Parent Category</label>
                            <select name="parent_id" class="mt-1 block w-full rounded-md border-cream-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                <option value="">None (Top Level)</option>
                                @foreach($categories as $parentCat)
                                    @if($parentCat->parent_id == null && $parentCat->id !== $category->id)
                                        <option value="{{ $parentCat->id }}" {{ $category->parent_id == $parentCat->id ? 'selected' : '' }}>{{ $parentCat->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-stone-700">Category Image</label>
                            <input type="hidden" name="cropped_image_base64" id="cropped_image_base64_edit_{{ $category->id }}">
                            <div class="mb-2">
                                <img id="preview_edit_{{ $category->id }}" src="{{ $category->image_url ? asset($category->image_url) : '' }}" alt="{{ $category->name }}" class="w-16 h-16 rounded-full object-cover border border-cream-200 {{ $category->image_url ? '' : 'hidden' }}">
                            </div>
                            <input type="file" accept="image/*" @change="$store.cropperState.open($event, 'cropped_image_base64_edit_{{ $category->id }}', 'preview_edit_{{ $category->id }}')" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cream-50 file:text-terracotta-600 hover:file:bg-cream-100">
                            <p class="mt-1 text-xs text-stone-500">Leave empty to keep current image.</p>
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

<!-- Global Cropper Modal -->
<div x-data x-show="$store.cropperState.isOpen" style="display: none; z-index: 9999;" class="relative" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-stone-900/80 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-stone-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-stone-800">
                <div class="px-6 pb-6 pt-6">
                    <h3 class="text-lg font-serif-elegant font-semibold text-white mb-4 text-center tracking-wide" id="modal-title">Move and scale</h3>
                    <div class="w-full aspect-square bg-black relative rounded-xl overflow-hidden shadow-inner">
                        <img id="cropper-image" :src="$store.cropperState.imageSrc" class="max-w-full block">
                    </div>
                </div>
                <div class="bg-stone-900/50 px-6 py-4 flex justify-between border-t border-stone-800">
                    <button type="button" @click="$store.cropperState.closeCropper()" class="text-sm font-semibold text-stone-400 hover:text-white transition-colors">Cancel</button>
                    <button type="button" @click="$store.cropperState.saveCrop()" class="text-sm font-semibold text-terracotta-500 hover:text-terracotta-400 transition-colors">Choose</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('head')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<style>
    .cropper-view-box, .cropper-face { border-radius: 50%; }
    .cropper-modal { background-color: rgba(0, 0, 0, 0.8); }
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('cropperState', {
            isOpen: false,
            cropper: null,
            imageSrc: '',
            targetInputId: null,
            targetPreviewId: null,

            open(event, inputId, previewId) {
                const file = event.target.files[0];
                if (!file) return;

                this.targetInputId = inputId;
                this.targetPreviewId = previewId;
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.imageSrc = e.target.result;
                    this.isOpen = true;
                    
                    setTimeout(() => {
                        const imageElement = document.getElementById('cropper-image');
                        if (this.cropper) {
                            this.cropper.destroy();
                        }
                        this.cropper = new Cropper(imageElement, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 1,
                            cropBoxMovable: false,
                            cropBoxResizable: false,
                            guides: false,
                            center: false,
                            highlight: false,
                            background: false
                        });
                    }, 100);
                };
                reader.readAsDataURL(file);
                event.target.value = '';
            },

            saveCrop() {
                if (!this.cropper) return;
                
                const canvas = this.cropper.getCroppedCanvas({
                    width: 500,
                    height: 500,
                    imageSmoothingQuality: 'high'
                });
                
                const base64 = canvas.toDataURL('image/jpeg', 0.9);
                
                const targetInput = document.getElementById(this.targetInputId);
                if (targetInput) {
                    targetInput.value = base64;
                    
                    const previewImg = document.getElementById(this.targetPreviewId);
                    if (previewImg) {
                        previewImg.src = base64;
                        previewImg.classList.remove('hidden');
                    }

                    // Auto-submit the form
                    const form = targetInput.closest('form');
                    if (form) {
                        form.submit();
                    }
                }
                
                this.closeCropper();
            },

            closeCropper() {
                this.isOpen = false;
                if (this.cropper) {
                    this.cropper.destroy();
                    this.cropper = null;
                }
                this.imageSrc = '';
            }
        });
    });
</script>
@endsection
