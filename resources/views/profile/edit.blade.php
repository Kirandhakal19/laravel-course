<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | FreshMart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f9f5; color: #26352a; }
        
        /* GREEN HEADER */
        header { background: #197443; color: white; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; }
        .logo-container { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .logo-container img { height: 40px; border-radius: 6px; }
        .logo-container span { font-size: 22px; font-weight: bold; }
        nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        
        /* LAYOUT */
        .container { padding: 40px 8%; max-width: 1100px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; }
        
        /* SIDEBAR */
        .sidebar { flex: 1; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: fit-content; min-width: 250px; }
        .sidebar h2 { margin-top: 0; margin-bottom: 20px; font-size: 20px; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a { text-decoration: none; color: #26352a; font-weight: bold; display: block; padding: 12px; border-radius: 6px; transition: 0.2s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #e4f4d8; color: #197443; }
        
        /* MAIN CONTENT CARDS */
        .main-content { flex: 2.5; min-width: 300px; display: flex; flex-direction: column; gap: 20px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card h3 { margin-top: 0; margin-bottom: 20px; font-size: 20px; border-bottom: 1px solid #edf2ea; padding-bottom: 10px; }
        
        /* OVERRIDE BREEZE DEFAULTS TO MATCH THEME */
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 12px; border: 1px solid #ccd5ca; border-radius: 8px; margin-top: 5px; font-size: 15px;
        }
        input:focus { outline: none; border-color: #197443; box-shadow: 0 0 0 2px rgba(25, 116, 67, 0.2); }
        label { font-weight: bold; font-size: 14px; color: #26352a; }
        
        /* BUTTONS */
        .btn-save { background: #197443; color: white; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold; margin-top: 15px; transition: 0.2s; }
        .btn-save:hover { background: #145c34; }
        
        /* DANGER ZONE (Delete Account) */
        .danger-zone { border: 1px solid #f5c6cb; background: #fff5f5; }
        .danger-zone h3 { color: #c0392b; border-bottom-color: #f5c6cb; }
    </style>
</head>
<body>

<header>
    <a href="/grocery" class="logo-container">
        <img src="{{ asset('images/grocery/logo.svg') }}" alt="FreshMart Logo">
        <span>FreshMart</span>
    </a>
    <nav>
        <a href="/grocery">Store Home</a>
        <a href="/dashboard">Dashboard</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
    </nav>
</header>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>My Account</h2>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
            <li><a href="{{ route('profile.edit') }}" class="active">Profile Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="card">
            <h3>Update Profile Information</h3>
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card">
            <h3>Update Password</h3>
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card danger-zone">
            <h3>Delete Account</h3>
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>

</body>
</html>