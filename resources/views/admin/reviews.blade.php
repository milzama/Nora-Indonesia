@extends('admin.layout')

@section('page_title', 'Reviews Management')

@section('admin_content')
<div class="mb-6 flex justify-between items-center" x-data="{ addModalOpen: false }">
    <div>
        <h2 class="text-2xl font-serif-elegant font-bold text-stone-900">Product Reviews</h2>
        <p class="text-sm text-stone-500 mt-1">Manage and feature customer reviews on the homepage.</p>
    </div>
    <button @click="addModalOpen = true" class="bg-terracotta-500 hover:bg-terracotta-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
        + Add Review
    </button>

    <!-- Add Review Modal -->
    <div x-show="addModalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="addModalOpen" x-transition.opacity class="fixed inset-0 transition-opacity bg-stone-900 bg-opacity-75" @click="addModalOpen = false"></div>

            <div x-show="addModalOpen" x-transition.scale class="inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl relative z-50" x-data="{ source: 'website' }">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-stone-900 font-serif-elegant">Add New Review</h3>
                    <button @click="addModalOpen = false" class="text-stone-400 hover:text-stone-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('admin.reviews.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1">Product</label>
                            <select name="product_id" required class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                <option value="">Select Product...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1">Rating</label>
                            <input type="number" name="rating" step="0.1" min="1" max="5" required placeholder="e.g. 4.5" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="mb-4 p-4 bg-stone-50 rounded-lg border border-stone-200">
                        <label class="block text-sm font-medium text-stone-700 mb-2">Review Source</label>
                        <div class="flex space-x-6">
                            <label class="flex items-center">
                                <input type="radio" name="source" value="website" x-model="source" class="text-terracotta-500 focus:ring-terracotta-500">
                                <span class="ml-2 text-sm text-stone-700">Website User</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="source" value="shopee" x-model="source" class="text-terracotta-500 focus:ring-terracotta-500">
                                <span class="ml-2 text-sm text-stone-700 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/></svg>
                                    Shopee Import
                                </span>
                            </label>
                        </div>
                        
                        <div x-show="source === 'shopee'" class="mt-3" style="display: none;">
                            <label class="block text-xs font-medium text-stone-500 mb-1">Shopee Reviewer Name (e.g., hanifah_rw)</label>
                            <input type="text" name="reviewer_name" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-stone-700 mb-1">Review Content</label>
                        <textarea name="comment" rows="3" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm" placeholder="Customer's review text..."></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-stone-700 mb-1">Seller Response (Optional)</label>
                        <textarea name="seller_response" rows="2" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm bg-cream-50" placeholder="Your reply to the customer..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="addModalOpen = false" class="px-4 py-2 border border-stone-300 rounded-md shadow-sm text-sm font-medium text-stone-700 bg-white hover:bg-stone-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-terracotta-500 hover:bg-terracotta-600">Save Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow-sm border border-cream-200 rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-cream-200 text-sm text-left">
            <thead>
                <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150 bg-stone-50">
                    <th class="pb-3 px-4 pt-3">Customer & Source</th>
                    <th class="pb-3 px-4 pt-3">Product & Rating</th>
                    <th class="pb-3 px-4 pt-3 w-1/3">Review & Response</th>
                    <th class="pb-3 px-4 pt-3">Date</th>
                    <th class="pb-3 px-4 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($reviews as $review)
                    <tr class="hover:bg-stone-50/50" x-data="{ editModalOpen: false }">
                        <td class="py-4 px-4 align-top">
                            <div class="font-medium text-stone-900">
                                {{ $review->source === 'shopee' && $review->reviewer_name ? $review->reviewer_name : ($review->user ? $review->user->name : 'Unknown') }}
                            </div>
                            @if($review->source === 'shopee')
                                <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded text-[10px] font-medium bg-orange-100 text-orange-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/></svg>
                                    Shopee
                                </span>
                            @else
                                <span class="inline-block mt-1 text-[10px] text-stone-500">Website</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 align-top">
                            <a href="{{ route('product.detail', $review->product->slug) }}" target="_blank" class="text-stone-700 font-medium hover:underline block mb-1">
                                {{ $review->product->name }}
                            </a>
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-stone-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                            </div>
                        </td>
                        <td class="py-4 px-4 align-top">
                            <p class="text-stone-600 mb-2">{{ $review->comment ?: '-' }}</p>
                            @if($review->seller_response)
                                <div class="bg-stone-50 border-l-2 border-terracotta-300 p-2 text-xs rounded-r mt-2">
                                    <span class="font-bold text-stone-700 block mb-1">Response:</span>
                                    <span class="text-stone-500">{{ $review->seller_response }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-stone-500 whitespace-nowrap align-top">
                            {{ $review->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-4 px-4 text-right align-top space-y-2">
                            <form action="{{ route('admin.reviews.toggle_featured', $review->id) }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-center px-3 py-1 text-xs rounded-full {{ $review->is_featured ? 'bg-green-100 text-green-800' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                                    {{ $review->is_featured ? '★ Featured' : 'Feature' }}
                                </button>
                            </form>
                            <div class="flex justify-end space-x-3 mt-2">
                                <button @click="editModalOpen = true" class="text-blue-600 hover:text-blue-900 text-xs font-medium focus:outline-none">Edit</button>
                                <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs font-medium focus:outline-none">Delete</button>
                                </form>
                            </div>

                            <!-- Edit Modal for this specific row -->
                            <div x-show="editModalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                    <div x-show="editModalOpen" x-transition.opacity class="fixed inset-0 transition-opacity bg-stone-900 bg-opacity-75" @click="editModalOpen = false"></div>
                                    <div x-show="editModalOpen" x-transition.scale class="inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl relative z-50">
                                        <div class="flex justify-between items-center mb-5">
                                            <h3 class="text-lg font-bold text-stone-900 font-serif-elegant">Edit Review</h3>
                                            <button @click="editModalOpen = false" class="text-stone-400 hover:text-stone-600">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </div>

                                        <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST">
                                            @csrf
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-stone-700 mb-1">Product</label>
                                                    <input type="text" disabled value="{{ $review->product->name }}" class="w-full rounded-md border-stone-200 bg-stone-50 shadow-sm sm:text-sm text-stone-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-stone-700 mb-1">Rating</label>
                                                    <input type="number" name="rating" step="0.1" min="1" max="5" required value="{{ $review->rating }}" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                                </div>
                                            </div>

                                            @if($review->source === 'shopee')
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-stone-700 mb-1">Shopee Reviewer Name</label>
                                                    <input type="text" name="reviewer_name" value="{{ $review->reviewer_name }}" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">
                                                </div>
                                            @endif

                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-stone-700 mb-1">Review Content</label>
                                                <textarea name="comment" rows="3" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm">{{ $review->comment }}</textarea>
                                            </div>

                                            <div class="mb-5">
                                                <label class="block text-sm font-medium text-stone-700 mb-1">Seller Response</label>
                                                <textarea name="seller_response" rows="2" class="w-full rounded-md border-stone-300 shadow-sm focus:border-terracotta-500 focus:ring-terracotta-500 sm:text-sm bg-cream-50">{{ $review->seller_response }}</textarea>
                                            </div>

                                            <div class="flex justify-end space-x-3">
                                                <button type="button" @click="editModalOpen = false" class="px-4 py-2 border border-stone-300 rounded-md shadow-sm text-sm font-medium text-stone-700 bg-white hover:bg-stone-50">Cancel</button>
                                                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-terracotta-500 hover:bg-terracotta-600">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- End Edit Modal -->
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-stone-500">No reviews found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($reviews->hasPages())
        <div class="px-4 py-3 border-t border-cream-150">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
