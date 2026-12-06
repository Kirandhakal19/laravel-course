<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | FreshMart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        header { background: #197443; color: white; padding: 22px 8%; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        .container { padding: 40px 8%; max-width: 800px; margin: 0 auto; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #197443; margin-top: 0; }
        .btn { display: inline-block; background: #197443; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <h1>🥬 FreshMart Dashboard</h1>
    <nav>
        <a href="{{ route('grocery.home') }}">Back to Store</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
    </nav>
</header>

<div class="container">
    <div class="card">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>This is your personal dashboard. From here, you can view your orders and manage your account.</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        
        <a href="{{ route('grocery.home') }}" class="btn">Start Shopping</a>
    </div>
</div>

</body>
</html>