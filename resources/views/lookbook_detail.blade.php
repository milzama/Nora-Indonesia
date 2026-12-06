@extends('layouts.app')

@section('page_title', $collection->name)

@section('content')

    <!-- Lookbook Header -->
    <div class="bg-cream-100 py-20 text-center border-b border-cream-200">
        <h1 class="font-serif-elegant text-4xl text-stone-900 tracking-wide mb-4">{{ $collection->name }}</h1>
        <p class="text-stone-600 max-w-xl mx-auto">{{ $collection->description }}</p>
    </div>

    <!-- Products Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
                <a href="{{ route('product.detail', $product->slug) }}" class="group relative block">
                    <div class="aspect-w-3 aspect-h-4 w-full overflow-hidden bg-cream-100">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-stone-900 group-hover:text-terracotta-500 transition-colors">
                                {{ $product->name }}
                            </h3>
                        </div>
                        <p class="text-sm font-semibold text-stone-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-stone-500">No products found in this lookbook.</p>
                    <a href="{{ route('lookbook') }}" class="mt-4 inline-block text-terracotta-500 hover:text-terracotta-600 font-semibold underline underline-offset-4">Back to Lookbook</a>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>

@endsection
