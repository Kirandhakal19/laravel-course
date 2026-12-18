<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #1e293b; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #0f172a; color: white; padding: 25px 0; display: flex; flex-direction: column; }
        
        /* Logo Container */
        .sidebar-logo { padding: 0 25px 20px 25px; border-bottom: 1px solid #1e293b; margin-bottom: 10px; }
        .sidebar-logo img { height: 45px; background: white; padding: 5px 10px; border-radius: 6px; width: 100%; object-fit: contain; }
        
        .sidebar a { color: #94a3b8; text-decoration: none; padding: 15px 25px; display: block; font-weight: 500; transition: all 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #197443; color: white; border-left: 4px solid #fff; }
        
        .sidebar .logout { margin-top: auto; background: #ef4444; color: white; text-align: center; margin: 20px; border-radius: 6px; }
        .sidebar .logout:hover { background: #dc2626; }
        
        /* Main Content */
        .main-content { flex: 1; padding: 40px; }
        .page-title { font-size: 28px; margin-bottom: 30px; color: #1e293b; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #197443; }
        .stat-card h3 { font-size: 13px; color: #64748b; text-transform: uppercase; margin-bottom: 10px; }
        .stat-card .value { font-size: 30px; font-weight: bold; color: #0f172a; }
        .stat-card.orange { border-left-color: #f59e0b; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.purple { border-left-color: #8b5cf6; }

        /* Tables */
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); overflow: hidden; margin-bottom: 30px; }
        .card-header { padding: 20px 25px; border-bottom: 1px solid #e2e8f0; font-weight: bold; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 25px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; color: #475569; font-weight: 600; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge.pending { background: #fef3c7; color: #d97706; }
        .badge.paid { background: #dcfce7; color: #16a34a; }
    </style>
</head>
<body>


    <div class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/grocery/Freshmart.png') }}" alt="FreshMart Logo">
        </div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Manage Products</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Manage Orders</a>
        <a href="{{ route('grocery.home') }}" target="_blank">View Storefront ↗</a>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">Shipping Settings</a>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" style="background: none; border: none; color: white; width: 100%; padding: 15px; font-weight: bold; cursor: pointer;">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>