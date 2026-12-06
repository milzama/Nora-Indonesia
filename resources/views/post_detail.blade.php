@extends('layouts.app')

@section('page_title', $post->title)

@section('content')

    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <header class="text-center mb-12">
            <div class="text-xs font-bold uppercase tracking-widest text-terracotta-500 mb-4">
                {{ $post->published_at ? $post->published_at->format('F d, Y') : 'Recent' }}
            </div>
            <h1 class="font-serif-elegant text-4xl md:text-5xl text-stone-900 tracking-wide leading-tight mb-8">
                {{ $post->title }}
            </h1>
            
            @if($post->image_url)
                <div class="aspect-w-16 aspect-h-9 w-full overflow-hidden bg-cream-100 rounded-lg">
                    <img src="{{ asset($post->image_url) }}" alt="{{ $post->title }}" class="h-full w-full object-cover object-center">
                </div>
            @endif
        </header>

        <div class="prose prose-stone prose-lg max-w-none mx-auto font-sans leading-relaxed text-stone-700">
            <!-- Ideally, we would use a markdown parser or allow safe HTML here -->
            {!! nl2br(e($post->content)) !!}
        </div>

        <div class="mt-16 pt-8 border-t border-cream-200 text-center">
            <a href="{{ route('blog') }}" class="inline-block text-sm font-bold uppercase tracking-widest text-stone-900 hover:text-terracotta-600 transition-colors">
                &larr; {{ __('messages.blog.back') }}
            </a>
        </div>

    </article>

@endsection
