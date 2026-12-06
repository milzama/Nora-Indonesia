<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $size = $request->input('size');
        $color = $request->input('color');

        $availableStock = $product->stock;
        $productColor = null;
        
        if ($color) {
            $productColor = \App\Models\ProductColor::where('product_id', $id)->where('name', $color)->first();
            if ($productColor) {
                $availableStock = $productColor->stock;
            }
        }

        if ($availableStock < $quantity) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Insufficient stock available.'], 400);
            }
            return back()->with('error', 'Insufficient stock available.');
        }

        $cart = session()->get('cart', []);
        
        // Create a unique key for the cart item based on id, size, and color
        $cartKey = $id;
        if ($size) $cartKey .= '_' . \Illuminate\Support\Str::slug($size);
        if ($color) $cartKey .= '_' . \Illuminate\Support\Str::slug($color);

        // We also need the specific color image if selected
        $image = $product->image;
        if ($productColor && $productColor->image) {
            $image = $productColor->image;
        }

        if (isset($cart[$cartKey])) {
            $newQty = $cart[$cartKey]['quantity'] + $quantity;
            if ($availableStock < $newQty) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot add more items. Exceeds available stock.'], 400);
                }
                return back()->with('error', 'Cannot add more items. Exceeds available stock.');
            }
            $cart[$cartKey]['quantity'] = $newQty;
        } else {
            $cart[$cartKey] = [
                'product_id' => $id,
                'name' => $product->name,
                'price' => $product->actual_price,
                'quantity' => $quantity,
                'image' => $image,
                'slug' => $product->slug,
                'size' => $size,
                'color' => $color,
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => 'Product added to cart successfully!',
                'cart_count' => count($cart),
                'cart_key' => $cartKey
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, $id)
    {
        $quantity = $request->input('quantity');

        if ($quantity <= 0) {
            return $this->remove($id);
        }

        $cart = session()->get('cart', []);
        
        if (!isset($cart[$id])) {
            return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
        }

        $productId = $cart[$id]['product_id'] ?? $id;
        $product = Product::findOrFail($productId);
        $color = $cart[$id]['color'] ?? null;
        
        $availableStock = $product->stock;
        if ($color) {
            $productColor = \App\Models\ProductColor::where('product_id', $productId)->where('name', $color)->first();
            if ($productColor) {
                $availableStock = $productColor->stock;
            }
        }

        if ($availableStock < $quantity) {
            return back()->with('error', 'Insufficient stock. Only ' . $availableStock . ' items available.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }

    public function applyPromo(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string'
        ]);

        $code = strtoupper($request->promo_code);
        $promo = Promo::where('code', $code)->where('is_active', true)->first();

        if (!$promo) {
            return back()->with('error', 'Invalid or inactive promo code.');
        }

        session()->put('promo', [
            'code' => $promo->code,
            'type' => $promo->type,
            'value' => $promo->value,
        ]);

        return back()->with('success', 'Promo code applied successfully!');
    }

    public function removePromo()
    {
        session()->forget('promo');
        return back()->with('success', 'Promo code removed.');
    }
}
