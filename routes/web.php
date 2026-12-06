<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');

Route::get('/clear-views', function() {
    Artisan::call('view:clear');
    return 'Views cleared';
});

Route::get('/product/{slug}', [HomeController::class, 'productDetail'])->name('product.detail');
Route::post('/product/{product}/review', [ProductReviewController::class, 'store'])->name('product.review.store')->middleware('auth');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/new-in', [HomeController::class, 'newIn'])->name('new-in');
    Route::get('/sale', [HomeController::class, 'sale'])->name('sale');
    Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/lookbook', [HomeController::class, 'lookbook'])->name('lookbook');
Route::get('/lookbook/{slug}', [HomeController::class, 'lookbookDetail'])->name('lookbook.detail');
Route::get('/blog/{slug}', [HomeController::class, 'postDetail'])->name('post.detail');

// Language Route
Route::get('/lang/{lang}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// API-like routes for JS features
Route::get('/api/search', [HomeController::class, 'searchApi'])->name('api.search');
Route::post('/api/shipping-rates', [CheckoutController::class, 'shippingRatesApi'])->name('api.shipping-rates');
Route::get('/api/biteship/search-areas', [CheckoutController::class, 'searchAreas']);

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-promo', [CartController::class, 'applyPromo'])->name('cart.promo.apply');
Route::post('/cart/remove-promo', [CartController::class, 'removePromo'])->name('cart.promo.remove');

// Wishlist Routes
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Checkout Routes
Route::post('/checkout/init', [CheckoutController::class, 'init'])->name('checkout.init');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/mark-paid/{id}', [CheckoutController::class, 'markPaid'])->name('checkout.mark_paid');
Route::post('/webhook/cashi', [CheckoutController::class, 'webhookCashi'])->name('webhook.cashi');

// Track Order Routes
Route::get('/track', [TrackOrderController::class, 'index'])->name('track.index');
Route::post('/track', [TrackOrderController::class, 'process'])->name('track.process');
Route::get('/track/status', [TrackOrderController::class, 'show'])->name('track.show');

// Admin Panel Routes (guarded by admin middleware)
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Category Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories/store', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::post('/categories/update/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::post('/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    Route::post('/categories/move-up/{id}', [AdminController::class, 'moveCategoryUp'])->name('admin.categories.move-up');
    Route::post('/categories/move-down/{id}', [AdminController::class, 'moveCategoryDown'])->name('admin.categories.move-down');
    
    // Product Management
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::post('/products/update/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::post('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::post('/products/toggle-stock/{id}', [AdminController::class, 'toggleStock'])->name('admin.products.toggle_stock');
    
    // Reports
    Route::get('/reports/sales', [AdminController::class, 'salesReport'])->name('admin.reports.sales');
    

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/update/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update');
    Route::post('/orders/{id}/generate-resi', [AdminController::class, 'generateResi'])->name('admin.orders.generate_resi');
    Route::get('/orders/{id}/print-label', [AdminController::class, 'printLabel'])->name('admin.orders.print_label');


    // Lookbooks
    Route::get('/lookbooks', [AdminController::class, 'lookbooks'])->name('admin.lookbooks');
    Route::post('/lookbooks', [AdminController::class, 'storeLookbook'])->name('admin.lookbooks.store');
    Route::post('/lookbooks/{id}', [AdminController::class, 'updateLookbook'])->name('admin.lookbooks.update');
    Route::post('/lookbooks/{id}/delete', [AdminController::class, 'deleteLookbook'])->name('admin.lookbooks.delete');
    Route::post('/lookbooks/{id}/move-up', [AdminController::class, 'moveLookbookUp'])->name('admin.lookbooks.move-up');
    Route::post('/lookbooks/{id}/move-down', [AdminController::class, 'moveLookbookDown'])->name('admin.lookbooks.move-down');
    
    // OOTD Inspirations
    Route::get('/ootd-inspirations', [AdminController::class, 'ootdInspirations'])->name('admin.ootd_inspirations');
    Route::post('/ootd-inspirations', [AdminController::class, 'storeOotdInspiration'])->name('admin.ootd_inspirations.store');
    Route::post('/ootd-inspirations/{id}', [AdminController::class, 'updateOotdInspiration'])->name('admin.ootd_inspirations.update');
    Route::post('/ootd-inspirations/{id}/delete', [AdminController::class, 'deleteOotdInspiration'])->name('admin.ootd_inspirations.delete');
    Route::post('/ootd-inspirations/{id}/move-up', [AdminController::class, 'moveOotdInspirationUp'])->name('admin.ootd_inspirations.move-up');
    Route::post('/ootd-inspirations/{id}/move-down', [AdminController::class, 'moveOotdInspirationDown'])->name('admin.ootd_inspirations.move-down');
    
    // Blog Posts Management
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts');
    Route::post('/posts/store', [AdminController::class, 'storePost'])->name('admin.posts.store');
    Route::post('/posts/update/{id}', [AdminController::class, 'updatePost'])->name('admin.posts.update');
    Route::post('/posts/delete/{id}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');

    // Promo Management
    Route::get('/promos', [AdminController::class, 'promos'])->name('admin.promos');
    Route::post('/promos/store', [AdminController::class, 'storePromo'])->name('admin.promos.store');
    Route::post('/promos/update/{id}', [AdminController::class, 'updatePromo'])->name('admin.promos.update');
    Route::post('/promos/delete/{id}', [AdminController::class, 'deletePromo'])->name('admin.promos.delete');

    // Review Management
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
    Route::post('/reviews/store', [AdminController::class, 'storeReview'])->name('admin.reviews.store');
    Route::post('/reviews/{id}/update', [AdminController::class, 'updateReview'])->name('admin.reviews.update');
    Route::post('/reviews/{id}/delete', [AdminController::class, 'deleteReview'])->name('admin.reviews.delete');
    Route::post('/reviews/{id}/toggle-featured', [AdminController::class, 'toggleFeaturedReview'])->name('admin.reviews.toggle_featured');

    // Page Header Management
    Route::get('/about-settings', [AdminController::class, 'aboutSettings'])->name('admin.about_settings');
    Route::post('/about-settings', [AdminController::class, 'updateAboutSettings'])->name('admin.about_settings.update');
    
    Route::get('/page-headers', [AdminController::class, 'pageHeaders'])->name('admin.page_headers');
    Route::post('/page-headers/{pageName}/update', [AdminController::class, 'updatePageHeader'])->name('admin.page_headers.update');

    // Hero Slider Management
    Route::get('/hero-slides', [AdminController::class, 'heroSlides'])->name('admin.hero_slides');
    Route::post('/hero-slides/store', [AdminController::class, 'storeHeroSlide'])->name('admin.hero_slides.store');
    Route::post('/hero-slides/delete/{id}', [AdminController::class, 'deleteHeroSlide'])->name('admin.hero_slides.delete');
    Route::post('/hero-slides/move-up/{id}', [AdminController::class, 'moveHeroSlideUp'])->name('admin.hero_slides.move-up');
    Route::post('/hero-slides/move-down/{id}', [AdminController::class, 'moveHeroSlideDown'])->name('admin.hero_slides.move-down');
});
