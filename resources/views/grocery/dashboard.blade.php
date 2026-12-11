<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        
        /* HEADER WITH LOGO */
        header { background: #197443; color: white; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .logo-container { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .logo-container img { height: 40px; border-radius: 6px; }
        .logo-container span { font-size: 22px; font-weight: bold; }
        
        nav { display: flex; align-items: center; gap: 20px; }
        nav a { color: white; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        
        .logout-btn { background: #c0392b; padding: 8px 15px; border-radius: 6px; border: none; color: white; cursor: pointer; font-weight: bold; font-size: 14px; }
        
        /* MAIN LAYOUT */
        .container { padding: 40px 8%; max-width: 1100px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; }
        
        /* SIDEBAR */
        .sidebar { flex: 1; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: fit-content; min-width: 250px; }
        .sidebar h2 { margin-top: 0; margin-bottom: 20px; font-size: 20px; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a { text-decoration: none; color: #26352a; font-weight: bold; display: block; padding: 12px; border-radius: 6px; transition: 0.2s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #e4f4d8; color: #197443; }
        
        /* MAIN CONTENT */
        .main-content { flex: 2.5; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); min-width: 300px; }
        .main-content h1 { margin-top: 0; margin-bottom: 10px; }
        .welcome-text { color: #666; margin-bottom: 30px; }
        
        /* ORDER CARDS */
        .order-card { border: 1px solid #edf2ea; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .order-header { display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 10px; }
        .status-pending { color: #d39e00; }
        .status-processing { color: #004085; }
        .status-delivered { color: #197443; }
        
        /* BUTTONS */
        .btn { display: inline-block; background: #197443; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 10px; }
        .btn-outline { background: transparent; color: #197443; border: 2px solid #197443; }
    </style>
</head>
<body>

<header>
    <!-- REPLACE src WITH YOUR ACTUAL LOGO PATH -->
    <a href="{{ route('grocery.home') }}" class="logo-container">
        <img src="{{ asset('images/grocery/logo.webp') }}" alt="FreshMart Logo">
        <span>FreshMart</span>
    </a>

    <nav>
        <a href="{{ route('grocery.home') }}">Store Home</a>
        <a href="{{ route('cart.index') }}">🛒 Cart</a>
        <!-- Logout Form -->
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </nav>
</header>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>My Account</h2>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}" class="active">Dashboard</a></li>
            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
            <li><a href="{{ route('profile.edit') }}">Profile Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Welcome back, {{ Auth::user()->name }}! 👋</h1>
        <p class="welcome-text">From your dashboard, you can easily check your recent orders and manage your account details.</p>

        <h3>Recent Orders</h3>
        
        @php
    $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->take(5)->get();
@endphp

@if($orders->isEmpty())
            <p style="color:#666;">You haven't placed any orders yet.</p>
            <a href="{{ route('grocery.home') }}" class="btn">Start Shopping</a>
        @else
            @foreach($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <span>Order #{{ $order->id }}</span>
                        <span class="status-{{ strtolower($order->status) }}">{{ strtoupper($order->status) }}</span>
                    </div>
                    <div style="font-size: 14px; color: #666; margin-bottom: 10px;">
                        Placed on {{ $order->created_at->format('M d, Y') }} | Total: <strong>Rs. {{ number_format($order->total, 2) }}</strong>
                    </div>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline" style="padding: 5px 15px; font-size: 14px;">View Details</a>
                </div>
            @endforeach
            
            <a href="{{ route('orders.index') }}" class="btn" style="margin-top: 10px;">View All Orders</a>
        @endif
    </div>
</div>

</body>
</html>