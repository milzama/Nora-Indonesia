@extends('layouts.app')

@section('page_title', 'Blog & Journal')

@section('content')

    <!-- Blog Header -->
    <div class="bg-cream-100 py-16 text-center border-b border-cream-200">
        <h1 class="font-serif-elegant text-4xl text-stone-900 tracking-wide mb-4">{{ __('messages.blog.title') }}</h1>
        <p class="text-stone-600 max-w-xl mx-auto">{{ __('messages.blog.subtitle') }}</p>
    </div>

    <!-- Blog Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($posts as $post)
                <article class="group block">
                    <a href="{{ route('post.detail', $post->slug) }}">
                        <div class="aspect-w-16 aspect-h-9 w-full overflow-hidden bg-cream-100 mb-6">
                            @if($post->image_url)
                                <img src="{{ asset($post->image_url) }}" alt="{{ $post->title }}" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="h-full w-full flex items-center justify-center text-stone-400">
                                    <span class="font-serif-elegant text-xl tracking-widest uppercase">Nora</span>
                                </div>
                            @endif
                        </div>
                        <div class="text-xs font-bold uppercase tracking-widest text-terracotta-500 mb-2">
                            {{ $post->published_at ? $post->published_at->format('F d, Y') : 'Recent' }}
                        </div>
                        <h3 class="text-xl font-serif-elegant text-stone-900 tracking-wide group-hover:text-terracotta-600 transition-colors mb-3 line-clamp-2">
                            {{ $post->title }}
                        </h3>
                        <p class="text-stone-500 line-clamp-3 text-sm">
                            {{ Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <div class="mt-4 text-xs font-semibold uppercase tracking-wider text-stone-900 hover:text-terracotta-600">
                            {{ __('messages.blog.read_more') }} &rarr;
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-stone-500">{{ __('messages.blog.no_posts') }}</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>

@endsection
