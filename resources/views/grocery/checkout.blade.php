<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        header { background: #197443; color: white; padding: 22px 8%; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        
        .container { padding: 40px 8%; max-width: 1000px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; }
        
        .checkout-form { flex: 1.5; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .order-summary { flex: 1; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: fit-content; }
        
        h2 { margin-top: 0; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ccd5ca; border-radius: 8px; font-size: 15px; font-family: inherit; }
        
        .btn-submit { width: 100%; background: #197443; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.2s; }
        .btn-submit:hover { background: #145c34; }
        
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; }
        .summary-total { display: flex; justify-content: space-between; font-size: 20px; font-weight: bold; color: #197443; margin-top: 20px; }
        
        .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>

<header>
    <h1>🥬 FreshMart Checkout</h1>
    <nav>
        <a href="{{ route('grocery.home') }}">Back to Store</a>
    </nav>
</header>

<div class="container">
    
    <div class="checkout-form">
        <h2>Delivery Details</h2>
        
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Full Address</label>
                <textarea name="address" rows="3" required placeholder="Street, City, Area..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" required placeholder="98XXXXXXXX">
            </div>
            
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="cod">Cash on Delivery</option>
                    <option value="esewa">eSewa (Mock)</option>
                    <option value="khalti">Khalti (Mock)</option>
                </select>
            </div>
            
            <button type="submit" class="btn-submit">Place Order</button>
        </form>
    </div>

        <div class="order-summary">
        <h2>Order Summary</h2>
        @foreach($cart as $item)
            <div class="summary-item">
                <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                <span>Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
            </div>
        @endforeach
        
        <div class="summary-item">
            <span>Subtotal</span>
            <span>Rs. {{ number_format($subtotal, 2) }}</span>
        </div>
        <div class="summary-item">
            <span>Shipping</span>
            <span>{{ $shipping > 0 ? 'Rs. ' . number_format($shipping, 2) : 'FREE' }}</span>
        </div>
        <div class="summary-total">
            <span>Total</span>
            <span>Rs. {{ number_format($total, 2) }}</span>
        </div>
    </div>

</div>

</body>
</html>