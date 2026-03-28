<?php
/* --- 1. DATABASE LOGIC --- */
include "connection.php"; 

// Fetch the 3 latest 4-5 star reviews for a premium look
$query = "SELECT r.comment, r.rating, c.firstname, res.branch 
          FROM review_tbl r
          JOIN reservation_tbl res ON r.reservation_id = res.reservation_id
          JOIN customer_tbl c ON res.customer_id = c.customer_id
          WHERE r.rating >= 4
          ORDER BY r.review_id DESC LIMIT 3"; 

$reviews_result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPO! | Our Pinoy Original - Authentic Filipino Cuisine</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            padding: 0.8rem 8%;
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
        }

        .nav-logo {
            height: 50px; 
            width: auto;
            filter: invert(1) brightness(1.2);
        }

        .brand-subtitle {
            font-family: 'Lexend', sans-serif;
            font-size: 10px;
            font-weight: 500;
            color: var(--primary-orange);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2px;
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
            padding: 10px 24px;
            border-radius: 4px;
            font-size: 0.7rem !important;
            font-weight: 600 !important;
        }

        .login-btn:hover {
            background: var(--primary-orange);
            color: white !important;
        }

        /* --- Hero Section --- */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 10%; 
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)), url('/capstone/assets/bg.jpg') no-repeat center center/cover;
            position: relative;
        }

        .hero-content {
            z-index: 10;
            max-width: 700px;
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition);
        }

        .hero-label {
            color: var(--primary-orange);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 5px;
            margin-bottom: 1.2rem;
            display: block;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Lexend', sans-serif;
            font-size: clamp(2.8rem, 6vw, 4.2rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        h1 span { display: block; font-weight: 300; color: rgba(255,255,255,0.85); font-size: 0.8em; }

        .cta-group { display: flex; gap: 15px; margin-top: 2rem; }

        .btn-main {
            padding: 1.2rem 2.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 4px;
            display: inline-block;
        }

        .btn-filled { background: var(--primary-orange); color: white; border: 1px solid var(--primary-orange); }
        .btn-filled:hover { background: transparent; color: var(--primary-orange); transform: translateY(-5px); }
        .btn-outline { border: 1px solid rgba(255,255,255,0.4); color: white; }
        .btn-outline:hover { border-color: var(--primary-orange); color: var(--primary-orange); }

        /* --- Philosophy Section --- */
        .philosophy {
            padding: 120px 10%;
            background: #151210;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .philosophy-text h2 {
            font-family: 'Lexend';
            font-size: 2.5rem;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .philosophy-text p {
            color: #aaa;
            margin-bottom: 20px;
            font-size: 1rem;
        }

        /* --- REVIEWS SECTION STYLES --- */
        .reviews-section {
            padding: 100px 10%;
            background: #110f0e;
            text-align: center;
        }
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        .review-card { 
            background: rgba(255, 255, 255, 0.03);
            padding: 40px;
            border-radius: 20px; 
            border: 1px solid rgba(211, 139, 93, 0.1);
            text-align: left;
            transition: var(--transition);
            opacity: 0;
            transform: translateY(30px);
        }
        .review-card:hover {
            background: rgba(211, 139, 93, 0.05);
            transform: translateY(-10px);
            border-color: var(--primary-orange);
        }
        .review-stars { color: var(--primary-orange); margin-bottom: 15px; display: flex; gap: 5px; }
        .review-content { color: rgba(255, 255, 255, 0.7); font-style: italic; margin-bottom: 20px; }
        .reviewer-info h4 { font-family: 'Lexend'; font-size: 1.1rem; color: var(--text-light); }
        .reviewer-info span { font-size: 0.8rem; color: var(--primary-orange); text-transform: uppercase; letter-spacing: 1px; }

        /* --- Location Section --- */
        .location-section {
            padding: 100px 8%;
            background: #1a1614;
            text-align: center;
        }

        .map-container {
            position: relative;
            width: 100%;
            height: 550px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(211, 139, 93, 0.2);
            margin-top: 50px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        }

        .map-tag {
            position: absolute;
            top: 40px;
            left: 40px;
            background: var(--glass-brown);
            padding: 25px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            z-index: 50;
            border-left: 5px solid var(--primary-orange);
            backdrop-filter: blur(15px);
        }

        .map-tag img { height: 50px; filter: invert(1); }
        .map-tag .info-text { text-align: left; }
        .map-tag strong { display: block; font-family: 'Lexend', sans-serif; font-size: 1rem; color: var(--primary-orange); margin-bottom: 4px; }
        .map-tag small { font-size: 0.8rem; color: #bbb; letter-spacing: 0.5px; }

        .styled-map { width: 100%; height: 100%; border: 0; filter: grayscale(20%) contrast(1.1); }

        /* --- Footer --- */
        footer {
            background: #0d0b0a;
            padding: 80px 8% 40px;
            border-top: 1px solid rgba(211, 139, 93, 0.1);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
        }

        .footer-social-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-social-item i { font-size: 1.3rem; width: 30px; text-align: center; }
        .fa-facebook { color: #1877F2; }
        .fa-tiktok { color: #fff; }
        .fa-instagram { color: #E4405F; }

        .social-username { color: rgba(255,255,255,0.5); font-size: 0.9rem; }
        .footer-social-item:hover .social-username { color: var(--primary-orange); }

        .reveal { opacity: 1 !important; transform: translateY(0) !important; }

        @media (max-width: 992px) {
            .philosophy { grid-template-columns: 1fr; text-align: center; gap: 40px; }
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-social-item { justify-content: center; }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .map-tag { left: 15px; right: 15px; top: 15px; padding: 15px; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="brand-container">
            <a href="index.php">
                <img src="assets/logo.png" alt="OPO Logo" class="nav-logo">
            </a>
            <span class="brand-subtitle">Our Pinoy Original</span>
        </div>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#about">About us</a></li>
            <li><a href="#location">Location</a></li>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#reviews">Reviews</a></li>
            <li><a href="login//login_register.php" class="login-btn">Login</a></li>
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-content" id="heroText">
            <span class="hero-label">Taste the Tradition</span>
            <h1>The Soul of <span>Filipino Comfort</span></h1>
            <p style="margin-bottom: 1rem; color: rgba(255,255,255,0.8); font-size: 1.1rem; font-weight: 300;">
                At OPO!, we elevate heirloom recipes with modern flair. 
                Experience a refined tribute to the flavors that define our home.
            </p>
            <div class="cta-group">
                <a href="login//login_register.php" class="btn-main btn-filled">Book a Reservation</a>
                <a href="#location" class="btn-main btn-outline">Visit Us</a>
            </div>
        </div>
    </header>

    <section class="philosophy" id="about">
        <div class="philosophy-text">
            <span class="hero-label">The Philosophy</span>
            <h2>Why we say <span style="color: var(--primary-orange);">"OPO!"</span></h2>
            <p>
                In the Philippines, <strong>"Opo"</strong> is more than just a word of respect—it is a promise of hospitality. 
                To us, it also stands for <strong>Our Pinoy Original</strong>.
            </p>
            <p>
                We believe that Filipino food deserves a spotlight that balances its humble roots with 
                sophisticated presentation. By sourcing directly from local Laguna markets, we ensure that every 
                serving of Kare-Kare or Sinigang honors the hands that grew the ingredients.
            </p>
        </div>
        <div style="position: relative;">
            <div style="width: 100%; height: 400px; background: url('/opo_system/assets/images/interior.jpg') center/cover; border-radius: 15px; filter: saturate(0.8);"></div>
            <div style="position: absolute; bottom: -20px; right: -20px; background: var(--primary-orange); padding: 30px; border-radius: 10px; z-index: -1;"></div>
        </div>
    </section>

    <!-- DYNAMIC REVIEWS SECTION (Added) -->

   <section class="location-section" id="location">
        <span class="hero-label">Find the Heart of Calamba</span>
        <h2 style="font-family: 'Lexend'; font-size: 2.5rem; margin-bottom: 10px;">Visit Our Main Branch</h2>
        <p style="color: #888;">19 San Juan Rd, Brgy. Real, Calamba City, Laguna 4027</p>
        
        <div class="map-container">
            <div class="map-tag">
                <img src="assets/logo.png" alt="OPO Logo">
                <div class="info-text">
                    <strong>OPO! Filipino Comfort Food</strong>
                    <small><i class="fa-regular fa-clock"></i> 09:00 AM — 11:00 PM Daily</small>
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
   
     <section class="reviews-section" id="reviews">
        <span class="hero-label">Guest Experiences</span>
        <h2 style="font-family: 'Lexend'; font-size: 2.5rem;">Your Review Matters</h2>
        
        <div class="reviews-grid">
            <?php if ($reviews_result && mysqli_num_rows($reviews_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-card">
                        <div class="review-stars">
                            <?php 
                            for($i = 1; $i <= 5; $i++) {
                                echo ($i <= $row['rating']) ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                            }
                            ?>
                        </div>
                        <p class="review-content">"<?php echo htmlspecialchars($row['comment']); ?>"</p>
                        <div class="reviewer-info">
                            <h4><?php echo htmlspecialchars($row['firstname']); ?></h4>
                            <span>Visited <?php echo htmlspecialchars($row['branch']); ?> Branch</span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; color: #555;">Fine dining experiences and guest feedback coming soon.</p>
            <?php endif; ?>
        </div>
    </section>
    <footer>
        <div class="footer-grid">
            <div>
                <img src="assets/logo.png" style="height: 50px; filter: invert(1); margin-bottom: 25px;">
                <p style="font-size: 0.9rem; color: #777; max-width: 350px; margin-bottom: 30px;">
                    Celebrating Filipino heritage through curated comfort foods and the timeless spirit of "Our Pinoy Original" hospitality.
                </p>
                
                <a href="https://www.facebook.com/ourpinoyoriginal" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-facebook"></i>
                    <span class="social-username">ourpinoyoriginal</span>
                </a>
                <a href="https://www.tiktok.com/@ourpinoyoriginal" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-tiktok"></i>
                    <span class="social-username">@ourpinoyoriginal</span>
                </a>
                <a href="https://www.instagram.com/opofilipinocomfortfood" target="_blank" class="footer-social-item">
                    <i class="fa-brands fa-instagram"></i>
                    <span class="social-username">@ourpinoyoriginal</span>
                </a>
            </div>

            <div>
                <h4 style="color: var(--primary-orange); margin-bottom: 25px; font-family: 'Lexend'; font-size: 0.9rem; letter-spacing: 2px;">LOCATION</h4>
                <p style="font-size: 0.9rem; color: #888; line-height: 2;">
                    19 San Juan Rd, Brgy. Real<br>
                    Calamba City, Laguna 4027<br>
                    Philippines
                </p>
            </div>
            
            <div>
                <h4 style="color: var(--primary-orange); margin-bottom: 25px; font-family: 'Lexend'; font-size: 0.9rem; letter-spacing: 2px;">RESERVATIONS</h4>
                <p style="font-size: 0.9rem; color: #888; line-height: 2;">
                    Monday - Sunday<br>
                    09:00 AM - 11:00 PM<br>
                    <span style="color: var(--text-light);">+63 (049) 502 0000</span>
                </p>
            </div>
        </div>
        
        <div style="border-top: 1px solid #222; margin-top: 60px; padding-top: 30px; font-size: 0.75rem; color: #555; text-align: center; letter-spacing: 1px;">
            © 2026 OPO! PILIPINO COMFORT FOOD. DESIGNED FOR EXCELLENCE.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initial Hero Reveal
            setTimeout(() => {
                const heroText = document.getElementById('heroText');
                if(heroText) heroText.classList.add('reveal');
            }, 400);

            // Scroll Observer for Section Animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting) {
                        entry.target.classList.add('reveal');
                    }
                });
            }, { threshold: 0.1 });

            // Watch these elements for reveal
            document.querySelectorAll('.philosophy-text, .location-section, .review-card').forEach(section => {
                section.style.opacity = "0";
                section.style.transform = "translateY(30px)";
                section.style.transition = "var(--transition)";
                observer.observe(section);
            });
        });
    </script>
</body>
</html>