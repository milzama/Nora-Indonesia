<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Post;
use App\Models\Promo;
use App\Models\HeroSlide;
use App\Models\OotdInspiration;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->orderByRaw('stock > 0 DESC')->take(8)->get();
        $featuredReviews = \App\Models\ProductReview::with(['user', 'product'])->where('is_featured', true)->latest()->take(6)->get();
        $heroSlides = HeroSlide::orderBy('sort_order', 'asc')->get();
        $ootdInspirations = OotdInspiration::with('product')->orderBy('sort_order', 'asc')->limit(9)->get();
        $categories = Category::with('products')->whereNull('parent_id')->orderBy('sort_order', 'asc')->get();

        return view('home', compact('featuredProducts', 'featuredReviews', 'heroSlides', 'ootdInspirations', 'categories'));
    }

    public function shop(Request $request)
    {
        $query = Product::query()->orderByRaw('stock > 0 DESC');

        if ($request->has('category') && $request->category != '') {
            $category = Category::with('children')->where('slug', $request->category)->first();
            if ($category) {
                // Get this category ID and all its children IDs
                $categoryIds = $category->children->pluck('id')->push($category->id);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }



        if ($request->has('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'best_selling') {
                $query->orderBy('sold_count', 'desc');
            } elseif ($request->sort === 'in_stock') {
                $query->where('stock', '>', 0)->latest();
            } elseif ($request->sort === 'out_stock') {
                $query->where('stock', '<=', 0)->latest();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order', 'asc')->get();
        $pageHeader = \Illuminate\Support\Facades\Schema::hasTable('page_headers') ? \App\Models\PageHeader::where('page_name', 'shop')->first() : null;

        return view('shop', compact('products', 'categories', 'pageHeader'));
    }

    public function productDetail($slug)
    {
        $product = Product::with(['colors', 'reviews.user'])->where('slug', $slug)->firstOrFail();
        // Related products logic to ensure 7 items
        $relatedProducts = collect();

        // 1. Same exact category
        $sameCategory = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(7)
            ->get();
        $relatedProducts = $relatedProducts->merge($sameCategory);

        // 2. Same parent category (if any)
        if ($relatedProducts->count() < 7 && $product->category && $product->category->parent_id) {
            $sameParentCategories = Category::where('parent_id', $product->category->parent_id)->pluck('id');
            $sameParent = Product::whereIn('category_id', $sameParentCategories)
                ->where('category_id', '!=', $product->category_id)
                ->where('id', '!=', $product->id)
                ->inRandomOrder()
                ->take(7 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->merge($sameParent);
        }

        // 3. Any random product fallback
        if ($relatedProducts->count() < 7) {
            $excludedIds = $relatedProducts->pluck('id')->push($product->id);
            $randomOthers = Product::whereNotIn('id', $excludedIds)
                ->inRandomOrder()
                ->take(7 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->merge($randomOthers);
        }

        return view('product', compact('product', 'relatedProducts'));
    }

    public function about()
    {
        $setting = \Illuminate\Support\Facades\Schema::hasTable('about_settings') ? \App\Models\AboutSetting::first() : null;
        return view('about', compact('setting'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function newIn()
    {
        $products = Product::orderByRaw('stock > 0 DESC')->latest()->take(12)->get();
        $pageHeader = \Illuminate\Support\Facades\Schema::hasTable('page_headers') ? \App\Models\PageHeader::where('page_name', 'new-in')->first() : null;
        return view('new-in', compact('products', 'pageHeader'));
    }

    public function sale()
    {
        $products = Product::whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->whereColumn('sale_price', '<', 'price')
            ->orderByRaw('stock > 0 DESC')
            ->latest()
            ->paginate(12);
        $pageHeader = \Illuminate\Support\Facades\Schema::hasTable('page_headers') ? \App\Models\PageHeader::where('page_name', 'sale')->first() : null;
        return view('sale', compact('products', 'pageHeader'));
    }
    
    public function lookbook()
    {
        $collections = \App\Models\Lookbook::orderBy('sort_order', 'asc')->get();
        $pageHeader = \Illuminate\Support\Facades\Schema::hasTable('page_headers') ? \App\Models\PageHeader::where('page_name', 'lookbook')->first() : null;
        return view('lookbook', compact('collections', 'pageHeader'));
    }

    public function lookbookDetail($slug)
    {
        $collection = \App\Models\Lookbook::where('slug', $slug)->firstOrFail();
        
        $products = Product::inRandomOrder()->take(4)->get();
        return view('lookbook_detail', compact('collection', 'products'));
    }


    public function blog()
    {
        $posts = Post::where('is_published', true)->latest()->paginate(9);
        return view('blog', compact('posts'));
    }

    public function postDetail($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('post_detail', compact('post'));
    }

    public function searchApi(Request $request)
    {
        $query = $request->get('q');
        if (strlen($query) < 2) return response()->json([]);

        $results = Product::where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->take(5)
                    ->get(['id', 'name', 'slug', 'price', 'sale_price', 'is_on_sale', 'image']);

        return response()->json($results);
    }
}
