<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPO! | Authentic Filipino Cuisine</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-orange: #d38b5d; 
            --dark-brown: #1a1614;      
            --glass-brown: rgba(26, 22, 20, 0.9); 
            --text-light: #f4f4f4;
            --transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-brown);
            color: var(--text-light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- Navbar --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center; 
            padding: 0.6rem 8%;
            position: fixed;
            width: 100%;
            z-index: 1000;
            background: var(--glass-brown);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .brand-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            line-height: 1;
        }

        .nav-logo {
            height: 55px; 
            width: auto;
            filter: invert(1) brightness(1.1);
        }

        .brand-subtitle {
            font-family: 'Lexend', sans-serif;
            font-size: 9px;
            font-weight: 700;
            color: var(--primary-orange);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: -6px; 
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-light);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            opacity: 0.7;
            transition: 0.3s;
        }

        .nav-links a:hover { opacity: 1; color: var(--primary-orange); }

        .login-btn {
            border: 1px solid var(--primary-orange);
            color: var(--primary-orange) !important;
            padding: 8px 22px;
            border-radius: 4px;
            font-size: 0.7rem !important;
            font-weight: 600 !important;
        }

        /* --- Hero Section --- */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 10%; 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('/capstone/assets/bg.jpg') no-repeat center center/cover;
            position: relative;
        }

        .hero-content {
            z-index: 10;
            max-width: 600px;
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition);
        }

        .hero-label {
            color: var(--primary-orange);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 4px;
            margin-bottom: 1rem;
            display: block;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Lexend', sans-serif;
            font-size: clamp(2.5rem, 5vw, 3.8rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        h1 span { display: block; font-weight: 300; color: rgba(255,255,255,0.85); }

        .cta-group { display: flex; gap: 15px; }

        .btn-main {
            padding: 1rem 2.5rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 4px;
            display: inline-block;
        }

        .btn-filled { background: var(--primary-orange); color: white; }
        .btn-filled:hover { background: white; color: var(--dark-brown); transform: translateY(-3px); }
        .btn-outline { border: 1px solid rgba(255,255,255,0.3); color: white; }

        /* --- Map Section --- */
        .location-section {
            padding: 100px 8%;
            background: #13100e;
            text-align: center;
        }

        .map-container {
            position: relative;
            width: 100%;
            height: 500px;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(211, 139, 93, 0.2);
            margin-top: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .map-tag {
            position: absolute;
            top: 30px;
            left: 30px;
            background: var(--glass-brown);
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 50;
            border-left: 4px solid var(--primary-orange);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .map-tag img { height: 45px; filter: invert(1); }
        .map-tag .info-text { text-align: left; line-height: 1.3; }
        .map-tag strong { display: block; font-family: 'Lexend', sans-serif; font-size: 0.9rem; color: var(--primary-orange); }
        .map-tag small { font-size: 0.75rem; color: #ccc; }

        .styled-map {
            width: 100%;
            height: 100%;
            border: 0;
    
        }

        /* --- Footer --- */
        footer {
            background: #0f0d0c;
            padding: 60px 8% 30px;
            border-top: 1px solid rgba(211, 139, 93, 0.1);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            text-align: left;
        }

        .footer-social-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            text-decoration: none;
            transition: 0.3s;
            group: hover;
        }

        .footer-social-item i {
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }

        .fa-facebook { color: #1877F2; }
        .fa-tiktok { color: #fff; }

        .social-username {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .footer-social-item:hover .social-username {
            color: var(--primary-orange);
        }

        .reveal { opacity: 1 !important; transform: translateY(0) !important; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .map-tag { left: 10px; right: 10px; top: 10px; }
        }

        
    </style>
</head>
<body>

    <nav>
        <div class="brand-container">
            <a href="index.php">
                <img src="/capstone/assets/logo.png" alt="OPO Logo" class="nav-logo">
            </a>
            <span class="brand-subtitle">OPO! Pilipino Comfort Foods</span>
        </div>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#location">Location</a></li>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Contact us</a></li>
            <li><a href="#">Reviews</a></li>
            <li><a href="login//login_register.php" class="login-btn">Login</a></li>
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-content" id="heroText">
            <span class="hero-label">Experience Tradition</span>
            <h1>Taste Authentic <span>Filipino Foods</span></h1>
            <p style="margin-bottom: 2rem; color: rgba(255,255,255,0.7);">Discover a refined take on traditional comfort in the heart of Calamba.</p>
            <div class="cta-group">
                <a href="login//login_register.php" class="btn-main btn-filled">Book a Reservation</a>
                <a href="#location" class="btn-main btn-outline">Find Us</a>
            </div>
        </div>
    </header>

   <section class="location-section" id="location">
        <span class="hero-label">Visit Us</span>
        <h2 style="font-family: 'Lexend'; font-size: 2.2rem; margin-bottom: 10px;">OPO! Calamba</h2>
        <p style="color: #888;">19 San Juan Rd, Brgy. Real, Calamba City, Laguna</p>
        
        <div class="map-container">
            <div class="map-tag">
                <img src="/capstone/assets/logo.png" alt="OPO Logo">
                <div class="info-text">
                    <strong>OPO! Pilipino Comfort Food</strong>
                    <small>Open Daily • 12:00 PM - 11:00 PM</small>
                </div>
            </div>
            
            <iframe 
                class="styled-map"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3867.756534954477!2d121.14815467583623!3d14.209090686427382!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd6300500ec185%3A0xe2f954773ab17e45!2sOPO!%20Filipino%20Comfort%20Food!5e0!3m2!1sen!2sph!4v1710000000000!5m2!1sen!2sph" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <img src="/capstone/assets/logo.png" style="height: 45px; filter: invert(1); margin-bottom: 15px;">
                <p style="font-size: 0.8rem; color: #666; max-width: 250px; margin-bottom: 20px;">Celebrating Filipino heritage through curated comfort foods and authentic hospitality.</p>
                
                <a href="https://www.facebook.com/ourpinoyoriginal" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-facebook"></i>
                    <span class="social-username">ourpinoyoriginal</span>
                </a>
                <a href="https://www.tiktok.com/@ourpinoyoriginal?_r=1&_t=ZS-94ojRcRicVc" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-tiktok"></i>
                    <span class="social-username">@ourpinoyoriginal</span>
                </a>
                 <a href="https://www.instagram.com/opofilipinocomfortfood?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-instagram"></i>
                    <span class="social-username">@ourpinoyoriginal</span>
                </a>
            </div>

            <div>
                <h4 style="color: var(--primary-orange); margin-bottom: 20px; font-family: 'Lexend'; font-size: 0.9rem;">LOCATION</h4>
                <p style="font-size: 0.8rem; color: #888;">19 San Juan Rd, Brgy. Real<br>Calamba City, Laguna 4027</p>
            </div>
            
            <div>
                <h4 style="color: var(--primary-orange); margin-bottom: 20px; font-family: 'Lexend'; font-size: 0.9rem;">HOURS</h4>
                <p style="font-size: 0.8rem; color: #888;">Monday - Sunday<br>12:00 PM - 11:00 PM</p>
            </div>
        </div>
        
        <div style="border-top: 1px solid #222; margin-top: 40px; padding-top: 20px; font-size: 0.7rem; color: #444; text-align: center;">
            © 2026 OPO! Pilipino Comfort Food. All Rights Reserved.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const heroText = document.getElementById('heroText');
                if(heroText) heroText.classList.add('reveal');
            }, 400);
        });
    </script>
</body>
</html>
</body>
</html>