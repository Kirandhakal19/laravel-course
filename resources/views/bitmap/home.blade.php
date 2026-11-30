@extends('bitmap.app')

@section('content')

<!-- SECTION 1: HERO -->
<section class="hero-section" style="background-color: #2b2b6b; padding: 120px 0 180px; position: relative; overflow: hidden;">
    <div class="container">
        <div class="hero-inner" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; position: relative; z-index: 2;">
            
            <div class="hero-text" style="width: 100%; max-width: 900px; display: flex; flex-direction: column; align-items: center;">
                <h1 style="font-size: 56px; font-weight: 700; color: #ffffff; margin-bottom: 20px; line-height: 1.2;">IT Solutions & Graphics Services Company</h1>
                <p style="font-size: 18px; color: #e2e8f0; margin-bottom: 40px; line-height: 1.6;">Presenting your business in a digital mode is known to be a smarter way of doing business. <br><strong>LET THE WORLD KNOW YOU EXIST</strong></p>
                
                <div class="hero-buttons" style="display: flex; gap: 20px; justify-content: center;">
                    <!-- About Us Button -->
                    <a href="#about" style="background-color: #ffffff; color: #0f172a; padding: 15px 40px; border-radius: 5px; font-weight: 600; font-size: 16px; text-decoration: none; transition: 0.3s;">About Us</a>
                    <!-- Contact Us Button -->
                    <a href="#contact" style="background-color: #e11d48; color: white; padding: 15px 40px; border-radius: 5px; font-weight: 600; font-size: 16px; text-decoration: none; transition: 0.3s;">Contact Us</a>
                </div>
            </div>

            <div class="hero-image" style="width: 100%; text-align: center; margin-top: 50px;">
                <img src="{{ asset('images/hero-img.png') }}" alt="IT Solutions" style="max-width: 80%; height: auto; margin: 0 auto;">
            </div>

        </div>
    </div>
    
    <!-- The wavy bottom SVG -->
    <div class="wave-bottom" style="position: absolute; bottom: -5px; left: 0; width: 100%; line-height: 0;">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" style="width: 100%; height: 150px;">
            <path d="M0,60 C320,120 420,0 720,60 C1020,120 1120,0 1440,60 L1440,120 L0,120 Z" fill="#ffffff"></path>
        </svg>
    </div>
</section>

<!-- SECTION 2: ABOUT -->
<section class="about-section" id="about" style="padding: 100px 0; background-color: #ffffff;">
    <div class="container" style="display: flex; align-items: center; justify-content: space-between; gap: 50px;">
        
        <!-- Left Side: Text -->
        <div class="about-content" style="width: 50%; text-align: left;">
            <h5 style="color: #3b82f6; font-size: 14px; letter-spacing: 2px; margin-bottom: 15px; text-transform: uppercase;">ABOUT OUR COMPANY</h5>
            <h2 style="font-size: 42px; font-weight: 700; color: #0f172a; margin-bottom: 25px;">Digitalizing your business is our passion.</h2>
            <p style="color: #64748b; font-size: 17px; line-height: 1.8; margin-bottom: 50px;">BITS is a creatively driven integrated Business Consulting, Advertising agency and IT company located in Narayangarh that creates high-impact business solutions for both traditional and digital media to its clients.</p>
            
            <div class="progress-bars" style="text-align: left;">
                <div class="progress-item" style="margin-bottom: 25px;">
                    <div class="progress-text" style="display: flex; justify-content: space-between; font-weight: 600; color: #0f172a; margin-bottom: 10px; font-size: 15px;"><span>IT and Software Services</span><span>90%</span></div>
                    <div class="progress-bar" style="width: 100%; height: 8px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;"><div class="progress-fill" style="width: 90%; height: 100%; background-color: #3b82f6; border-radius: 10px;"></div></div>
                </div>
                <div class="progress-item" style="margin-bottom: 25px;">
                    <div class="progress-text" style="display: flex; justify-content: space-between; font-weight: 600; color: #0f172a; margin-bottom: 10px; font-size: 15px;"><span>Graphic Designs and Social Page Handling</span><span>95%</span></div>
                    <div class="progress-bar" style="width: 100%; height: 8px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;"><div class="progress-fill" style="width: 95%; height: 100%; background-color: #3b82f6; border-radius: 10px;"></div></div>
                </div>
                <div class="progress-item" style="margin-bottom: 25px;">
                    <div class="progress-text" style="display: flex; justify-content: space-between; font-weight: 600; color: #0f172a; margin-bottom: 10px; font-size: 15px;"><span>Website and Application Development</span><span>85%</span></div>
                    <div class="progress-bar" style="width: 100%; height: 8px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;"><div class="progress-fill" style="width: 85%; height: 100%; background-color: #3b82f6; border-radius: 10px;"></div></div>
                </div>
            </div>
        </div>

        <!-- Right Side: New Image -->
        <div class="about-image" style="width: 50%;">
            <img src="{{ asset('images/about.jpg') }}" alt="About BITS" style="width: 100%; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>

    </div>
