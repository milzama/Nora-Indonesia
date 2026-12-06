@extends('admin.layout')

@section('page_title', 'Manage Blog')

@section('admin_content')

    <div x-data="{ addModalOpen: false, editModalOpen: false, currentPost: {} }" class="space-y-6">
        
        <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <span class="text-sm text-stone-500 font-medium">Manage your articles and styling tips</span>
            <button @click="addModalOpen = true" class="rounded-full bg-stone-900 hover:bg-stone-850 text-white px-6 py-2.5 text-xs font-bold uppercase tracking-widest transition-colors flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Write Post
            </button>
        </div>

        <!-- Posts Table -->
        <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-cream-100 text-sm text-left">
                    <thead>
                        <tr class="text-xs font-bold tracking-widest uppercase text-stone-500 border-b border-cream-150">
                            <th class="pb-3">Image</th>
                            <th class="pb-3">Title</th>
                            <th class="pb-3">Published</th>
                            <th class="pb-3">Date</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse($posts as $post)
                            <tr>
                                <td class="py-4">
                                    <div class="h-10 w-16 overflow-hidden rounded bg-cream-100 border border-cream-200/50">
                                        @if($post->image_url)
                                            <img src="{{ asset($post->image_url) }}" alt="" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 font-bold text-stone-900">{{ $post->title }}</td>
                                <td class="py-4">
                                    @if($post->is_published)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-200">Yes</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-stone-50 px-2 py-0.5 text-xs font-medium text-stone-500 border border-stone-200">Draft</span>
                                    @endif
                                </td>
                                <td class="py-4 text-stone-500">{{ $post->published_at ? $post->published_at->format('M d, Y') : '-' }}</td>
                                <td class="py-4 text-right space-x-2">
                                    <button @click="currentPost = {
                                        id: {{ $post->id }},
                                        title: '{{ addslashes($post->title) }}',
                                        content: `{{ str_replace('`', '\`', $post->content) }}`,
                                        is_published: {{ $post->is_published ? 'true' : 'false' }}
                                    }; editModalOpen = true" class="text-xs font-semibold text-blue-600 hover:text-blue-900">Edit</button>

                                    <form action="{{ route('admin.posts.delete', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-stone-500">No blog posts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>

        <!-- ADD MODAL -->
        <div x-show="addModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm" style="display: none;">
            <div @click.away="addModalOpen = false" class="bg-white rounded-2xl border border-cream-200 shadow-xl max-w-2xl w-full p-8 max-h-[90vh] overflow-y-auto">
                <h3 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Write New Post</h3>
                
                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Title</label>
                        <input type="text" name="title" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Content</label>
                        <textarea name="content" rows="8" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Featured Image</label>
                        <input type="file" name="image_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-stone-300 text-terracotta-500 focus:ring-terracotta-500">
                            <span class="ml-2 text-sm text-stone-700">Publish immediately</span>
                        </label>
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
            <div @click.away="editModalOpen = false" class="bg-white rounded-2xl border border-cream-200 shadow-xl max-w-2xl w-full p-8 max-h-[90vh] overflow-y-auto">
                <h3 class="font-serif-elegant text-2xl font-light text-stone-900 border-b border-cream-200 pb-3 mb-6">Edit Post</h3>
                
                <form :action="'{{ route('admin.posts.update', 'PLACEHOLDER') }}'.replace('PLACEHOLDER', currentPost.id)" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Title</label>
                        <input type="text" name="title" :value="currentPost.title" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Content</label>
                        <textarea name="content" rows="8" x-text="currentPost.content" required class="mt-1 w-full rounded-md border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-terracotta-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold tracking-wider uppercase text-stone-700">Featured Image</label>
                        <input type="file" name="image_upload" class="mt-1 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1" :checked="currentPost.is_published" class="rounded border-stone-300 text-terracotta-500 focus:ring-terracotta-500">
                            <span class="ml-2 text-sm text-stone-700">Publish immediately</span>
                        </label>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4 border-t border-cream-200">
                        <button type="button" @click="editModalOpen = false" class="rounded-md border border-stone-300 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-stone-700 hover:bg-stone-50">Cancel</button>
                        <button type="submit" class="rounded-md bg-stone-900 text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-stone-850">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection
