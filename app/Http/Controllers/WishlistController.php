<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Display the wishlist page.
     */
    public function index()
    {
        // Get wishlist from session
        $wishlist = session()->get('wishlist', []);
        
        // Fetch products that are in the wishlist
        $products = Product::whereIn('id', $wishlist)->get();

        return view('wishlist', compact('products'));
    }

    /**
     * Toggle a product in the wishlist via AJAX/Fetch API.
     */
    public function toggle(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $wishlist = session()->get('wishlist', []);
        
        $action = 'added';

        // If product is already in wishlist, remove it
        if (in_array($id, $wishlist)) {
            $wishlist = array_filter($wishlist, function($val) use ($id) {
                return $val != $id;
            });
            // Re-index array
            $wishlist = array_values($wishlist);
            $action = 'removed';
        } else {
            // Otherwise add it
            $wishlist[] = (int) $id;
        }

        session()->put('wishlist', $wishlist);

        return response()->json([
            'success' => true,
            'action' => $action,
            'wishlist' => $wishlist,
            'count' => count($wishlist)
        ]);
    }
}