</section>

<!-- SECTION 3: STATS COUNTER -->
<section class="stats-section" style="background-color: #2563eb; padding: 60px 0; color: white;">
    <div class="container stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); text-align: center; gap: 30px;">
        <div class="stat-box"><h3 style="font-size: 40px; font-weight: 700; margin-bottom: 5px;">53 +</h3><p style="font-size: 15px; font-weight: 500; color: #bfdbfe;">Clients</p></div>
        <div class="stat-box"><h3 style="font-size: 40px; font-weight: 700; margin-bottom: 5px;">80 +</h3><p style="font-size: 15px; font-weight: 500; color: #bfdbfe;">Projects</p></div>
        <div class="stat-box"><h3 style="font-size: 40px; font-weight: 700; margin-bottom: 5px;">1200 +</h3><p style="font-size: 15px; font-weight: 500; color: #bfdbfe;">Hours Of Support</p></div>
        <div class="stat-box"><h3 style="font-size: 40px; font-weight: 700; margin-bottom: 5px;">10 +</h3><p style="font-size: 15px; font-weight: 500; color: #bfdbfe;">Hard Workers</p></div>
    </div>
</section>

<!-- SECTION 4: SERVICES -->
<section class="services-section" id="services" style="padding: 100px 0; background-color: #f8fafc;">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; color: #0f172a; margin-bottom: 10px;">Our Services</h2>
            <p style="color: #64748b; font-size: 16px;">We provide the following Services as per the need of the clients.</p>
        </div>

        <div class="services-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
            @foreach($services as $service)
                <div class="service-card" style="background: #ffffff; padding: 40px 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: all 0.3s ease; border-bottom: 3px solid transparent;">
                    <div class="icon-box" style="width: 60px; height: 60px; background-color: #eff6ff; color: #3b82f6; display: flex; justify-content: center; align-items: center; border-radius: 10px; font-size: 24px; margin-bottom: 20px; transition: all 0.3s ease;"><i class="fas {{ $service->icon }}"></i></div>
                    <h3 style="font-size: 20px; color: #0f172a; margin-bottom: 15px;">{{ $service->title }}</h3>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6;">{{ $service->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION 5: PROJECTS -->
<section class="projects-section" id="projects" style="padding: 100px 0; background-color: #ffffff; text-align: center;">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; color: #0f172a; margin-bottom: 10px;">Our Projects</h2>
            <p style="color: #64748b; font-size: 16px;">Some of the recent work we have delivered to our clients.</p>
        </div>
        <div class="projects-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px;">
            <div style="background: #f8fafc; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <img src="{{ asset('images/project-1.jpg') }}" alt="E-Commerce" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 20px; text-align: left;"><h3 style="color: #0f172a; margin-bottom: 10px;">E-Commerce Website</h3><p style="color: #64748b; font-size: 14px;">A fully functional online store built with Laravel.</p></div>
            </div>
            <div style="background: #f8fafc; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <img src="{{ asset('images/project-2.jpg') }}" alt="Corporate Branding" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 20px; text-align: left;"><h3 style="color: #0f172a; margin-bottom: 10px;">Corporate Branding</h3><p style="color: #64748b; font-size: 14px;">Complete graphic design and branding for a local agency.</p></div>
            </div>
            <div style="background: #f8fafc; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <img src="{{ asset('images/project-3.jpg') }}" alt="Mobile App UI" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 20px; text-align: left;"><h3 style="color: #0f172a; margin-bottom: 10px;">Mobile App UI</h3><p style="color: #64748b; font-size: 14px;">Modern UI/UX design for an iOS and Android app.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- NEW SECTION: TEAM MEMBERS -->
