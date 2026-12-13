<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | FreshMart</title>

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        
        header {
            background: #197443; color: white; padding: 22px 8%;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 15px;
        }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }

        .container { padding: 40px 8%; max-width: 1200px; margin: 0 auto; }

        /* Breadcrumbs */
        .breadcrumbs { font-size: 14px; color: #666; margin-bottom: 20px; }
        .breadcrumbs a { color: #197443; text-decoration: none; }
        .breadcrumbs a:hover { text-decoration: underline; }

        /* Main Product Layout */
        .product-layout {
            display: flex; gap: 40px; background: white;
            padding: 40px; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            flex-wrap: wrap;
        }

        .product-image {
            flex: 1; min-width: 300px; max-width: 500px;
            background: #f9fbf8; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            padding: 20px; border: 1px solid #edf2ea;
        }
        .product-image img { max-width: 100%; max-height: 400px; object-fit: contain; }
        .product-image .emoji { font-size: 150px; }

        .product-info { flex: 1; min-width: 300px; }
        .product-info h1 { margin: 0 0 10px 0; font-size: 32px; }
        .category-badge {
            display: inline-block; background: #e4f4d8; color: #197443;
            padding: 5px 12px; border-radius: 20px; font-size: 13px;
            font-weight: bold; text-transform: capitalize; margin-bottom: 15px;
        }
        .description { font-size: 16px; line-height: 1.6; color: #555; margin-bottom: 25px; }

        /* Price */
        .price-container { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .old-price { text-decoration: line-through; color: #999; font-size: 20px; }
        .current-price { font-size: 36px; color: #197443; font-weight: bold; }
        .discount-badge { background: #ff4757; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 14px; }

        /* Stock */
        .stock-status { margin-bottom: 25px; font-weight: bold; font-size: 15px; }
        .in-stock { color: #197443; }
        .out-stock { color: #c0392b; }

        /* Quantity & Button */
        .action-row { display: flex; gap: 15px; align-items: center; margin-top: 30px; }
        .qty-selector {
            display: flex; align-items: center; border: 1px solid #ccd5ca;
            border-radius: 8px; overflow: hidden;
        }
        .qty-btn {
            background: #f7f9f5; border: none; padding: 12px 18px;
            font-size: 18px; cursor: pointer; transition: background 0.2s;
        }
        .qty-btn:hover { background: #e4f4d8; }
        .qty-input {
            width: 50px; text-align: center; border: none; border-left: 1px solid #ccd5ca; border-right: 1px solid #ccd5ca;
            font-size: 16px; font-weight: bold; padding: 10px 0;
        }
        .qty-input:focus { outline: none; }

        .btn-add-cart {
            background: #197443; color: white; border: none; padding: 15px 30px;
            font-size: 16px; font-weight: bold; border-radius: 8px;
            cursor: pointer; flex: 1; transition: all 0.3s ease;
        }
        .btn-add-cart:hover { background: #145c34; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(25, 116, 67, 0.3); }
        .btn-add-cart:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }

        /* Related Products */
        .related-section { margin-top: 60px; }
        .related-section h2 { margin-bottom: 20px; font-size: 24px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
        .related-card { background: white; padding: 15px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; box-shadow: 0 3px 12px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .related-card:hover { transform: translateY(-5px); }
        .related-card img { width: 100%; height: 120px; object-fit: contain; margin-bottom: 10px; }
        .related-card .emoji { font-size: 50px; height: 120px; display: flex; align-items: center; justify-content: center; }
        .related-card h4 { margin: 0 0 5px 0; font-size: 15px; }
        .related-card .price { font-size: 16px; }

        footer { text-align: center; padding: 25px; background: #173d29; color: white; margin-top: 50px; }

        @media (max-width: 768px) {
            .product-layout { padding: 20px; }
            .action-row { flex-direction: column; align-items: stretch; }
            .qty-selector { justify-content: center; }
        }
    </style>
</head>
<body>

<header>
    <h1>🥬 FreshMart</h1>
    <nav>
        <a href="{{ route('grocery.home') }}">Home</a>
        <a href="{{ route('grocery.home') }}#products">Products</a>
        <a href="#contact">Contact</a>
        <a href="#">🛒 Cart</a>
    </nav>
</header>

<main class="container">
    
    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <a href="{{ route('grocery.home') }}">Home</a> / 
        <a href="{{ route('grocery.home', ['category' => $product->category]) }}">{{ ucwords($product->category) }}</a> / 
        {{ $product->name }}
    </div>

    <!-- Main Product -->
    <div class="product-layout">
        
        <!-- Left: Image -->
        <div class="product-image">
            @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="emoji">{{ $product->emoji ?: '🛒' }}</div>
            @endif
        </div>

        <!-- Right: Info -->
        <div class="product-info">
            <span class="category-badge">{{ $product->category }}</span>
            <h1>{{ $product->name }}</h1>
            
            <p class="description">{{ $product->description }}</p>

            <div class="price-container">
                @if($product->has_discount)
                    <span class="old-price">Rs. {{ number_format($product->price, 2) }}</span>
                    <span class="current-price">Rs. {{ number_format($product->discounted_price, 2) }}</span>
                    <span class="discount-badge">{{ (int)$product->discount }}% OFF</span>
                @else
                    <span class="current-price">Rs. {{ number_format($product->price, 2) }}</span>
                @endif
            </div>

         <!-- Stock Status & Warning -->
            <div class="stock-status">
                @if($product->is_in_stock)
                    <span class="in-stock">● In Stock ({{ $product->stock }} available)</span>
                    
                    @if($product->stock < 5)
                        <p style="color: #c0392b; font-size: 14px; margin-top: 5px; font-weight: bold;">
                            ⚠️ Only {{ $product->stock }} left in stock - order soon!
                        </p>
                    @endif
                @else
                    <span class="out-stock">● Out of Stock</span>
                @endif
            </div>
                        @auth
                @php
                    $isWishlisted = DB::table('wishlists')->where('user_id', auth()->id())->where('product_id', $product->id)->exists();
                @endphp
                
                <div style="margin-bottom: 15px;">
                    @if($isWishlisted)
                        <form action="{{ route('wishlist.remove', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; cursor: pointer; font-size: 24px; color: #e74c3c;">
                                ❤️ Remove from Wishlist
                            </button>
                        </form>
                    @else
                        <form action="{{ route('wishlist.add', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: none; cursor: pointer; font-size: 24px; color: #999;">
                                🤍 Add to Wishlist
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add', $product) }}" method="POST" class="action-row">
                @csrf
                <div class="qty-selector">
                    <!-- Changed to match your script function names -->
                    <button type="button" class="qty-btn" onclick="decrementQty()">-</button>
                    <input type="number" name="quantity" id="qty" class="qty-input" value="1" min="1" max="{{ $product->stock }}">
                    <button type="button" class="qty-btn" onclick="incrementQty()">+</button>
                </div>
                
                <button type="submit" class="btn-add-cart" {{ $product->is_in_stock ? '' : 'disabled' }}>
                    {{ $product->is_in_stock ? 'Add to Cart' : 'Out of Stock' }}
                </button>
            </form>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <div class="related-section">
        <h2>You might also like</h2>
        <div class="related-grid">
            @foreach($related as $rel)
                <a href="{{ route('product.show', $rel) }}" class="related-card">
                    @if($rel->image)
                        <img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}">
                    @else
                        <div class="emoji">{{ $rel->emoji ?: '🛒' }}</div>
                    @endif
                    <h4>{{ $rel->name }}</h4>
                    <div class="price">Rs. {{ number_format($rel->discounted_price, 2) }}</div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

</main>

<footer id="contact">
    <p>FreshMart Grocery Store</p>
    <p>Fresh food for every home ❤️</p>
    <p>© 2026 FreshMart.</p>
</footer>

<script>
    function incrementQty() {
        let qty = document.getElementById('qty');
        if (parseInt(qty.value) < parseInt(qty.max)) {
            qty.value = parseInt(qty.value) + 1;
        }
    }
    function decrementQty() {
        let qty = document.getElementById('qty');
        if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }
</script>

</body>
</html>