<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function index()
    {
        return view('track.index');
    }

    public function process(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'contact' => 'required|string',
        ]);

        // Clean up the order_id input just in case they added "NORA-"
        $orderIdInput = str_replace('NORA-', '', strtoupper($request->order_id));
        $orderIdInput = (int) $orderIdInput;

        $order = Order::where('id', $orderIdInput)
            ->where(function($query) use ($request) {
                $query->where('customer_email', $request->contact)
                      ->orWhere('customer_phone', $request->contact);
            })
            ->first();

        if (!$order) {
            return back()->with('error', 'Order not found. Please check your Order ID and Email/Phone Number.')->withInput();
        }

        // Store in session so they can view it without having the ID in URL which could be guessed
        session(['tracked_order_id' => $order->id]);
        return redirect()->route('track.show');
    }

    public function show()
    {
        if (!session()->has('tracked_order_id')) {
            return redirect()->route('track.index');
        }

        $order = Order::with('items.product')->findOrFail(session('tracked_order_id'));
        return view('track.show', compact('order'));
    }
}
