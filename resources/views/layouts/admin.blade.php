
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bitmap</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #ffffff;
            border-right: 1px solid #e8edf5;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: left 0.3s ease;
        }

        .sidebar-logo {
            height: 75px;
            padding: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid #edf0f5;
        }

        .sidebar-logo img {
            max-height: 42px;
            max-width: 180px;
            object-fit: contain;
        }

        .sidebar-menu {
            list-style: none;
            padding: 22px 13px;
            flex: 1;
        }

        .sidebar-menu li {
            margin-bottom: 6px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 15px;
            border-radius: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar-menu a i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-menu a:hover {
            background: #f1f5ff;
            color: #4f46e5;
        }

        .sidebar-menu a.active {
            background: #eef2ff;
            color: #4f46e5;
            font-weight: 600;
            box-shadow: inset 3px 0 #4f46e5;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .top-header {
            min-height: 76px;
            background: #ffffff;
            border-bottom: 1px solid #e8edf5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
            position: sticky;
            top: 0;
            z-index: 500;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .page-heading h2 {
            font-size: 19px;
            font-weight: 600;
            color: #1e293b;
        }

        .page-heading p {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-left: 18px;
            border-left: 1px solid #e8edf5;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }

        .profile-info small {
            display: block;
            font-size: 10px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        /* PAGE CONTENT */
        .page-content {
            padding: 28px 30px;
            flex: 1;
        }

        /* MOBILE OVERLAY */
        .sidebar-overlay {
            display: none;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
                box-shadow: 5px 0 25px rgba(0,0,0,0.08);
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .top-header {
                padding: 12px 16px;
                min-height: 68px;
            }

            .page-heading h2 {
                font-size: 16px;
            }

            .page-content {
                padding: 20px 15px;
            }

            .profile-info {
                display: none;
            }

            .header-right {
                gap: 10px;
            }

            .profile {
                padding-left: 12px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.4);
                z-index: 900;
            }
        }

        @media (max-width: 400px) {
            .page-heading p {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="adminSidebar">

        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Bitmap Logo">
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="#" class="active">
                    <i class="fas fa-th-large"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-folder"></i>
                    Projects
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-user"></i>
                    Clients
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-comment"></i>
                    Testimonials
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-users"></i>
                    Teams
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-blog"></i>
                    Blogs
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-globe"></i>
                    Website
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-gem"></i>
                    Modals
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fas fa-crown"></i>
                    Membership
                </a>
            </li>

            <li>
                <a href="/admin/services"
                   class="{{ request()->is('admin/services') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    Manage Services
                </a>
            </li>
        </ul>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- HEADER -->
        <header class="top-header">

            <div class="header-left">

                <button class="menu-toggle" id="menuToggle" type="button">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="page-heading">
                    <h2>Dashboard</h2>
                    <p>Welcome back to Bitmap Admin Panel</p>
                </div>

            </div>

            <div class="header-right">

    <div class="profile">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>

        <div class="profile-info">
            <strong>Administrator</strong>
            <small>Admin</small>
        </div>
    </div>

    <!-- LOGOUT BUTTON -->
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" style="
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        ">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>

</div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="page-content">
            @yield('content')
        </main>

    </div>

    <!-- MOBILE NAVIGATION -->
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    </script>

</body>
</html>
