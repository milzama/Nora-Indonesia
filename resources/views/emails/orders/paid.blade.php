<x-mail::message>
# Payment Received! 🎉

Hi **{{ $order->customer_name }}**,

Thank you for shopping at NORA! We have successfully received your payment for order **#NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}**.

Your order is now being processed by our team.

### Order Summary:
- **Total Paid:** Rp {{ number_format($order->total_amount, 0, ',', '.') }}
- **Payment Method:** {{ $order->payment_method }}
- **Shipping Address:** {{ $order->shipping_address }}

<x-mail::panel>
**How to Track Your Order:**
You can easily track the progress of your order by visiting our "Track Order" page on the website.

You will need to input your **Email Address** and the **Order ID** below:
- **Order ID:** NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
- **Email:** {{ $order->customer_email }}
</x-mail::panel>

<x-mail::button :url="url('/track')">
Track My Order
</x-mail::button>

If you have any questions, feel free to reply to this email.

Best regards,<br>
**{{ config('app.name') }}**
</x-mail::message>
