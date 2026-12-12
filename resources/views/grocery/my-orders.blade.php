<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        header { background: #197443; color: white; padding: 22px 8%; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        
        .container { padding: 40px 8%; max-width: 1000px; margin: 0 auto; }
        h2 { margin-bottom: 20px; }
        
        .order-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .order-header { display: flex; justify-content: space-between; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; margin-bottom: 15px; }
        .order-details p { margin: 5px 0; font-size: 15px; }
        
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-processing { background: #cce5ff; color: #004085; }
        .badge-shipped { background: #d1ecf1; color: #0c5460; }
        .badge-delivered { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        
        .empty-state { text-align: center; padding: 50px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .btn-home { display: inline-block; background: #197443; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 15px; }
    </style>
</head>
<body>

<header>
    <a href="{{ route('grocery.home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: white;">
        <img src="{{ asset('images/grocery/logo.webp') }}" alt="FreshMart Logo" style="height: 40px; width: auto;">
        <span style="font-size: 22px; font-weight: bold;">FreshMart</span>
    </a>
    <nav style="display: flex; align-items: center; gap: 20px;">
        <a href="{{ route('grocery.home') }}">Store Home</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('cart.index') }}">🛒 Cart</a>
    </nav>
</header>

<div class="container">
    <h2>My Orders</h2>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h3>You haven't placed any orders yet.</h3>
            <p style="color:#666;">Go back to the store and add some items to your cart!</p>
            <a href="{{ route('grocery.home') }}" class="btn-home">Start Shopping</a>
        </div>
    @else
        @foreach($orders as $order)
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <strong>Order #{{ $order->id }}</strong>
                        <span style="color: #666; font-size: 14px; margin-left: 10px;">
                            {{ $order->created_at->format('M d, Y h:i A') }}
                        </span>
                    </div>
                    <div>
                        <span class="badge badge-{{ strtolower($order->status) }}">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>
                <div class="order-details">
                    <p><strong>Total Amount:</strong> Rs. {{ number_format($order->total, 2) }}</p>
                    <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
                    <p><strong>Delivery Address:</strong> {{ $order->address }}</p>
                </div>
            </div>
        @endforeach
    @endif
</div>

</body>
</html>