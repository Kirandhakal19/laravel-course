<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurture Admin - Maternity Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Quicksand', sans-serif; }
        body { display: flex; background: #fffafb; min-height: 100vh; }
        
        /* --- SIDEBAR --- */
        .sidebar { width: 260px; background: #ffffff; border-right: 2px solid #fce7f3; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 10; }
        .sidebar-logo { padding: 20px; border-bottom: 2px solid #fce7f3; display: flex; justify-content: center; }
        .sidebar-logo h2 { color: #db2777; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        .sidebar-menu { list-style: none; padding: 20px 10px; flex: 1; }
        .sidebar-menu li { margin-bottom: 5px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 15px; padding: 12px 20px; border-radius: 8px; color: #64748b; text-decoration: none; font-weight: 600; transition: 0.3s; font-size: 15px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #fdf2f8; color: #db2777; }
        .sidebar-menu i { width: 20px; text-align: center; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: 260px; flex: 1; display: flex; flex-direction: column; }
        .top-header { background: #db2777; height: 70px; display: flex; justify-content: space-between; align-items: center; padding: 0 30px; color: white; }
        .top-header h2 { font-size: 16px; font-weight: 600; letter-spacing: 1px; }
        .top-header .profile { display: flex; align-items: center; gap: 15px; font-size: 18px; }

        /* --- PAGE CONTENT --- */
        .page-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { color: #831843; font-size: 28px; }
        .page-header p { color: #718096; font-size: 15px; margin-top: 5px; }

        /* --- CARDS --- */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { padding: 25px; border-radius: 12px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .stat-card h4 { font-size: 14px; font-weight: 500; margin-top: 10px; }
        .stat-card h2 { font-size: 32px; font-weight: 800; font-family: 'Poppins'; }
        .stat-card i { font-size: 28px; margin-bottom: 10px; background: rgba(255,255,255,0.2); padding: 10px; border-radius: 8px; }
        
        .bg-pink { background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3); }
        .bg-purple { background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%); box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3); }
        .bg-rose { background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%); box-shadow: 0 4px 15px rgba(244, 63, 94, 0.3); }

        /* --- MANAGEMENT CARD --- */
        .admin-card { background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border-top: 5px solid #db2777; }
        .admin-card h3 { color: #831843; margin-bottom: 20px; font-size: 20px; border-bottom: 2px solid #fce7f3; padding-bottom: 15px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #831843; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #fce7f3; border-radius: 8px; font-size: 15px; background: #fffafb; transition: 0.3s; }
        .form-control:focus { outline: none; border-color: #db2777; background: #ffffff; box-shadow: 0 0 0 3px rgba(219, 39, 119, 0.1); }
        
        .btn-submit { background: #db2777; color: white; padding: 12px 25px; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #be185d; }
        
        .alert-success { background: #fce7f3; color: #831843; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border: 1px solid #fbcfe8; text-align: center; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h2><i class="fas fa-baby"></i> Nurture</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="#" class="active"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="#"><i class="fas fa-calendar"></i> Appointments</a></li>
            <li><a href="#"><i class="fas fa-users"></i> Patients</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="/nurture"><i class="fas fa-globe"></i> View Live Site</a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header class="top-header">
            <h2>Maternity Dashboard</h2>
            <div class="profile">
                <i class="fas fa-moon"></i>
                <i class="fas fa-user-circle"></i>
            </div>
        </header>

        <main class="page-content">
            <!-- HEADER -->
            <div class="page-header">
                <h1>Manage Products</h1>
                <p>Add or remove items for the Nurture store.</p>
            </div>

            <!-- STATS CARDS -->
            <div class="stats-grid">
                <div class="stat-card bg-pink">
                    <div>
                        <i class="fas fa-box"></i>
                        <h4>Total Products</h4>
                    </div>
                    <h2>12</h2>
                </div>
                <div class="stat-card bg-purple">
                    <div>
                        <i class="fas fa-shopping-cart"></i>
                        <h4>Total Orders</h4>
                    </div>
                    <h2>48</h2>
                </div>
                <div class="stat-card bg-rose">
                    <div>
                        <i class="fas fa-heart"></i>
                        <h4>Happy Mothers</h4>
                    </div>
                    <h2>105</h2>
                </div>
            </div>

            <!-- MANAGEMENT FORM -->
            <div class="admin-card">
                <h3>Add New Product</h3>
                
                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                <form action="#" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Organic Baby Lotion" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe the product..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="text" name="price" class="form-control" placeholder="e.g. Rs. 1200" required>
                    </div>
                    <button type="submit" class="btn-submit">Add Product</button>
                </form>
            </div>

        </main>
    </div>

</body>
</html>