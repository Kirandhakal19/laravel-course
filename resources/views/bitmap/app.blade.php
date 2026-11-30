<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitmap IT Solution</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font for that modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bitmap.css') }}?v=10">
</head>
<body id="top">

        <!-- HEADER -->
    <header class="bitmap-header">
        <div class="container header-inner" style="display: flex; align-items: center; justify-content: space-between; height: 80px;">
            
            <!-- 1. LOGO (Left) -->
            <div class="logo">
                <a href="/bitmap">
                    <img src="{{ asset('images/logo.png') }}" alt="Bitmap Logo" style="height: 45px;">
                </a>
            </div>
            
            <!-- 2. MOBILE MENU TOGGLE -->
            <div class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </div>

            <!-- 3. NAVIGATION (Center) -->
            <nav class="main-nav" id="mainNav" style="display: flex; justify-content: center; align-items: center; flex-grow: 1;">
                <ul style="display: flex; flex-direction: row; gap: 30px; list-style: none; margin: 0; padding: 0;">
                    <li><a href="#top" style="text-decoration: none; color: #1e293b; font-weight: 600;">Home</a></li>
                    <li><a href="#about" style="text-decoration: none; color: #1e293b; font-weight: 600;">About Us</a></li>
                    <li><a href="#services" style="text-decoration: none; color: #1e293b; font-weight: 600;">Services</a></li>
                    <li><a href="#projects" style="text-decoration: none; color: #1e293b; font-weight: 600;">Projects</a></li>
                    <li><a href="#blogs" style="text-decoration: none; color: #1e293b; font-weight: 600;">Blogs</a></li>
                    <li><a href="#contact" style="text-decoration: none; color: #1e293b; font-weight: 600;">Contact Us</a></li>
                </ul>
            </nav>
            
            <!-- 4. DISCOUNT BUTTON (Right Corner) -->
            <div class="header-cta" style="margin-left: auto;">
                <a href="/discount" style="background-color: #1e3a8a; color: white; padding: 12px 24px; border-radius: 30px; font-weight: 700; font-size: 14px; text-decoration: none; white-space: nowrap; transition: 0.3s;">
                    Get 10% Discount
                </a>
            </div>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
     <style>
    /* FORCE FOOTER STYLES */
    #main-footer {
        background-color: #0b1120 !important;
        color: #94a3b8 !important;
        padding: 80px 0 30px !important;
        border-top: 4px solid #3b82f6 !important;
        width: 100% !important;
        display: block !important;
    }
    #main-footer .container.footer-grid {
        display: grid !important;
        grid-template-columns: 2fr 1fr 1fr 1.5fr !important;
        gap: 40px !important;
        max-width: 1200px !important;
        margin: 0 auto 50px auto !important;
        padding: 0 20px !important;
    }
    #main-footer .footer-col h4 {
        color: #ffffff !important;
        font-size: 18px !important;
        margin-bottom: 25px !important;
        font-weight: 700 !important;
        border-bottom: 2px solid #3b82f6;
        padding-bottom: 10px;
    }
    #main-footer .footer-col p,
    #main-footer .contact-list li {
        color: #94a3b8 !important;
        font-size: 15px !important;
        line-height: 1.8 !important;
    }
    #main-footer .footer-col ul {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    #main-footer .footer-col ul li {
        margin-bottom: 12px !important;
    }
    #main-footer .footer-col ul li a {
        color: #94a3b8 !important;
        text-decoration: none !important;
        font-size: 15px !important;
    }
    #main-footer .footer-col ul li a:hover {
        color: #3b82f6 !important;
    }
    #main-footer .social-links a {
        display: inline-flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 40px !important;
        height: 40px !important;
        background-color: #1e293b !important;
        color: #ffffff !important;
        border-radius: 50% !important;
        margin-right: 10px !important;
        text-decoration: none !important;
    }
    #main-footer .contact-list li {
        display: flex !important;
        gap: 15px !important;
        align-items: flex-start !important;
    }
    #main-footer .contact-list i {
        color: #3b82f6 !important;
        margin-top: 5px !important;
    }
    #main-footer .footer-bottom {
        text-align: center !important;
        border-top: 1px solid #1e293b !important;
        padding-top: 25px !important;
        max-width: 1200px !important;
        margin: 0 auto !important;
    }
</style>
    <footer id="main-footer" class="bitmap-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="logo" style="margin-bottom: 20px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Bitmap Logo" style="height: 40px;">
                </div>
                <p>BITS is a creatively driven integrated Business Consulting, Advertising agency and IT company located in Narayangarh.</p>
                <div class="social-links" style="margin-top: 20px;">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Useful Links</h4>
                <ul>
                    <li><a href="#top">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#projects">Portfolio</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Our Services</h4>
                <ul>
                    <li><a href="#services">Web Development</a></li>
                    <li><a href="#services">Graphic Design</a></li>
                    <li><a href="#services">Digital Marketing</a></li>
                    <li><a href="#services">IT Consultancy</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Contact Info</h4>
                <ul class="contact-list">
                    <li><i class="fas fa-map-marker-alt"></i> Narayangarh, Chitwan, Nepal</li>
                    <li><i class="fas fa-phone-alt"></i> +977-0000000000</li>
                    <li><i class="fas fa-envelope"></i> info@bitmapitsolution.com</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} Bitmap I.T Solution Pvt. Ltd. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('navToggle').addEventListener('click', function() {
            document.getElementById('mainNav').classList.toggle('active');
        });
    </script>
</body>
</html>