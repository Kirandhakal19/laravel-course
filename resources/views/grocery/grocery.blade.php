<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart | Grocery Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f9f5;
            color: #26352a;
        }

        header {
            background: #197443;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            margin: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .hero {
            padding: 55px 8%;
            background: #e4f4d8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            flex-wrap: wrap;
        }

        .hero h2 {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.6;
        }

        .hero a, .product button {
            display: inline-block;
            background: #197443;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .hero-icon {
            font-size: 100px;
        }

        .container {
            padding: 35px 8%;
        }

        .search {
            width: 100%;
            max-width: 450px;
            padding: 13px;
            border: 1px solid #ccd5ca;
            border-radius: 8px;
            margin-bottom: 25px;
            display: block;
        }

        /* =====================================================
           PRODUCTS GRID & CARDS
           ===================================================== */
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 22px;
        }

        .product {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 12px #0000000c;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* The box that holds the image */
        .product .emoji {
            font-size: 65px;
            background: #f9fbf8;
            padding: 10px;
            border-radius: 10px;
            height: 180px; /* Taller box for portrait/passport pictures */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 15px;
            border: 1px solid #edf2ea;
        }

        /* The actual image */
        .product .emoji img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain; /* Keeps the whole picture visible without cropping */
            border-radius: 6px;
            transition: transform 0.5s ease;
        }

        .product h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
        }

        .product p {
            margin: 0 0 15px 0;
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }

        .price {
            color: #197443;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* =====================================================
           CATEGORY BAR
           ===================================================== */
        .category-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .category-pill {
            background: white;
            color: #26352a;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            white-space: nowrap;
            border: 2px solid #e0e7dd;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .category-pill:hover {
            border-color: #197443;
            color: #197443;
            transform: translateY(-2px);
        }

        .category-pill.active {
            background: #197443;
            color: white;
            border-color: #197443;
            box-shadow: 0 4px 12px rgba(25, 116, 67, 0.3);
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #173d29;
            color: white;
            margin-top: 35px;
        }

        /* =====================================================
           FRESHMART ANIMATIONS
           ===================================================== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .product {
            animation: fadeUp 0.6s ease-out both;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product:nth-child(1) { animation-delay: 0.05s; }
        .product:nth-child(2) { animation-delay: 0.10s; }
        .product:nth-child(3) { animation-delay: 0.15s; }
        .product:nth-child(4) { animation-delay: 0.20s; }
        .product:nth-child(5) { animation-delay: 0.25s; }
        .product:nth-child(6) { animation-delay: 0.30s; }
        .product:nth-child(7) { animation-delay: 0.35s; }
        .product:nth-child(8) { animation-delay: 0.40s; }

        .product:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(25, 116, 67, 0.18);
        }

        .product:hover .emoji img {
            transform: scale(1.08);
        }

        .product button {
            transition: background 0.25s ease, transform 0.15s ease;
            width: 100%;
        }

        .product button:hover {
            background: #145c34;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 116, 67, 0.25);
        }

        .product button:active {
            transform: scale(0.97);
        }

        @keyframes heroFade {
            from { opacity: 0; transform: translateX(-20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .hero > div:first-child {
            animation: heroFade 0.8s ease-out both;
        }

        @keyframes cartBounce {
            0%, 100% { transform: scale(1); }
            50%      { transform: scale(1.2); }
        }

        #cart-count {
            display: inline-block;
            transition: color 0.2s;
            margin-top: 30px;
        }

        #cart-count.bump {
            animation: cartBounce 0.4s ease;
            color: #197443;
            font-weight: bold;
        }

        @media (prefers-reduced-motion: reduce) {
            .product, .hero > div:first-child, #cart-count.bump {
                animation: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 600px) {
            .hero h2 { font-size: 30px; }
            nav a { margin-left: 0; margin-right: 12px; }
        }
    </style>
</head>
<body>

<header>
    <h1>🥬 FreshMart</h1>
    <nav>
        <a href="/">Home</a>
        <a href="#products">Products</a>
        <a href="#contact">Contact</a>
        <a href="#products">🛒 Cart</a>
    </nav>
</header>

<section class="hero">
    <div>
        <h2>Fresh groceries,<br>delivered with care!</h2>
        <p>Shop fresh fruits, vegetables and everyday essentials.</p>
        <a href="#products">Shop Now →</a>
    </div>
    <div class="hero-icon">🛒🥦🍎</div>
</section>

<main class="container" id="products">
    <h2>Our Popular Products</h2>
    <p>Fresh picks for your everyday needs.</p>

    <!-- Category Filter Bar -->
    <div class="category-bar">
        <a href="{{ route('grocery.home') }}" class="category-pill {{ !request('category') || request('category') == 'all' ? 'active' : '' }}">
            All Products
        </a>
        
        @foreach($categories as $cat)
            <a href="{{ route('grocery.home', ['category' => $cat]) }}" 
               class="category-pill {{ request('category') == $cat ? 'active' : '' }}">
                {{ ucwords($cat) }}
            </a>
        @endforeach
    </div>

    <input
        class="search"
        id="search"
        type="search"
        placeholder="Search for groceries..."
        oninput="searchProducts()"
    >

    <div class="products">
        @forelse($products as $product)
                        <a href="{{ route('product.show', $product) }}" class="product" style="text-decoration: none; color: inherit;">
                <div class="emoji">
                    @if($product->image)
                        <img
                            src="{{ asset($product->image) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >
                    @else
                        {{ $product->emoji ?: '🛒' }}
                    @endif
                </div>

                <h3>{{ $product->name }}</h3>

                <p>{{ \Illuminate\Support\Str::limit($product->description, 60) }}</p>

                @if($product->has_discount)
                    <p style="text-decoration:line-through;color:#888;margin:0; font-size:14px;">
                        Rs. {{ number_format($product->price, 2) }}
                    </p>
                    <p class="price">
                        Rs. {{ number_format($product->discounted_price, 2) }}
                        <small style="color:#197443; font-size: 13px;">({{ (int)$product->discount }}% off)</small>
                    </p>
                @else
                    <p class="price">Rs. {{ number_format($product->price, 2) }}</p>
                @endif

                @if($product->is_in_stock)
                   <form action="{{ route('cart.add', $product) }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit">Add to Cart</button>
                </form>
                @else
                    <p style="color:#c0392b;font-weight:bold;margin-top:15px;">Out of Stock</p>
                @endif
            </a>
        @empty
            <p style="grid-column: 1/-1;text-align:center;color:#666;">
                No products available yet. Please check back soon!
            </p>
        @endforelse
    </div>

    <h3 id="cart-count">🛒 Cart: 0 items</h3>
</main>

<footer id="contact">
    <p>FreshMart Grocery Store</p>
    <p>Fresh food for every home ❤️</p>
    <p>© 2026 FreshMart.website.</p>
</footer>

<script>
    let cartCount = 0;

    function addToCart(product) {
        cartCount++;
        const cartEl = document.getElementById('cart-count');
        if (!cartEl) return;
        
        cartEl.textContent = '🛒 Cart: ' + cartCount + ' items';

        cartEl.classList.remove('bump');
        void cartEl.offsetWidth;
        cartEl.classList.add('bump');
    }

    function searchProducts() {
        const query = document.getElementById('search').value.toLowerCase();

        document.querySelectorAll('.product').forEach(product => {
            product.style.display =
                product.textContent.toLowerCase().includes(query)
                    ? ''
                    : 'none';
        });
    }
</script>

</body>
</html>