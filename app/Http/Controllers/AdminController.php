<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\Category;
use App\Models\Promo;
use App\Models\Post;
use App\Models\Lookbook;
use App\Models\HeroSlide;
use App\Models\OotdInspiration;
use App\Models\PageHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSales = Order::where('payment_status', 'paid')
            ->orWhere('status', 'completed')
            ->sum('total_amount');
            
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $lowStockProducts = Product::where('stock', '<', 5)->get();
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalSales', 'totalOrders', 'pendingOrders', 'lowStockProducts', 'recentOrders'));
    }

    public function products(Request $request)
    {
        $categories = Category::with('parent')->orderBy('sort_order', 'asc')->get();
        
        $selectedCategoryId = $request->query('category_id');
        
        $products = null;
        if ($selectedCategoryId) {
            $products = Product::with(['category', 'colors'])
                ->where('category_id', $selectedCategoryId)
                ->latest()
                ->paginate(10);
        }

        return view('admin.products', compact('products', 'categories', 'selectedCategoryId'));
    }

    // Category Management
    public function categories()
    {
        $categories = Category::with('parent')->withCount('products')->orderBy('sort_order', 'asc')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
            'cropped_image_base64' => 'nullable|string',
            'image_position' => 'nullable|string|max:50',
        ]);

        $imagePath = null;
        if ($request->filled('cropped_image_base64')) {
            $base64Image = $request->input('cropped_image_base64');
            $imageParts = explode(";base64,", $base64Image);
            if (count($imageParts) == 2) {
                $imageTypeAux = explode("image/", $imageParts[0]);
                $imageType = $imageTypeAux[1];
                $imageBase64 = base64_decode($imageParts[1]);
                $fileName = time() . '_' . uniqid() . '.' . $imageType;
                
                $destinationPath = public_path('images/categories');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                file_put_contents($destinationPath . '/' . $fileName, $imageBase64);
                $imagePath = 'images/categories/' . $fileName;
            }
        }

        $maxSortOrder = Category::max('sort_order') ?? 0;

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'sort_order' => $maxSortOrder + 1,
            'image_url' => $imagePath,
            'image_position' => $request->image_position ?? 'center',
        ]);

        return redirect()->back()->with('success', 'Category created successfully');
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'parent_id' => 'nullable|exists:categories,id',
            'cropped_image_base64' => 'nullable|string',
            'image_position' => 'nullable|string|max:50',
        ]);

        $category = Category::findOrFail($id);

        $imagePath = $category->image_url;
        if ($request->filled('cropped_image_base64')) {
            $base64Image = $request->input('cropped_image_base64');
            $imageParts = explode(";base64,", $base64Image);
            if (count($imageParts) == 2) {
                $imageTypeAux = explode("image/", $imageParts[0]);
                $imageType = $imageTypeAux[1];
                $imageBase64 = base64_decode($imageParts[1]);
                $fileName = time() . '_' . uniqid() . '.' . $imageType;
                
                $destinationPath = public_path('images/categories');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                file_put_contents($destinationPath . '/' . $fileName, $imageBase64);
                
                // Delete old image if it exists
                if ($category->image_url && file_exists(public_path($category->image_url))) {
                    @unlink(public_path($category->image_url));
                }
                
                $imagePath = 'images/categories/' . $fileName;
            }
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'image_url' => $imagePath,
            'image_position' => $request->image_position ?? 'center',
        ]);

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Delete all products in this category first
        // Since products might have colors, we should get them and delete them properly
        $products = $category->products;
        foreach ($products as $product) {
            $product->colors()->delete();
            $product->delete();
        }
        
        $category->delete();

        return redirect()->back()->with('success', 'Category and its products deleted successfully');
    }

    public function moveCategoryUp($id)
    {
        $category = Category::findOrFail($id);
        $previousCategory = Category::where('sort_order', '<', $category->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previousCategory) {
            $temp = $category->sort_order;
            $category->sort_order = $previousCategory->sort_order;
            $previousCategory->sort_order = $temp;

            $category->save();
            $previousCategory->save();
        }

        return redirect()->back()->with('success', 'Category moved up');
    }

    public function moveCategoryDown($id)
    {
        $category = Category::findOrFail($id);
        $nextCategory = Category::where('sort_order', '>', $category->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($nextCategory) {
            $temp = $category->sort_order;
            $category->sort_order = $nextCategory->sort_order;
            $nextCategory->sort_order = $temp;

            $category->save();
            $nextCategory->save();
        }

        return redirect()->back()->with('success', 'Category moved down');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sold_count' => 'nullable|integer|min:0',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'size_guide_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'additional_images' => 'nullable|array|max:8',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'boolean',
        ], [
            'additional_images.max' => 'You can only upload up to 8 additional images.'
        ]);

        $imagePath = 'images/product_terracotta.png'; // default fallback
        $sizeGuidePath = null;

        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $imagePath = 'images/' . $fileName;
        }

        if ($request->hasFile('size_guide_upload')) {
            $file = $request->file('size_guide_upload');
            $fileName = time() . '_size_guide_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/size_guides'), $fileName);
            $sizeGuidePath = 'images/size_guides/' . $fileName;
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock,
            'sold_count' => $request->sold_count ?? 0,
            'image' => $imagePath,
            'size_guide_image' => $sizeGuidePath,
            'is_featured' => $request->has('is_featured') ? true : false,
        ]);

        if ($request->has('colors') && is_array($request->colors)) {
            foreach ($request->colors as $index => $colorData) {
                if (!empty($colorData['name'])) {
                    $colorImagePath = null;
                    if ($request->hasFile("colors.{$index}.image")) {
                        $file = $request->file("colors.{$index}.image");
                        $fileName = time() . '_' . Str::slug($product->name . '-' . $colorData['name']) . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('images/products/colors'), $fileName);
                        $colorImagePath = 'images/products/colors/' . $fileName;
                    }
                    $product->colors()->create([
                        'name' => $colorData['name'],
                        'color_hex' => $colorData['hex'] ?? '#000000',
                        'image' => $colorImagePath,
                        'sizes' => !empty($colorData['sizes']) ? array_map('trim', explode(',', $colorData['sizes'])) : null,
                        'stock' => isset($colorData['stock']) ? (int) $colorData['stock'] : 0,
                    ]);
                }
            }
        }

        if ($request->hasFile('additional_images')) {
            $sortOrder = 1;
            foreach ($request->file('additional_images') as $file) {
                $fileName = time() . '_' . Str::slug($request->name) . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/products/gallery'), $fileName);
                $product->images()->create([
                    'image_url' => 'images/products/gallery/' . $fileName,
                    'sort_order' => $sortOrder++
                ]);
            }
        }

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function toggleStock($id)
    {
        $product = Product::findOrFail($id);
        
        // If stock > 0, set to 0. If 0, set to a default restock value (e.g. 100).
        if ($product->stock > 0) {
            $product->update(['stock' => 0]);
            $msg = 'Product marked as Out of Stock.';
        } else {
            $product->update(['stock' => 100]); // default restock quantity
            $msg = 'Product restocked to 100 items.';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name,' . $id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sold_count' => 'nullable|integer|min:0',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'size_guide_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'additional_images' => 'nullable|array|max:8',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'additional_images.max' => 'You can only upload up to 8 additional images.'
        ]);

        $imagePath = $product->image;
        $sizeGuidePath = $product->size_guide_image;

        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $imagePath = 'images/' . $fileName;
        }

        if ($request->hasFile('size_guide_upload')) {
            $file = $request->file('size_guide_upload');
            $fileName = time() . '_size_guide_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/size_guides'), $fileName);
            $sizeGuidePath = 'images/size_guides/' . $fileName;
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock,
            'sold_count' => $request->sold_count ?? 0,
            'image' => $imagePath,
            'size_guide_image' => $sizeGuidePath,
            'is_featured' => $request->has('is_featured') ? true : false,
            'created_at' => $request->has('created_at') && $request->created_at ? $request->created_at : $product->created_at,
        ]);

        $existingColorIds = [];
        if ($request->has('colors') && is_array($request->colors)) {
            foreach ($request->colors as $index => $colorData) {
                if (empty($colorData['name'])) continue;
                
                $colorModel = null;
                if (!empty($colorData['id'])) {
                    $colorModel = ProductColor::find($colorData['id']);
                }
                
                $colorImagePath = $colorModel ? $colorModel->image : null;
                if ($request->hasFile("colors.{$index}.image")) {
                    $file = $request->file("colors.{$index}.image");
                    $fileName = time() . '_' . Str::slug($product->name . '-' . $colorData['name']) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images/products/colors'), $fileName);
                    $colorImagePath = 'images/products/colors/' . $fileName;
                }
                
                if ($colorModel && $colorModel->product_id == $product->id) {
                    $colorModel->update([
                        'name' => $colorData['name'],
                        'color_hex' => $colorData['hex'] ?? '#000000',
                        'image' => $colorImagePath,
                        'sizes' => !empty($colorData['sizes']) ? array_map('trim', explode(',', $colorData['sizes'])) : null,
                        'stock' => isset($colorData['stock']) ? (int) $colorData['stock'] : 0,
                    ]);
                    $existingColorIds[] = $colorModel->id;
                } else {
                    $newColor = $product->colors()->create([
                        'name' => $colorData['name'],
                        'color_hex' => $colorData['hex'] ?? '#000000',
                        'image' => $colorImagePath,
                        'sizes' => !empty($colorData['sizes']) ? array_map('trim', explode(',', $colorData['sizes'])) : null,
                        'stock' => isset($colorData['stock']) ? (int) $colorData['stock'] : 0,
                    ]);
                    $existingColorIds[] = $newColor->id;
                }
            }
        }
        $product->colors()->whereNotIn('id', $existingColorIds)->delete();

        if ($request->has('existing_images_order')) {
            foreach ($request->existing_images_order as $imageId => $order) {
                \App\Models\ProductImage::where('id', $imageId)
                    ->where('product_id', $product->id)
                    ->update(['sort_order' => (int)$order]);
            }
        }

        if ($request->has('delete_images')) {
            $imagesToDelete = $product->images()->whereIn('id', $request->delete_images)->get();
            foreach ($imagesToDelete as $img) {
                if (file_exists(public_path($img->image_url))) {
                    unlink(public_path($img->image_url));
                }
                $img->delete();
            }
        }

        if ($request->hasFile('additional_images')) {
            $sortOrder = $product->images()->max('sort_order') + 1;
            foreach ($request->file('additional_images') as $file) {
                $fileName = time() . '_' . Str::slug($request->name) . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/products/gallery'), $fileName);
                $product->images()->create([
                    'image_url' => 'images/products/gallery/' . $fileName,
                    'sort_order' => $sortOrder++
                ]);
            }
        }

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function blogDestroy($id)
    {
        $post = Post::findOrFail($id);
        
        if ($post->image_path && file_exists(public_path($post->image_path))) {
            unlink(public_path($post->image_path));
        }

        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Post deleted successfully.');
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $reportData = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where(function ($query) {
                $query->where('orders.payment_status', 'paid')
                      ->orWhere('orders.status', 'completed');
            })
            ->select(
                'products.name as product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_revenue')
            ->get();

        if ($request->has('export') && $request->query('export') === 'csv') {
            $csvData = "Product Name,Total Quantity Sold,Total Revenue\n";
            foreach ($reportData as $row) {
                // Escape commas in product name
                $name = '"' . str_replace('"', '""', $row->product_name) . '"';
                $csvData .= "{$name},{$row->total_quantity},{$row->total_revenue}\n";
            }
            
            return Response::make($csvData, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="sales_report_' . $startDate . '_to_' . $endDate . '.csv"',
            ]);
        }

        return view('admin.sales_report', compact('reportData', 'startDate', 'endDate'));
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function orders(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $query = Order::latest();

        if ($tab === 'unpaid') {
            $query->where('status', 'pending');
        } elseif ($tab === 'to_ship') {
            $query->where('status', 'paid');
        } elseif ($tab === 'shipped') {
            $query->where('status', 'shipped');
        } elseif ($tab === 'completed') {
            $query->where('status', 'completed');
        } elseif ($tab === 'cancelled_returned') {
            $query->whereIn('status', ['cancelled', 'returned']);
        } elseif ($tab === 'failed_delivery') {
            $query->where('status', 'failed');
        }

        $orders = $query->paginate(10)->withQueryString();
        
        return view('admin.orders', compact('orders', 'tab'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled,returned,failed',
            'payment_status' => 'required|in:pending,paid,refunded',
        ]);

        $oldPaymentStatus = $order->payment_status;

        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ]);

        // Send email if admin manually changed payment from pending to paid
        if ($oldPaymentStatus === 'pending' && $request->payment_status === 'paid') {
            try {
                \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderPaid($order));
            } catch (\Exception $e) {
                \Log::error('Failed to send OrderPaid email: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders')->with('success', 'Order status updated successfully!');
    }

    public function generateResi(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Generate a random tracking number
        $dateStr = now()->format('Ymd');
        $orderIdStr = str_pad($order->id, 4, '0', STR_PAD_LEFT);
        $randomStr = strtoupper(Str::random(4));
        
        $trackingNumber = "NORA-{$dateStr}-{$orderIdStr}-{$randomStr}";
        
        $order->update([
            'tracking_number' => $trackingNumber,
            // Assuming we change status to 'shipped' (or a new 'processing' status if we had one)
            // Let's keep it as is, or maybe the user wants it to be 'PerluDikirim' which could be 'paid' or 'processing'.
            // Based on user: "masih dengan status PerluDikirim" -> usually this means we just generate resi but don't change it to shipped yet.
        ]);

        return redirect()->back()->with('success', 'Resi berhasil dibuat: ' . $trackingNumber);
    }

    public function printLabel($id)
    {
        $order = Order::findOrFail($id);
        
        if (!$order->tracking_number) {
            return redirect()->back()->with('error', 'Pesanan ini belum memiliki nomor resi.');
        }

        return view('admin.print_label', compact('order'));
    }


    // --- Posts (Blog) ---
    public function posts()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts', compact('posts'));
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:posts,title',
            'content' => 'required|string',
            'is_published' => 'boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/blog'), $fileName);
            $imagePath = 'images/blog/' . $fileName;
        }

        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'image_url' => $imagePath,
            'is_published' => $request->has('is_published'),
            'published_at' => $request->has('is_published') ? now() : null,
        ]);

        return redirect()->route('admin.posts')->with('success', 'Post created successfully!');
    }

    public function updatePost(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255|unique:posts,title,' . $id,
            'content' => 'required|string',
            'is_published' => 'boolean',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $post->image_url;
        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/blog'), $fileName);
            $imagePath = 'images/blog/' . $fileName;
        }

        $wasPublished = $post->is_published;
        $isPublished = $request->has('is_published');
        $publishedAt = $post->published_at;
        if (!$wasPublished && $isPublished) {
            $publishedAt = now();
        }

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'image_url' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.posts')->with('success', 'Post updated successfully!');
    }

    public function deletePost($id)
    {
        Post::findOrFail($id)->delete();
        return redirect()->route('admin.posts')->with('success', 'Post deleted successfully!');
    }

    // --- Lookbooks ---
    public function lookbooks()
    {
        $lookbooks = Lookbook::orderBy('sort_order', 'asc')->get();
        return view('admin.lookbooks', compact('lookbooks'));
    }

    public function storeLookbook(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/lookbook'), $fileName);
            $imagePath = 'images/lookbook/' . $fileName;
        }

        Lookbook::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image_url' => $imagePath,
            'sort_order' => Lookbook::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.lookbooks')->with('success', 'Lookbook added successfully!');
    }

    public function updateLookbook(Request $request, $id)
    {
        $lookbook = Lookbook::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $lookbook->image_url;
        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/lookbook'), $fileName);
            $imagePath = 'images/lookbook/' . $fileName;
        }

        $lookbook->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image_url' => $imagePath,
        ]);

        return redirect()->route('admin.lookbooks')->with('success', 'Lookbook updated successfully!');
    }

    public function deleteLookbook($id)
    {
        Lookbook::findOrFail($id)->delete();
        return redirect()->route('admin.lookbooks')->with('success', 'Lookbook deleted successfully!');
    }

    public function moveLookbookUp($id)
    {
        $lookbook = Lookbook::findOrFail($id);
        $previous = Lookbook::where('sort_order', '<', $lookbook->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            $temp = $lookbook->sort_order;
            $lookbook->sort_order = $previous->sort_order;
            $previous->sort_order = $temp;

            $lookbook->save();
            $previous->save();
        }

        return redirect()->back()->with('success', 'Lookbook moved up');
    }

    public function moveLookbookDown($id)
    {
        $lookbook = Lookbook::findOrFail($id);
        $next = Lookbook::where('sort_order', '>', $lookbook->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            $temp = $lookbook->sort_order;
            $lookbook->sort_order = $next->sort_order;
            $next->sort_order = $temp;

            $lookbook->save();
            $next->save();
        }

        return redirect()->back()->with('success', 'Lookbook moved down');
    }



    // --- Promos ---
    public function promos()
    {
        $promos = Promo::latest()->paginate(10);
        return view('admin.promos', compact('promos'));
    }

    public function storePromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:promos,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
        ]);

        Promo::create([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.promos')->with('success', 'Promo created successfully!');
    }
    
    public function updatePromo(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        
        $request->validate([
            'code' => 'required|string|max:50|unique:promos,code,' . $id,
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
        ]);

        $promo->update([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.promos')->with('success', 'Promo updated successfully!');
    }

    public function deletePromo($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return back()->with('success', 'Promo code deleted successfully!');
    }
    
    // Reviews Management
    public function reviews()
    {
        $reviews = \App\Models\ProductReview::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        $products = \App\Models\Product::orderBy('name', 'asc')->get();
            
        return view('admin.reviews', compact('reviews', 'products'));
    }

    public function toggleFeaturedReview(Request $request, $id)
    {
        $review = \App\Models\ProductReview::findOrFail($id);
        $review->is_featured = !$review->is_featured;
        $review->save();

        return back()->with('success', 'Review feature status updated successfully.');
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string',
            'source' => 'required|in:website,shopee',
            'reviewer_name' => 'nullable|string|max:255',
            'seller_response' => 'nullable|string',
        ]);

        $userId = auth()->id();
        
        if ($request->source === 'shopee') {
            $shopeeUser = \App\Models\User::firstOrCreate(
                ['email' => 'shopee@terracotta.com'],
                [
                    'name' => 'Shopee Customer',
                    'password' => bcrypt('shopee12345'),
                ]
            );
            $userId = $shopeeUser->id;
        }

        \App\Models\ProductReview::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'source' => $request->source,
            'reviewer_name' => $request->source === 'shopee' ? $request->reviewer_name : null,
            'seller_response' => $request->seller_response,
            'is_featured' => false,
        ]);

        return back()->with('success', 'Review added successfully!');
    }

    public function updateReview(Request $request, $id)
    {
        $review = \App\Models\ProductReview::findOrFail($id);

        $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string',
            'reviewer_name' => 'nullable|string|max:255',
            'seller_response' => 'nullable|string',
        ]);

        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->seller_response = $request->seller_response;
        
        if ($review->source === 'shopee') {
            $review->reviewer_name = $request->reviewer_name;
        }

        $review->save();

        return back()->with('success', 'Review updated successfully!');
    }

    public function deleteReview($id)
    {
        $review = \App\Models\ProductReview::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
    
    // Hero Slides Management
    public function heroSlides()
    {
        $slides = HeroSlide::orderBy('sort_order', 'asc')->get();
        return view('admin.hero_slides', compact('slides'));
    }

    public function storeHeroSlide(Request $request)
    {
        $request->validate([
            'media' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:20480',
        ]);

        $file = $request->file('media');
        
        $type = 'image';
        if (Str::startsWith($file->getMimeType(), 'video/')) {
            $type = 'video';
        }

        $mediaPath = 'storage/' . $file->store('hero_slides', 'public');
        
        $maxSort = HeroSlide::max('sort_order') ?? 0;

        HeroSlide::create([
            'media_path' => $mediaPath,
            'type' => $type,
            'sort_order' => $maxSort + 1,
        ]);

        return back()->with('success', 'Slide added successfully!');
    }

    public function deleteHeroSlide($id)
    {
        $slide = HeroSlide::findOrFail($id);
        
        // Remove 'storage/' prefix before checking disk
        $path = str_replace('storage/', '', $slide->media_path);
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        
        $slide->delete();
        return back()->with('success', 'Slide deleted successfully!');
    }

    public function moveHeroSlideUp($id)
    {
        $slide = HeroSlide::findOrFail($id);
        if ($slide->sort_order > 1) {
            $prev = HeroSlide::where('sort_order', '<', $slide->sort_order)
                ->orderBy('sort_order', 'desc')->first();
            if ($prev) {
                $temp = $slide->sort_order;
                $slide->sort_order = $prev->sort_order;
                $prev->sort_order = $temp;
                $slide->save();
                $prev->save();
            }
        }
        return back();
    }

    public function moveHeroSlideDown($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $next = HeroSlide::where('sort_order', '>', $slide->sort_order)
            ->orderBy('sort_order', 'asc')->first();
        if ($next) {
            $temp = $slide->sort_order;
            $slide->sort_order = $next->sort_order;
            $next->sort_order = $temp;
            $slide->save();
            $next->save();
        }
        return back();
    }

    // --- OOTD Inspirations Management ---

    public function ootdInspirations()
    {
        $ootds = OotdInspiration::with('product')->orderBy('sort_order')->get();
        $products = Product::orderBy('name')->get();
        return view('admin.ootd_inspirations', compact('ootds', 'products'));
    }

    public function storeOotdInspiration(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'product_id' => 'required|exists:products,id',
            'image_upload' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $file = $request->file('image_upload');
        $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/ootd'), $fileName);
        $imagePath = 'images/ootd/' . $fileName;

        OotdInspiration::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'product_id' => $request->product_id,
            'image_url' => $imagePath,
            'sort_order' => OotdInspiration::max('sort_order') + 1,
        ]);

        return back()->with('success', 'OOTD Inspiration added successfully!');
    }

    public function updateOotdInspiration(Request $request, $id)
    {
        $ootd = OotdInspiration::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'product_id' => 'required|exists:products,id',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $ootd->image_url;
        if ($request->hasFile('image_upload')) {
            $file = $request->file('image_upload');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/ootd'), $fileName);
            $imagePath = 'images/ootd/' . $fileName;

            if (file_exists(public_path($ootd->image_url))) {
                unlink(public_path($ootd->image_url));
            }
        }

        $ootd->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'product_id' => $request->product_id,
            'image_url' => $imagePath,
        ]);

        return back()->with('success', 'OOTD Inspiration updated successfully!');
    }

    public function deleteOotdInspiration($id)
    {
        $ootd = OotdInspiration::findOrFail($id);
        if (file_exists(public_path($ootd->image_url))) {
            unlink(public_path($ootd->image_url));
        }
        $ootd->delete();
        return back()->with('success', 'OOTD Inspiration deleted successfully!');
    }

    public function moveOotdInspirationUp($id)
    {
        $ootd = OotdInspiration::findOrFail($id);
        if ($ootd->sort_order > 1) {
            $prev = OotdInspiration::where('sort_order', '<', $ootd->sort_order)->orderBy('sort_order', 'desc')->first();
            if ($prev) {
                $temp = $ootd->sort_order;
                $ootd->sort_order = $prev->sort_order;
                $prev->sort_order = $temp;
                $ootd->save();
                $prev->save();
            }
        }
        return back();
    }

    public function moveOotdInspirationDown($id)
    {
        $ootd = OotdInspiration::findOrFail($id);
        $next = OotdInspiration::where('sort_order', '>', $ootd->sort_order)->orderBy('sort_order', 'asc')->first();
        if ($next) {
            $temp = $ootd->sort_order;
            $ootd->sort_order = $next->sort_order;
            $next->sort_order = $temp;
            $ootd->save();
            $next->save();
        }
        return back();
    }

    public function aboutSettings()
    {
        $setting = \App\Models\AboutSetting::first() ?? new \App\Models\AboutSetting();
        return view('admin.about_settings', compact('setting'));
    }

    public function updateAboutSettings(Request $request)
    {
        $request->validate([
            'subtitle' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'paragraph_1' => 'nullable|string',
            'paragraph_2' => 'nullable|string',
        ]);

        $setting = \App\Models\AboutSetting::first() ?? new \App\Models\AboutSetting();
        $setting->fill($request->only([
            'subtitle', 'title', 'description', 'paragraph_1', 'paragraph_2'
        ]));
        $setting->save();

        return back()->with('success', 'About page settings updated successfully!');
    }

    public function pageHeaders()
    {
        $headers = \Illuminate\Support\Facades\Schema::hasTable('page_headers') ? PageHeader::all()->keyBy('page_name') : collect();
        
        $pages = [
            'new-in' => 'New In',
            'shop' => 'Shop (Collections)',
            'sale' => 'Sale',
            'lookbook' => 'Lookbook'
        ];

        return view('admin.page_headers', compact('headers', 'pages'));
    }

    public function updatePageHeader(Request $request, $pageName)
    {
        $request->validate([
            'subtitle' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        PageHeader::updateOrCreate(
            ['page_name' => $pageName],
            [
                'subtitle' => $request->subtitle,
                'title' => $request->title,
                'description' => $request->description,
            ]
        );

        return back()->with('success', 'Page header for ' . $pageName . ' updated successfully!');
    }
}