<section class="team-section" id="team" style="padding: 100px 0; background-color: #f8fafc; text-align: center;">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; color: #0f172a; margin-bottom: 10px;">Meet Our Team</h2>
            <p style="color: #64748b; font-size: 16px;">The faces behind the success of Bitmap I.T. Solution.</p>
        </div>
        
        <div style="display: flex; align-items: center; justify-content: center;">
            <div style="width: 80%; max-width: 800px; position: relative;">
                <img src="{{ asset('images/team.jpg') }}" alt="Our Team" style="width: 100%; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.15);">
                
                <div style="position: absolute; bottom: -20px; left: 20px; right: 20px; background: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-bottom: 4px solid #3b82f6;">
                    <h3 style="color: #0f172a; margin-bottom: 5px;">Dedicated Professionals</h3>
                    <p style="color: #64748b; font-size: 14px;">Always ready to go the extra mile for your business.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 6: BLOGS -->
<section class="blogs-section" id="blogs" style="padding: 100px 0; background-color: #f8fafc; text-align: center;">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; color: #0f172a; margin-bottom: 10px;">Recent Blogs</h2>
            <p style="color: #64748b; font-size: 16px;">Insights and articles from our team.</p>
        </div>
        <div class="blogs-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 40px;">
            <div style="background: #ffffff; padding: 30px; border-radius: 10px; text-align: left; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <span style="color: #3b82f6; font-size: 13px; font-weight: 600;">November 20, 2026</span>
                <h3 style="color: #0f172a; margin: 10px 0;">Why Your Business Needs a Website</h3>
                <p style="color: #64748b; font-size: 15px; line-height: 1.6;">In today's digital age, having a website is no longer optional. Here is why it is crucial for your growth...</p>
            </div>
            <div style="background: #ffffff; padding: 30px; border-radius: 10px; text-align: left; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <span style="color: #3b82f6; font-size: 13px; font-weight: 600;">November 15, 2026</span>
                <h3 style="color: #0f172a; margin: 10px 0;">Top 5 Graphic Design Trends</h3>
                <p style="color: #64748b; font-size: 15px; line-height: 1.6;">Stay ahead of the curve with these modern design trends that are taking over the industry this year...</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 7: CALL TO ACTION (CONTACT) -->
<section class="cta-section" id="contact" style="background: linear-gradient(rgba(30, 58, 138, 0.9), rgba(37, 99, 235, 0.9)), url('{{ asset('images/contact-bg.jpg') }}'); background-size: cover; background-position: center; padding: 100px 0; text-align: center; color: white; position: relative; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2; max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; align-items: center;">
        
        <h5 style="color: #bfdbfe; font-size: 14px; letter-spacing: 3px; margin-bottom: 15px; text-transform: uppercase; font-weight: 600;">WANT TO WORK WITH US?</h5>
        <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 20px; line-height: 1.2; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">LET THE WORLD KNOW YOU EXIST!</h2>
        <p style="color: #e2e8f0; font-size: 16px; line-height: 1.8; margin-bottom: 40px; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">Digitalise your business with attractive graphics, grow the customers and business. Get all IT related services and shift from the traditional way of business marketing to the new digital technology.</p>

        <!-- Success Message -->
        @if(session('success'))
            <div style="background: #10b981; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; width: 100%;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Contact Form -->
        <form action="/contact" method="POST" style="background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 600px; text-align: left; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #0f172a; font-weight: 600; margin-bottom: 8px;">Your Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 5px; font-family: 'Poppins', sans-serif;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #0f172a; font-weight: 600; margin-bottom: 8px;">Your Email</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 5px; font-family: 'Poppins', sans-serif;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #0f172a; font-weight: 600; margin-bottom: 8px;">Your Message</label>
                <textarea name="message" rows="4" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 5px; font-family: 'Poppins', sans-serif;"></textarea>
            </div>
            <button type="submit" style="background: #1e3a8a; color: white; padding: 15px; width: 100%; border: none; border-radius: 5px; font-weight: 700; font-size: 16px; cursor: pointer; transition: 0.3s;">Send Message</button>
        </form>
    </div>
</section>

<!-- Floating Admin Button -->
<a href="/admin/services" style="position: fixed; bottom: 30px; right: 30px; background: #0f172a; color: white; padding: 15px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.3); z-index: 9999;">
    ⚙️ Manage Services (Admin)
</a>

@endsection