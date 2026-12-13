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
            padding: 15px 2%;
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
        .product .emoji {
            font-size: 65px;
            background: #f9fbf8;
            padding: 10px;
            border-radius: 10px;
            height: 180px; 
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
            object-fit: contain; 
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
                @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .hero-icon {
            animation: float 6s ease-in-out infinite;
        }
        
        .hero-icon img {
            max-width: 400px;
            width: 100%;
            border-radius: 12px;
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
        .hamburger-btn {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            margin-right: 15px;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: -300px;
            width: 280px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: left 0.3s ease;
            padding: 20px;
            overflow-y: auto;
        }

        .sidebar.open {
            left: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #edf2ea;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            margin: 0;
            color: #197443;
            font-size: 20px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .sidebar-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-links a, .sidebar-links button {
            text-decoration: none;
            color: #26352a;
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.2s;
            display: block;
            width: 100%;
            text-align: left;
            border: none;
            background: transparent;
            font-size: 16px;
            cursor: pointer;
        }

        .sidebar-links a:hover, .sidebar-links button:hover {
            background: #e4f4d8;
            color: #197443;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
        }
        
        .sidebar-overlay.open {
            display: block;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        @media (max-width: 600px) {
            .hero h2 { font-size: 30px; }
            nav a { margin-left: 0; margin-right: 12px; }
        }
    </style>
</head>
<body>

<header>
    <div class="header-left">
        <!-- Hamburger Button -->
        <button class="hamburger-btn" onclick="toggleSidebar()">☰</button>
        
        <!-- Logo -->
        <a href="{{ route('grocery.home') }}">
            <img src="{{ asset('images/grocery/Freshmart.png') }}" alt="FreshMart Logo" style="height: 50px;">
        </a>
    </div>

    <nav>
        <a href="{{ route('grocery.home') }}">Home</a>
        <a href="#products">Products</a>
        <a href="#contact">Contact</a>
        <a href="{{ route('cart.index') }}">🛒 Cart</a>
        
        @auth
            <div class="user-menu" style="display: inline-block; position: relative; margin-left: 20px;">
                <a href="#" id="userMenuBtn" style="cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                    👤 {{ auth()->user()->name }} ▾
                </a>
                
                <div id="userDropdown" style="display: none; position: absolute; right: 0; top: 100%; background: white; min-width: 180px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px; overflow: hidden; z-index: 100; margin-top: 10px;">
                    <a href="{{ route('dashboard') }}" style="display: block; padding: 12px 16px; color: #26352a; text-decoration: none; border-bottom: 1px solid #edf2ea; margin: 0;">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" style="display: block; padding: 12px 16px; color: #26352a; text-decoration: none; border-bottom: 1px solid #edf2ea; margin: 0;">User Profile</a>
                    <a href="{{ route('profile.edit') }}" style="display: block; padding: 12px 16px; color: #26352a; text-decoration: none; border-bottom: 1px solid #edf2ea; margin: 0;">Settings</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="width: 100%; text-align: left; background: #fdf2f2; color: #c0392b; border: none; padding: 12px 16px; cursor: pointer; font-weight: bold;">Logout</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" style="background:white; color:#197443; padding:6px 12px; border-radius:4px; font-weight:bold;">Sign Up</a>
        @endauth
    </nav>
</header>

<!-- SIDEBAR MENU -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Menu</h2>
        <button class="close-btn" onclick="toggleSidebar()">✕</button>
    </div>
    <div class="sidebar-links">
        <a href="{{ route('grocery.home') }}">Home</a>
        <a href="{{ route('grocery.home') }}#products">Shop Products</a>
        <a href="{{ route('cart.index') }}">My Cart</a>
        
        @auth
            <div style="border-top: 1px solid #edf2ea; margin: 10px 0; padding-top: 10px;"></div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile.edit') }}">Profile Settings</a>
                        @if(auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" style="color: #197443; font-weight: bold;">⚙️ Admin Panel</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="color: #c0392b;">Logout</button>
            </form>
        @else
            <div style="border-top: 1px solid #edf2ea; margin: 10px 0; padding-top: 10px;"></div>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Create Account</a>
        @endauth
    </div>
</div>
<section class="hero">
    <div>
        <h2>Fresh groceries,<br>delivered with care!</h2>
        <p>Shop fresh fruits, vegetables and everyday essentials.</p>
        <a href="#products">Shop Now →</a>
    </div>

    <div class="hero-icon">
        <img src="{{ asset('images/grocery/hero-graphic.png') }}" alt="Fresh Groceries">
    </div>
</section>
<!-- FEATURED PRODUCTS -->
@if(isset($featuredProducts) && $featuredProducts->count() > 0)
<section class="container" style="padding-bottom: 0;">
    <h2>⭐ Featured Products</h2>
    <p>Handpicked items just for you.</p>
    <div class="products">
        @foreach($featuredProducts as $product)
            <article class="product">
                <a href="{{ route('product.show', $product) }}" style="text-decoration: none; color: inherit;">
                    <div class="emoji">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                        @else
                            {{ $product->emoji ?: '🛒' }}
                        @endif
                    </div>
                    <h3>{{ $product->name }}</h3>
                </a>
                <p class="price">Rs. {{ number_format($product->discounted_price, 2) }}</p>
                <form action="{{ route('cart.add', $product) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit">Add to Cart</button>
                </form>
            </article>
        @endforeach
    </div>
</section>
@endif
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
            <article class="product">
                <!-- Make only the image and title clickable, not the whole card -->
                <a href="{{ route('product.show', $product) }}" style="text-decoration: none; color: inherit;">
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
                </a>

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
            </article>
        @empty
            <p style="grid-column: 1/-1;text-align:center;color:#666;">
                No products available yet. Please check back soon!
            </p>
        @endforelse
    </div>
</main>
<footer id="contact">
    <p>FreshMart Grocery Store</p>
    <p>Fresh food for every home ❤️</p>
    <p>© 2026 FreshMart.</p>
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
        // Sidebar Toggle
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
        // User Dropdown Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // Toggle display between none and block
                if (userDropdown.style.display === 'none' || userDropdown.style.display === '') {
                    userDropdown.style.display = 'block';
                } else {
                    userDropdown.style.display = 'none';
                }
            });
        }

        // Close dropdown if clicked outside
        window.addEventListener('click', function(e) {
            if (userMenuBtn && !userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>