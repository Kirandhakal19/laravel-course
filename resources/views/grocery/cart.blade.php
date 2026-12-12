<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        header { background: #197443; color: white; padding: 22px 8%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        
        .container { padding: 40px 8%; max-width: 1000px; margin: 0 auto; }
        .container h2 { margin-bottom: 20px; }

        .cart-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .cart-table th, .cart-table td { padding: 15px 20px; text-align: left; border-bottom: 1px solid #edf2ea; }
        .cart-table th { background: #e4f4d8; color: #197443; font-weight: bold; }
        
        .cart-item-img { width: 60px; height: 60px; object-fit: contain; border-radius: 6px; background: #f9fbf8; padding: 5px; }
        
        .qty-form { display: flex; align-items: center; gap: 10px; }
        .qty-input { width: 60px; padding: 8px; border: 1px solid #ccd5ca; border-radius: 6px; text-align: center; }
        .btn-update { background: #666; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; }
        .btn-remove { background: #c0392b; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        
        .cart-summary { margin-top: 30px; text-align: right; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .cart-summary h3 { margin: 0 0 15px 0; font-size: 24px; }
        .cart-summary .total-price { color: #197443; font-size: 32px; font-weight: bold; }
        
        .btn-checkout { display: inline-block; background: #197443; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-size: 18px; font-weight: bold; margin-top: 15px; transition: background 0.2s; }
        .btn-checkout:hover { background: #145c34; }

        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        
        footer { text-align: center; padding: 25px; background: #173d29; color: white; margin-top: 50px; }
    </style>
</head>
<body>

<header>
    <a href="{{ route('grocery.home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: white;">
        <img src="{{ asset('images/grocery/logo.svg') }}" alt="FreshMart Logo" style="height: 40px; width: auto;">
        <span style="font-size: 22px; font-weight: bold;">FreshMart</span>
    </a>
    <nav style="display: flex; align-items: center; gap: 20px;">
        <a href="{{ route('grocery.home') }}">Home</a>
        <a href="{{ route('grocery.home') }}#products">Products</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('cart.index') }}">🛒 Cart</a>
    </nav>
</header>

<main class="container">
    <h2>Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:15px;">
                                @if($item['image'])
                                    <img src="{{ asset($item['image']) }}" class="cart-item-img">
                                @else
                                    <div style="font-size:40px;">{{ $item['emoji'] ?? '🛒' }}</div>
                                @endif
                                <strong>{{ $item['name'] }}</strong>
                            </div>
                        </td>
                        <td>Rs. {{ number_format($item['price'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="qty-form">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="qty-input">
                                <button type="submit" class="btn-update">Update</button>
                            </form>
                        </td>
                        <td><strong>Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}</strong></td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">X</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cart-summary">
            <h3>Grand Total: <span class="total-price">Rs. {{ number_format($total, 2) }}</span></h3>
            <a href="{{ route('checkout.index') }}" class="btn-checkout">Proceed to Checkout</a>
        </div>
    @else
        <div style="text-align:center; padding: 50px; background:white; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 60px; margin-bottom: 20px;">🛒</div>
            <h3>Your cart is empty</h3>
            <p style="color:#666;">Looks like you haven't added anything yet.</p>
            <a href="{{ route('checkout.index') }}" class="btn-checkout">Proceed to Checkout</a>
        </div>
    @endif
</main>

<footer id="contact">
    <p>FreshMart Grocery Store</p>
    <p>Fresh food for every home ❤️</p>
    <p>© 2026 FreshMart.</p>
</footer>

</body>
</html>