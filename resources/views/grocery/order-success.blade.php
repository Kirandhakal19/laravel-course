<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #197443; color: white; padding: 22px 8%; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        
        .container { flex: 1; padding: 60px 8%; max-width: 600px; margin: 0 auto; text-align: center; }
        .success-icon { font-size: 80px; color: #197443; margin-bottom: 20px; animation: pop 0.5s ease-out; }
        h1 { color: #197443; margin-bottom: 10px; }
        p { color: #666; font-size: 18px; margin-bottom: 30px; }
        
        .order-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: left; margin-bottom: 30px; }
        .order-box p { margin: 10px 0; font-size: 16px; color: #26352a; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; }
        
        .btn-home { display: inline-block; background: #197443; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 18px; transition: 0.2s; }
        .btn-home:hover { background: #145c34; }
        
        @keyframes pop {
            0% { transform: scale(0); opacity: 0; }
            80% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

<header>
    <h1>🥬 FreshMart</h1>
</header>

<div class="container">
    <div class="success-icon">✅</div>
    <h1>Order Placed Successfully!</h1>
    <p>Thank you for shopping with FreshMart. We are preparing your order.</p>

    <div class="order-box">
        <p><strong>Order ID:</strong> #{{ $order->id }}</p>
        <p><strong>Total Amount:</strong> Rs. {{ number_format($order->total, 2) }}</p>
        <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
        <p><strong>Delivery Address:</strong> {{ $order->address }}</p>
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
    </div>

    <a href="{{ route('grocery.home') }}" class="btn-home">Continue Shopping</a>
</div>

</body>
</html>