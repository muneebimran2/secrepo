<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="About FitGym - Our Mission, Vision & Values | Premium Fitness Community"/>
    <meta name="keywords" content="gym about, fitness mission, gym values, premium gym"/>
    <title>About Us - FitGym Premium Fitness</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        :root {
            --primary: #ff4d4d;
            --secondary: #00d4ff;
            --dark: #0f0f0f;
            --light: #f8f9fa;
            --gray: #222;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark);
            color: var(--light);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* Preloader (same as home) */
        .preloader {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: 0.6s;
        }
        .preloader.hide { opacity: 0; visibility: hidden; }

        /* Header - EXACT SAME AS HOME */
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.4s;
            backdrop-filter: blur(10px);
            background: rgba(15,15,15,0.8);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        header.scrolled {
            padding: 15px 5%;
            background: rgba(15,15,15,0.95);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .logo {
            display: flex;
            align-items: center;
            font-size: 2rem;
            font-weight: 800;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .logo img {
            height: 55px;
            margin-right: 12px;
            border-radius: 50%;
            border: 3px solid var(--primary);
            padding: 4px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 20px;
            font-weight: 600;
            position: relative;
            transition: 0.3s;
        }
        nav a::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--primary);
            transition: 0.3s;
        }
        nav a:hover::after { width: 100%; }
        nav a:hover { color: var(--primary); }

        /* About Hero */
        .about-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 140px 20px 80px;
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            position: relative;
        }
        .about-hero h1 {
            font-size: 4.8rem;
            font-weight: 800;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            animation: slideIn 1s ease-out;
        }
        .about-hero p {
            font-size: 1.4rem;
            max-width: 800px;
            opacity: 0.9;
            animation: fadeInUp 1.2s ease-out;
        }

        /* Mission Vision Values Section */
        .mv-section {
            padding: 120px 5%;
            background: var(--gray);
        }
        .section-title {
            text-align: center;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 80px;
            background: linear-gradient(90deg, #ff4d4d, #ff8c8c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,77,77,0.2);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        .card i {
            font-size: 3.5rem;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        .card h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--light);
        }
        .card p {
            font-size: 1.1rem;
            opacity: 0.85;
        }
        .card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(255,77,77,0.3);
            border-color: var(--primary);
        }

        /* Footer - SAME AS HOME */
        footer {
            background: #111;
            padding: 60px 5% 40px;
            text-align: center;
            border-top: 1px solid #333;
        }
        .social-links a {
            color: white;
            font-size: 1.9rem;
            margin: 0 18px;
            transition: 0.3s;
        }
        .social-links a:hover {
            color: var(--primary);
            transform: translateY(-6px);
        }
        footer p {
            margin-top: 25px;
            opacity: 0.7;
            font-size: 0.95rem;
        }

        /* Animations */
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes fadeInUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Responsive */
        @media (max-width: 992px) {
            .about-hero h1 { font-size: 3.8rem; }
            .section-title { font-size: 2.5rem; }
        }
        @media (max-width: 768px) {
            header { padding: 15px 5%; flex-direction: column; gap: 15px; }
            nav a { margin: 0 12px; }
            .about-hero h1 { font-size: 2.8rem; }
            .about-hero p { font-size: 1.2rem; }
            .mv-section { padding: 80px 5%; }
            .cards { gap: 30px; }
        }
    </style>
</head>
<body>

    <!-- Preloader -->
    <div class="preloader">
        <img src="https://e7.pngegg.com/pngimages/240/627/png-clipart-gym-logo-mark-gym.png" alt="Loading..." style="height:80px; animation: pulse 1.5s infinite;">
    </div>

    <!-- Header -->
    <header>
        <div class="logo">
            <img src="https://e7.pngegg.com/pngimages/240/627/png-clipart-gym-logo-mark-gym.png" alt="FitGym Logo">
            FitGym
        </div>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </header>

    <!-- About Hero -->
    <section class="about-hero">
        <h1>WHO WE ARE</h1>
        <p>FitGym is more than a gym — it's a movement. We believe fitness is the foundation of a powerful life.</p>
    </section>

    <!-- Mission Vision Values -->
    <section class="mv-section">
        <h2 class="section-title">Our Foundation</h2>
        <div class="cards">
            <div class="card">
                <i class="fas fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>To empower every individual with world-class training, cutting-edge facilities, and unwavering support to achieve their ultimate fitness potential.</p>
            </div>
            <div class="card">
                <i class="fas fa-eye"></i>
                <h3>Our Vision</h3>
                <p>A world where fitness is a lifestyle, not a chore. Where every person feels strong, confident, and unstoppable.</p>
            </div>
            <div class="card">
                <i class="fas fa-heart"></i>
                <h3>Our Values</h3>
                <p>Integrity • Discipline • Passion • Community • Results. These aren't just words — they're our DNA.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="social-links">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-tiktok"></i></a>
        </div>
        <p>&copy; 2025 FitGym. All Rights Reserved. | Premium Fitness Redefined</p>
    </footer>

    <script>
        // Preloader
        window.addEventListener('load', () => {
            document.querySelector('.preloader').classList.add('hide');
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            header.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Pulse animation
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.15); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>