<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurture | Premium Maternity Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- RESET & BASICS --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Quicksand', sans-serif; }
        body { background-color: #fffafb; color: #4a4a4a; display: flex; flex-direction: column; min-height: 100vh; }
        h1, h2, h3 { font-weight: 700; color: #2d3748; }
        p { font-family: 'Poppins', sans-serif; font-weight: 300; line-height: 1.8; color: #718096; }

        /* --- HEADER --- */
        header { background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 1000; padding: 0 8%; height: 90px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #fce7f3; }
        .logo { font-size: 28px; font-weight: 700; color: #db2777; display: flex; align-items: center; gap: 10px; }
        nav ul { display: flex; gap: 35px; list-style: none; }
        nav a { color: #4a5568; font-weight: 600; font-size: 15px; transition: 0.3s; text-decoration: none; }
        nav a:hover { color: #db2777; }
        .btn-header { background: #db2777; color: white; padding: 12px 25px; border-radius: 30px; font-weight: 700; transition: 0.3s; text-decoration: none; }
        .btn-header:hover { background: #be185d; transform: translateY(-2px); }

        /* --- HERO SECTION --- */
        .hero { background: #fdf2f8; padding: 100px 8%; display: flex; align-items: center; justify-content: space-between; gap: 50px; }
        .hero-text { width: 50%; }
        .hero-text h1 { font-size: 56px; color: #831843; margin-bottom: 25px; line-height: 1.2; }
        .hero-text p { font-size: 18px; margin-bottom: 40px; color: #9d174d; }
        .btn-hero { background: #db2777; color: white; padding: 16px 40px; border-radius: 30px; font-weight: 700; font-size: 16px; display: inline-block; transition: 0.3s; box-shadow: 0 10px 20px rgba(219, 39, 119, 0.2); text-decoration: none; }
        .btn-hero:hover { background: #be185d; transform: translateY(-3px); box-shadow: 0 15px 25px rgba(219, 39, 119, 0.3); }
        .hero-image { width: 50%; text-align: center; }
        .hero-image img { max-width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

        /* --- ABOUT SECTION --- */
        .about { padding: 100px 8%; background: #ffffff; text-align: center; }
        .section-title { margin-bottom: 60px; }
        .section-title h2 { font-size: 42px; color: #831843; margin-bottom: 15px; }
        .section-title p { font-size: 18px; max-width: 600px; margin: 0 auto; }
        
        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .service-card { background: #fdf2f8; padding: 40px 30px; border-radius: 20px; transition: 0.3s; border: 1px solid #fce7f3; }
        .service-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(219, 39, 119, 0.1); }
        .service-icon { font-size: 40px; color: #db2777; margin-bottom: 20px; }
        .service-card h3 { font-size: 22px; margin-bottom: 15px; color: #831843; }

        /* --- CTA SECTION --- */
        .cta { background: #db2777; padding: 80px 8%; text-align: center; color: white; border-radius: 40px; margin: 0 8% 100px 8%; }
        .cta h2 { font-size: 42px; margin-bottom: 20px; }
        .cta p { color: #fce7f3; margin-bottom: 40px; font-size: 18px; }
        .btn-white { background: white; color: #db2777; padding: 16px 40px; border-radius: 30px; font-weight: 700; font-size: 16px; display: inline-block; transition: 0.3s; text-decoration: none; }
        .btn-white:hover { background: #fdf2f8; transform: translateY(-3px); }

        /* --- FOOTER --- */
        footer { background: #831843; color: #fce7f3; padding: 60px 8% 30px; text-align: center; margin-top: auto; }
        footer h3 { color: white; font-size: 24px; margin-bottom: 15px; font-family: 'Quicksand'; }
        footer p { color: #fbcfe8; font-size: 15px; }

        /* --- RESPONSIVE --- */
        @media (max-width: 900px) {
            .hero { flex-direction: column; text-align: center; padding: 60px 5%; }
            .hero-text { width: 100%; }
            .hero-image { width: 100%; margin-top: 40px; }
            .hero-text h1 { font-size: 42px; }
            .services-grid { grid-template-columns: 1fr; }
            header { flex-direction: column; height: auto; padding: 20px; gap: 20px; }
            nav ul { flex-wrap: wrap; justify-content: center; }
            .cta { margin: 0 5% 60px 5%; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><i class="fas fa-baby"></i> Nurture</div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <a href="#contact" class="btn-header">Book a Consultation</a>
    </header>

    <section class="hero" id="home">
        <div class="hero-text">
            <h1>Care for You and Your Little One</h1>
            <p>Expert maternity care, personalized for every step of your beautiful journey into motherhood.</p>
            <a href="#services" class="btn-hero">Explore Our Care <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1555252333-9f8e92e65df9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Maternity Care">
        </div>
    </section>

    <section class="about" id="services">
        <div class="section-title">
            <h2>Our Specialized Care</h2>
            <p>We provide comprehensive maternity services to ensure you and your baby are healthy, happy, and supported.</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-heartbeat"></i></div>
                <h3>Prenatal Care</h3>
                <p>Regular checkups and personalized health plans to monitor your baby's growth and your well-being.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-hands"></i></div>
                <h3>Labor Support</h3>
                <p>Compassionate and experienced support during labor and delivery for a safe and calm birthing experience.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-baby-carriage"></i></div>
                <h3>Postpartum Care</h3>
                <p>Recovery support, breastfeeding guidance, and emotional care for new mothers after childbirth.</p>
            </div>
        </div>
    </section>

    <section class="cta" id="contact">
        <h2>Ready to Start Your Journey?</h2>
        <p>Book a consultation with our caring team today. We are here to support you every step of the way.</p>
        <a href="mailto:care@nurture.com" class="btn-white">Book Now</a>
    </section>

    <footer>
        <h3>Nurture Maternity Care</h3>
        <p>Supporting mothers, nurturing futures.</p>
        <p style="margin-top: 20px;">&copy; 2026 Nurture. All Rights Reserved.</p>
    </footer>

</body>
</html>