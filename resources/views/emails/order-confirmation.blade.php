<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f9f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; }
        .header { color: #197443; font-size: 24px; font-weight: bold; border-bottom: 2px solid #197443; padding-bottom: 10px; }
        .order-info { margin: 20px 0; }
        .order-info p { margin: 8px 0; font-size: 15px; }
        .btn { background: #197443; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">FreshMart Order Confirmation</div>
        <p>Hi {{ $order->user->name ?? 'Customer' }},</p>
        <p>Thank you for shopping with FreshMart! Your order has been received and is being processed.</p>

        <div class="order-info">
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Total Amount:</strong> Rs. {{ number_format($order->total, 2) }}</p>
            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
            <p><strong>Delivery Address:</strong> {{ $order->address }}</p>
        </div>

        <a href="{{ route('orders.index') }}" class="btn">View My Orders</a>
        <p style="margin-top: 30px; color: #888; font-size: 12px;">Thank you for choosing FreshMart!</p>
    </div>
</body>
</html>