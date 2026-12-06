@extends('admin.layout')

@section('page_title', 'Manage Products')

@section('admin_content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <!-- Add Product Trigger (AlpineJS based popup) -->
    <div x-data="{ addModalOpen: false, editModalOpen: false, currentProduct: {} }" class="space-y-6">
        
        <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-sm text-stone-500 font-medium">Keep your premium collections up-to-date</span>
            <button @click="addModalOpen = true" class="rounded-full bg-stone-900 hover:bg-stone-850 text-white px-6 py-2.5 text-xs font-bold uppercase tracking-widest transition-colors flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Product
            </button>
        </div>

        <!-- Category Tabs -->
        <div class="flex flex-wrap gap-2">
            @foreach($categories as $category)
                <a href="{{ route('admin.products', ['category_id' => $category->id]) }}" 
                   class="inline-block px-4 py-2 rounded-md text-sm font-semibold {{ $selectedCategoryId == $category->id ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 border border-cream-200 hover:bg-stone-50' }}">
                    {{ $category->parent_id ? $category->parent->name . ' > ' . $category->name : $category->name }}
                </a>
            @endforeach
        </div>

        @if($products)
        <!-- Products Table -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-cream-100 text-sm text-left">
                    <thead>
                        <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                            <th class="pb-3">Image</th>
                            <th class="pb-3">Name</th>
                            <th class="pb-3">Category</th>
                            <th class="pb-3">Price</th>
                            <th class="pb-3">Stock</th>
                            <th class="pb-3">Sold</th>
                            <th class="pb-3">Featured</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse($products as $product)
                            <tr>
                                <td class="py-4">
                                    <div class="h-14 w-11 overflow-hidden rounded bg-cream-100 border border-cream-200/50">
                                        <img src="{{ asset($product->image) }}" alt="" class="h-full w-full object-cover">
                                    </div>
                                </td>
                                <td class="py-4 font-bold text-stone-900">{{ $product->name }}</td>
                                <td class="py-4 font-medium text-stone-600">{{ $product->category->name }}</td>
                                <td class="py-4 font-semibold text-stone-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="py-4 font-semibold text-stone-900">
                                    <form action="{{ route('admin.products.toggle_stock', $product->id) }}" method="POST">
                                        @csrf
                                        @if($product->stock > 0)
                                            <button type="submit" class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-200 hover:bg-emerald-100" title="Click to set out of stock">
                                                {{ $product->stock }} (In Stock)
                                            </button>
                                        @else
                                            <button type="submit" class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-800 border border-rose-200 hover:bg-rose-100" title="Click to restock (100)">
                                                {{ $product->stock }} (Out of Stock)
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td class="py-4 font-semibold text-stone-900">{{ $product->sold_count }}</td>
                                <td class="py-4">
                                    @if($product->is_featured)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-200">Yes</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-stone-50 px-2 py-0.5 text-xs font-medium text-stone-500 border border-stone-200">No</span>
                                    @endif
                                </td>
                                <td class="py-4 text-right space-x-2">

                                    <button @click="currentProduct = {
                                        id: {{ $product->id }},
                                        name: {{ json_encode($product->name) }},
                                        category_id: {{ $product->category_id }},
                                        price: {{ $product->price }},
                                        sale_price: {{ $product->sale_price ?? 'null' }},
                                        stock: {{ $product->stock }},
                                        sold_count: {{ $product->sold_count }},
                                        description: {{ json_encode($product->description) }},
                                        is_featured: {{ $product->is_featured ? 'true' : 'false' }},
                                        created_at: {{ json_encode($product->created_at->toISOString()) }},
                                        colors: {{ json_encode(array_map(function($c) { $c['sizes'] = $c['sizes'] ? implode(', ', $c['sizes']) : ''; return $c; }, $product->colors->toArray())) }},
                                        addImages: [],
                                        existingImages: {{ json_encode($product->images->toArray()) }},
                                        deleteImages: [],
                                        size_guide_image: {{ json_encode($product->size_guide_image) }}
                                    }; editModalOpen = true" class="text-xs font-semibold text-blue-600 hover:text-blue-900">Edit</button>

                                    <!-- Delete Trigger -->
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-stone-500">No products configured. Add your first product above!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6">
                {{ $products->appends(['category_id' => $selectedCategoryId])->links() }}
            </div>
        </div>
        @else
        <!-- No Category Selected Placeholder -->
        <div class="bg-white p-12 rounded-2xl border border-cream-200 shadow-sm text-center">
            <svg class="mx-auto h-12 w-12 text-cream-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <h3 class="text-lg font-bold text-stone-900">Pilih Kategori</h3>
            <p class="mt-2 text-sm text-stone-500">Silakan pilih salah satu kategori di atas untuk melihat dan mengelola daftar produk.</p>
        </div>
        @endif

        <!-- ADD MODAL -->
        <div x-show="addModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm" style="display: none;">
            <div @click.away="if(document.getElementById('cropper-modal').classList.contains('hidden')) addModalOpen = false" class="bg-white rounded-2xl border border-cream-200 shadow-xl max-w-lg w-full p-8 max-h-[90vh] overflow-y-auto">
                <h3 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Add New Product</h3>
                
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Product Name</label>
                        <input type="text" name="name" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Category</label>
                            <select name="category_id" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->parent_id ? $cat->parent->name . ' > ' . $cat->name : $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="is_featured" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Featured (New Arrival)</label>
                            <select name="is_featured" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label for="price" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Price (IDR)</label>
                            <input type="number" name="price" step="0.01" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="sale_price" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Sale Price (Opsional)</label>
                            <input type="number" name="sale_price" step="0.01" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="stock" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Stock</label>
                            <input type="number" name="stock" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="sold_count" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Terjual</label>
                            <input type="number" name="sold_count" value="0" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                    </div>



                    <div>
                        <label for="description" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Description</label>
                        <textarea name="description" rows="3" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500"></textarea>
                    </div>

                    <div>
                        <label for="image_upload" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Main Product Image (JPEG, PNG, WEBP)</label>
                        <input type="file" name="image_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                    </div>

                    <div>
                        <label for="size_guide_upload" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Size Guide Image (Optional)</label>
                        <input type="file" name="size_guide_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                    </div>

                    <div x-data="{ addImages: [] }" class="space-y-3">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Additional Images (Max 8)</label>
                            <button type="button" x-show="addImages.length < 8" @click="addImages.push({ id: Date.now() })" class="text-xs font-semibold text-emerald-600 hover:text-emerald-900">+ Add Photo</button>
                        </div>
                        <template x-for="(img, index) in addImages" :key="img.id">
                            <div class="flex items-center gap-3">
                                <input type="file" name="additional_images[]" accept="image/*" required class="flex-1 text-sm text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                                <button type="button" @click="addImages.splice(index, 1)" class="text-rose-500 hover:text-rose-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Add Colors Section -->
                    <div x-data="{ colors: [] }" class="space-y-3 pt-4 border-t border-cream-200">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Product Colors</label>
                            <button type="button" @click="colors.push({ id: Date.now(), name: '', hex: '#000000', stock: 0 })" class="text-xs font-semibold text-emerald-600 hover:text-emerald-900">+ Add Color</button>
                        </div>
                        <template x-for="(color, index) in colors" :key="color.id">
                            <div class="grid grid-cols-12 gap-3 items-start border border-cream-200 p-3 rounded-md bg-cream-50/50">
                                <div class="col-span-2">
                                    <input type="text" :name="`colors[${index}][name]`" x-model="color.name" placeholder="Color Name" required class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-2">
                                    <input type="color" :name="`colors[${index}][hex]`" x-model="color.hex" required class="w-full h-9 rounded-md border border-cream-300 px-1 py-1 cursor-pointer">
                                </div>
                                <div class="col-span-2">
                                    <input type="number" :name="`colors[${index}][stock]`" x-model="color.stock" placeholder="Stock" required class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-2">
                                    <input type="text" :name="`colors[${index}][sizes]`" placeholder="Sizes (e.g. S, M, L)" class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-3">
                                    <input type="file" :name="`colors[${index}][image]`" required class="w-full text-sm text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                                </div>
                                <div class="col-span-1 text-right">
                                    <button type="button" @click="colors.splice(index, 1)" class="text-rose-500 hover:text-rose-700 mt-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-cream-200">
                        <button type="button" @click="addModalOpen = false" class="rounded-md border border-stone-300 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-stone-700 hover:bg-stone-50">Cancel</button>
                        <button type="submit" class="rounded-md bg-stone-900 text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-stone-850">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm" style="display: none;">
            <div @click.away="if(document.getElementById('cropper-modal').classList.contains('hidden')) editModalOpen = false" class="bg-white rounded-2xl border border-cream-200 shadow-xl max-w-lg w-full p-8 max-h-[90vh] overflow-y-auto">
                <h3 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Edit Product</h3>
                
                <form :action="'{{ route('admin.products.update', 'PLACEHOLDER') }}'.replace('PLACEHOLDER', currentProduct.id)" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Product Name</label>
                        <input type="text" name="name" :value="currentProduct.name" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Category</label>
                            <select name="category_id" x-model="currentProduct.category_id" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->parent_id ? $cat->parent->name . ' > ' . $cat->name : $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="is_featured" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Featured (New Arrival)</label>
                            <select name="is_featured" x-model="currentProduct.is_featured" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                <option :value="false">No</option>
                                <option :value="true">Yes</option>
                            </select>
                        </div>
                        <div>
                            <label for="created_at" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Tanggal Urutan (Sort Date)</label>
                            <input type="datetime-local" name="created_at" :value="currentProduct.created_at ? currentProduct.created_at.slice(0, 16) : ''" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500" title="Ubah tanggal ini untuk memanipulasi urutan Newest / Oldest di toko">
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label for="price" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Price (IDR)</label>
                            <input type="number" name="price" step="0.01" :value="currentProduct.price" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="sale_price" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Sale Price (Opsional)</label>
                            <input type="number" name="sale_price" step="0.01" :value="currentProduct.sale_price" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="stock" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Stock</label>
                            <input type="number" name="stock" :value="currentProduct.stock" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                        <div>
                            <label for="sold_count" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Terjual</label>
                            <input type="number" name="sold_count" :value="currentProduct.sold_count" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                        </div>
                    </div>



                    <div>
                        <label for="description" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Description</label>
                        <textarea name="description" rows="3" x-text="currentProduct.description" class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500"></textarea>
                    </div>

                    <div>
                        <label for="image_upload" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Main Product Image (Leave blank to keep existing)</label>
                        <input type="file" name="image_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                    </div>

                    <div>
                        <label for="size_guide_upload" class="block text-xs font-bold tracking-wider uppercase text-stone-700">Size Guide Image (Leave blank to keep existing)</label>
                        <div class="flex items-center gap-4">
                            <input type="file" name="size_guide_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                            <template x-if="currentProduct.size_guide_image">
                                <a :href="`/${currentProduct.size_guide_image}`" target="_blank" class="text-xs text-blue-600 hover:underline shrink-0">View Current Size Guide</a>
                            </template>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Additional Images (Max 8 total)</label>
                            <button type="button" x-show="(currentProduct.existingImages.length + currentProduct.addImages.length) < 8" @click="currentProduct.addImages.push({ id: Date.now() })" class="text-xs font-semibold text-emerald-600 hover:text-emerald-900">+ Add Photo</button>
                        </div>
                        
                        <!-- Existing Images -->
                        <div x-show="currentProduct.existingImages.length > 0" class="grid grid-cols-4 sm:grid-cols-6 gap-4 mt-2">
                            <template x-for="(img, index) in currentProduct.existingImages" :key="img.id">
                                <div class="relative group aspect-square rounded-md overflow-hidden border border-cream-200">
                                    <img :src="`/${img.image_url}`" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-stone-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                        <button type="button" x-show="index > 0" @click="
                                            let temp = currentProduct.existingImages[index];
                                            currentProduct.existingImages[index] = currentProduct.existingImages[index - 1];
                                            currentProduct.existingImages[index - 1] = temp;
                                        " class="text-white hover:text-emerald-400" title="Move Left">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <button type="button" @click="
                                            currentProduct.deleteImages.push(img.id);
                                            currentProduct.existingImages.splice(index, 1);
                                        " class="text-white hover:text-rose-400" title="Delete">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                        <button type="button" x-show="index < currentProduct.existingImages.length - 1" @click="
                                            let temp = currentProduct.existingImages[index];
                                            currentProduct.existingImages[index] = currentProduct.existingImages[index + 1];
                                            currentProduct.existingImages[index + 1] = temp;
                                        " class="text-white hover:text-emerald-400" title="Move Right">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                    </div>
                                    <input type="hidden" :name="`existing_images_order[${img.id}]`" :value="index">
                                </div>
                            </template>
                        </div>

                        <!-- Hidden Inputs for Deleted Images -->
                        <template x-for="deletedId in currentProduct.deleteImages" :key="deletedId">
                            <input type="hidden" name="delete_images[]" :value="deletedId">
                        </template>

                        <!-- New Images Inputs -->
                        <template x-for="(img, index) in currentProduct.addImages" :key="img.id">
                            <div class="flex items-center gap-3">
                                <input type="file" name="additional_images[]" accept="image/*" required class="flex-1 text-sm text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                                <button type="button" @click="currentProduct.addImages.splice(index, 1)" class="text-rose-500 hover:text-rose-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Edit Colors Section -->
                    <div class="space-y-3 pt-4 border-t border-cream-200">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Product Colors</label>
                            <button type="button" @click="currentProduct.colors.push({ id: '', name: '', color_hex: '#000000', tempId: Date.now(), stock: 0 })" class="text-xs font-semibold text-emerald-600 hover:text-emerald-900">+ Add Color</button>
                        </div>
                        <template x-for="(color, index) in currentProduct.colors" :key="color.id || color.tempId">
                            <div class="grid grid-cols-12 gap-3 items-start border border-cream-200 p-3 rounded-md bg-cream-50/50">
                                <input type="hidden" :name="`colors[${index}][id]`" :value="color.id">
                                <div class="col-span-2">
                                    <input type="text" :name="`colors[${index}][name]`" x-model="color.name" placeholder="Color Name" required class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-2">
                                    <input type="color" :name="`colors[${index}][hex]`" x-model="color.color_hex" required class="w-full h-9 rounded-md border border-cream-300 px-1 py-1 cursor-pointer">
                                </div>
                                <div class="col-span-2">
                                    <input type="number" :name="`colors[${index}][stock]`" x-model="color.stock" placeholder="Stock" required class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-2">
                                    <input type="text" :name="`colors[${index}][sizes]`" x-model="color.sizes" placeholder="Sizes (e.g. S, M, L)" class="w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                                </div>
                                <div class="col-span-3">
                                    <input type="file" :name="`colors[${index}][image]`" :required="!color.id" class="w-full text-sm text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                                    <template x-if="color.image">
                                        <div class="mt-1 text-xs text-stone-500 flex items-center">
                                            <span class="truncate max-w-[150px]" x-text="color.image.split('/').pop()"></span>
                                        </div>
                                    </template>
                                </div>
                                <div class="col-span-1 text-right">
                                    <button type="button" @click="currentProduct.colors.splice(index, 1)" class="text-rose-500 hover:text-rose-700 mt-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-cream-200">
                        <button type="button" @click="editModalOpen = false" class="rounded-md border border-stone-300 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-stone-700 hover:bg-stone-50">Cancel</button>
                        <button type="submit" class="rounded-md bg-stone-900 text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-stone-850">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- CROPPER MODAL -->
    <div id="cropper-modal" class="fixed inset-0 hidden items-center justify-center p-4 bg-stone-900/80 backdrop-blur-sm" style="z-index: 9999;">
        <div class="bg-white rounded-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="font-bold text-stone-900">Crop Image (1:1 Square)</h3>
                <button type="button" id="cropper-cancel" class="text-stone-500 font-bold text-xl">&times;</button>
            </div>
            <div class="flex-1 overflow-hidden p-4 bg-stone-100 flex items-center justify-center min-h-[300px] max-h-[60vh]">
                <img id="cropper-image" src="" class="max-w-full max-h-full block">
            </div>
            <div class="p-4 border-t flex justify-end gap-3">
                <button type="button" id="cropper-cancel-btn" class="px-4 py-2 border rounded-md text-sm font-semibold">Cancel</button>
                <button type="button" id="cropper-save-btn" class="px-4 py-2 bg-stone-900 text-white rounded-md text-sm font-semibold">Save Crop</button>
            </div>
        </div>
    </div>

    <script>
        let cropper = null;
        let currentFileInput = null;
        let originalFile = null;

        document.addEventListener('change', function(e) {
            if ((e.target.name === 'image_upload' || e.target.name === 'additional_images[]') && e.target.type === 'file' && e.target.files.length > 0) {
                const file = e.target.files[0];
                if (!file.type.startsWith('image/')) return;
                
                currentFileInput = e.target;
                originalFile = file;
                
                const reader = new FileReader();
                reader.onload = (ev) => {
                    document.getElementById('cropper-image').src = ev.target.result;
                    document.getElementById('cropper-modal').classList.remove('hidden');
                    document.getElementById('cropper-modal').classList.add('flex');
                    
                    if (cropper) cropper.destroy();
                    // Need a small timeout to let the modal display before initializing cropper
                    setTimeout(() => {
                        cropper = new Cropper(document.getElementById('cropper-image'), {
                            aspectRatio: 1 / 1,
                            viewMode: 1,
                            autoCropArea: 1,
                        });
                    }, 100);
                };
                reader.readAsDataURL(file);
            }
        });

        function closeCropper() {
            document.getElementById('cropper-modal').classList.add('hidden');
            document.getElementById('cropper-modal').classList.remove('flex');
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        document.getElementById('cropper-cancel').onclick = () => {
            currentFileInput.value = '';
            closeCropper();
        };
        document.getElementById('cropper-cancel-btn').onclick = () => {
            currentFileInput.value = '';
            closeCropper();
        };

        document.getElementById('cropper-save-btn').onclick = () => {
            if (!cropper || !currentFileInput) return;
            
            const btn = document.getElementById('cropper-save-btn');
            btn.innerHTML = 'Saving...';
            btn.disabled = true;

            cropper.getCroppedCanvas({
                width: 1080,
                height: 1080,
                fillColor: '#fff',
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            }).toBlob((blob) => {
                const fileName = originalFile.name.replace(/\.[^/.]+$/, "") + "_cropped.jpg";
                const croppedFile = new File([blob], fileName, { type: 'image/jpeg', lastModified: new Date().getTime() });
                
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                currentFileInput.files = dataTransfer.files;
                
                btn.innerHTML = 'Save Crop';
                btn.disabled = false;
                closeCropper();
            }, 'image/jpeg', 0.9);
        };
    </script>
@endsection
