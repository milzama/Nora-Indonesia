<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function init(Request $request)
    {
        $request->validate([
            'selected_items' => 'required|array',
        ]);
        
        // Ensure at least one item is selected
        if (empty($request->selected_items)) {
            return back()->with('error', 'Please select at least one item to checkout.');
        }

        session(['checkout_items' => $request->selected_items]);
        return redirect()->route('checkout.index');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $selectedItems = session()->get('checkout_items', []);
        
        // Filter cart based on selected items
        $checkoutCart = array_intersect_key($cart, array_flip($selectedItems));

        if (empty($checkoutCart)) {
            return redirect()->route('shop')->with('error', 'No valid items selected for checkout.');
        }

        return view('checkout', ['cart' => $checkoutCart]);
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        $selectedItems = session()->get('checkout_items', []);
        
        $checkoutCart = array_intersect_key($cart, array_flip($selectedItems));

        if (empty($checkoutCart)) {
            return redirect()->route('shop')->with('error', 'Your checkout session is invalid.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_service' => 'required|string',
            'shipping_cost' => 'required|numeric',
            'payment_method' => 'required|string|in:QRIS,E-Wallet,Cash on Delivery',
            'payment_channel' => 'nullable|string',
        ]);

        // Calculate total
        $totalAmount = 0;
        foreach ($checkoutCart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }
        
        // Calculate Discount
        $discountAmount = 0;
        $promoCode = null;
        if (session()->has('promo')) {
            $promoCode = session('promo.code');
            if (session('promo.type') == 'percent') {
                $discountAmount = $totalAmount * (session('promo.value') / 100);
            } else {
                $discountAmount = session('promo.value');
            }
            if ($discountAmount > $totalAmount) $discountAmount = $totalAmount;
        }
        
        $totalAmount -= $discountAmount;

        // Add shipping cost
        $shippingCost = $request->shipping_cost ?? 0;
        $totalAmount += $shippingCost;

        // Calculate Admin Fee
        $adminFee = 0;
        if ($request->payment_method === 'QRIS') {
            $adminFee = ceil($totalAmount * 0.007);
        } elseif ($request->payment_method === 'E-Wallet') {
            $ewalletFees = [
                'GoPay' => 0.02,
                'ShopeePay' => 0.02,
                'DANA' => 0.015,
                'OVO' => 0.015,
                'QRIS' => 0.007
            ];
            $channel = $request->payment_channel;
            if (isset($ewalletFees[$channel])) {
                $adminFee = round($totalAmount * $ewalletFees[$channel]);
            }
        }
        $totalAmount += $adminFee;

        try {
            DB::beginTransaction();

            // Create Order
            $order = Order::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'admin_fee' => $adminFee,
                'promo_code' => $promoCode,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_channel' => $request->payment_channel,
                'payment_status' => 'pending',
                'notes' => "Courier: " . $request->shipping_service . ($request->notes ? " | Notes: " . $request->notes : ""),
            ]);

            // Create Order Items and update Stock
            foreach ($checkoutCart as $id => $item) {
                $product = Product::findOrFail($item['product_id'] ?? $id);
                $color = $item['color'] ?? null;
                $productColor = null;

                if ($color) {
                    $productColor = \App\Models\ProductColor::where('product_id', $product->id)->where('name', $color)->first();
                }

                $availableStock = $productColor ? $productColor->stock : $product->stock;

                if ($availableStock < $item['quantity']) {
                    throw new \Exception("Product '{$item['name']}' is out of stock.");
                }

                // Decrement stock
                if ($productColor) {
                    $productColor->decrement('stock', $item['quantity']);
                } else {
                    $product->decrement('stock', $item['quantity']);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // Remove only checkout items from cart
            foreach ($selectedItems as $itemId) {
                unset($cart[$itemId]);
            }
            session()->put('cart', $cart);
            
            // Clear checkout items and promo
            session()->forget('checkout_items');
            session()->forget('promo');

            // --- Cashi.id Integration ---
            if (in_array($request->payment_method, ['QRIS', 'E-Wallet'])) {
                $apiKey = env('CASHI_API_KEY');
                
                $payload = [
                    'amount' => $totalAmount,
                    'order_id' => 'NORA-' . $order->id . '-' . time(),
                    'customer_name' => 'NORA INDONESIA', // Mengubah nama pemilik VA menjadi NORA INDONESIA
                ];

                // Map payment channels if necessary (Cashi might accept specific ones)
                if ($request->payment_channel) {
                    $cashiMapping = [
                        'QRIS' => 'QRIS_CUSTOM',
                        'GoPay' => 'QRIS_CUSTOM',
                        'ShopeePay' => 'QRIS_CUSTOM',
                        'DANA' => 'QRIS_CUSTOM',
                        'OVO' => 'QRIS_CUSTOM',
                    ];
                    
                    if (isset($cashiMapping[$request->payment_channel])) {
                        $payload['kode_channel'] = $cashiMapping[$request->payment_channel];
                    }
                }

                try {
                    $response = \Illuminate\Support\Facades\Http::withHeaders([
                        'x-api-key' => $apiKey,
                        'Content-Type' => 'application/json'
                    ])->post('https://cashi.id/api/create-order', $payload);

                    if ($response->successful()) {
                        $cashiData = $response->json();
                        if (isset($cashiData['success']) && $cashiData['success'] == true) {
                            $order->update([
                                'snap_token' => $cashiData['checkout_url'] ?? $cashiData['qrUrl'] ?? 'cashi-payment', // fallback if checkout_url is missing
                                'payment_info' => json_encode($cashiData), // store full response for native UI
                            ]);
                            
                            DB::commit();
                            session()->forget('cart');
                            session()->forget('checkout_items');
                            session()->forget('promo');

                            // Jangan langsung redirect ke Cashi.id, melainkan ke success page Nora
                            return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');
                        }
                    }
                    
                    // Fallback log if not successful
                    \Log::error('Cashi Error: ' . $response->body());
                } catch (\Exception $e) {
                    \Log::error('Cashi Exception: ' . $e->getMessage());
                }
            }

            DB::commit();

            return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order: ' . $e->getMessage())->withInput();
        }
    }

    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        // Auto-cancel if pending for more than 10 minutes (for QRIS/Online payments)
        if ($order->payment_status === 'pending' && in_array($order->payment_method, ['QRIS', 'E-Wallet'])) {
            $expirationTime = $order->created_at->addMinutes(10);
            if (now()->greaterThanOrEqualTo($expirationTime)) {
                $order->update(['payment_status' => 'canceled']);
                // Restock items
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }
        }
        
        // Simple security: check if order belongs to customer if they are logged in,
        // or just let them view it since it is the checkout success page.
        return view('success', compact('order'));
    }

    public function markPaid($id)
    {
        $order = Order::findOrFail($id);
        
        // Simulate payment success callback
        if ($order->payment_status === 'pending') {
            $order->update(['payment_status' => 'paid']);
        }
        
        return redirect()->route('checkout.success', $id)->with('success', 'Payment successful!');
    }

    public function webhookCashi(Request $request)
    {
        $secretKey = env('CASHI_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $signature = $request->header('x-gateway-signature');

        if (!$signature) {
            return response('Missing signature', 401);
        }

        $expected = hash_hmac('sha256', $payload, $secretKey);

        if (!hash_equals($expected, $signature)) {
            return response('Invalid signature', 401);
        }

        $data = json_decode($payload, true);

        if (isset($data['event']) && $data['event'] === 'PAYMENT_SETTLED') {
            $orderIdString = $data['data']['order_id'] ?? '';
            
            // Allow ping/test connection from Cashi.id
            if (strpos($orderIdString, 'TEST-') === 0) {
                return response('Test connection successful', 200);
            }

            $status = $data['data']['status'] ?? '';

            if ($status === 'SETTLED') {
                // Parse original order ID (we sent it as NORA-{id}-{timestamp})
                // Example: NORA-123-1700000000 -> extract 123
                if (preg_match('/^NORA-(\d+)-/', $orderIdString, $matches)) {
                    $orderId = $matches[1];
                    $order = Order::find($orderId);

                    if ($order && $order->payment_status === 'pending') {
                        $order->update(['payment_status' => 'paid']);
                        
                        // Send Email Invoice & Track Order Instructions
                        try {
                            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderPaid($order));
                        } catch (\Exception $e) {
                            \Log::error('Failed to send OrderPaid email: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        return response('OK', 200);
    }

    public function searchAreas(Request $request)
    {
        $query = $request->input('q');
        
        if (empty($query) || strlen($query) < 3) {
            return response()->json(['success' => true, 'areas' => []]);
        }

        try {
            $response = Http::timeout(5)->withHeaders([
                'Authorization' => env('BITESHIP_API_KEY')
            ])->get('https://api.biteship.com/v1/maps/areas', [
                'countries' => 'ID',
                'input' => $query,
                'type' => 'single'
            ]);

            if ($response->successful()) {
                return $response->json();
            }
            
            return response()->json(['success' => false, 'message' => 'Failed to fetch areas from Biteship']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function shippingRatesApi(Request $request)
    {
        $destinationAreaId = $request->destination_area_id; 
        $destinationProvince = $request->destination_province;
        $originPostal = env('RAJAONGKIR_ORIGIN', '50134'); // Semarang Default
        $weight = 1000; 

        if (!$destinationAreaId) {
            return response()->json(['success' => false, 'message' => 'Invalid destination area']);
        }

        try {
            $response = Http::timeout(5)->withHeaders([
                'Authorization' => env('BITESHIP_API_KEY')
            ])->post('https://api.biteship.com/v1/rates/couriers', [
                'origin_postal_code' => intval($originPostal),
                'destination_area_id' => $destinationAreaId,
                'couriers' => 'jne,sicepat,jnt',
                'items' => [
                    [
                        'name' => 'Fashion Item',
                        'weight' => $weight,
                        'value' => 150000
                    ]
                ]
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['pricing'])) {
                $formattedRates = array_map(function($cost) {
                    return [
                        'service' => strtoupper($cost['courier_name']) . ' ' . $cost['courier_service_name'],
                        'cost' => $cost['price'],
                        'etd' => $cost['duration']
                    ];
                }, $data['pricing']);

                return response()->json([
                    'success' => true,
                    'rates' => $formattedRates
                ]);
            }
        } catch (\Exception $e) {
            // Error, proceed to fallback
        }

        // Smart Mock Fallback based on province
        $javaProvinces = ['Jawa Tengah', 'Jawa Barat', 'Jawa Timur', 'DKI Jakarta', 'Banten', 'DI Yogyakarta'];
        $isJava = in_array($destinationProvince, $javaProvinces);
        
        $basePrice = $isJava ? 15000 : 35000;

        return response()->json([
            'success' => true,
            'rates' => [
                ['service' => 'JNE REG', 'cost' => $basePrice, 'etd' => '2-3 Hari'],
                ['service' => 'JNE YES', 'cost' => $basePrice + 15000, 'etd' => '1 Hari'],
                ['service' => 'Sicepat REG', 'cost' => $basePrice - 1000, 'etd' => '2-3 Hari']
            ]
        ]);
    }
}
