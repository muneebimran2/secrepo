<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="FitGym - Premium Fitness Center | Build Strength, Transform Your Life"/>
    <meta name="keywords" content="gym, fitness, workout, training, bodybuilding, health"/>
    <meta name="author" content="FitGym"/>
    <title>FitGym - Premium Fitness Center</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        :root {
            --primary: #ff4d4d;
            --secondary: #00d4ff;
            --dark: #0f0f0f;
            --light: #f8f9fa;
            --gray: #333;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Preloader */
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

        /* Header */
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

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            padding-top: 100px;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
        }
        .hero-content {
            max-width: 900px;
            padding: 0 20px;
            z-index: 2;
        }
        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: slideIn 1s ease-out;
        }
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            opacity: 0.9;
            animation: fadeInUp 1.2s ease-out;
        }
        .cta-btn {
            padding: 18px 50px;
            font-size: 1.3rem;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary), #ff6b6b);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(255,77,77,0.4);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }
        .cta-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.6s;
        }
        .cta-btn:hover::before { left: 100%; }
        .cta-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255,77,77,0.6);
        }

        .hero-img {
            width: 90%;
            max-width: 1200px;
            margin-top: 60px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: float 6s ease-in-out infinite;
            border: 5px solid rgba(255,77,77,0.3);
        }

        /* Footer */
        footer {
            background: #111;
            padding: 50px 5% 30px;
            text-align: center;
            border-top: 1px solid #333;
        }
        .social-links a {
            color: white;
            font-size: 1.8rem;
            margin: 0 15px;
            transition: 0.3s;
        }
        .social-links a:hover {
            color: var(--primary);
            transform: translateY(-5px);
        }
        footer p {
            margin-top: 20px;
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes fadeInUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-25px); } }

        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 { font-size: 3.5rem; }
            .hero p { font-size: 1.3rem; }
        }
        @media (max-width: 768px) {
            header { padding: 15px 5%; flex-direction: column; gap: 15px; }
            nav a { margin: 0 10px; }
            .hero h1 { font-size: 2.8rem; }
            .hero p { font-size: 1.1rem; }
            .cta-btn { padding: 15px 40px; font-size: 1.1rem; }
            .hero-img { width: 95%; margin-top: 40px; }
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
            <a href="#home">Home</a>
            <a href="about">About</a>
         
            <a href="contact">Contact</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>BUILD STRENGTH.<br>BUILD CONFIDENCE.</h1>
            <p>Join the ultimate fitness revolution. Transform your body, transform your life.</p>
            <button a href="contact" class="cta-btn">START YOUR JOURNEY</button>
        </div>
        <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80" 
             alt="Premium Gym Interior" class="hero-img">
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

        // Pulse animation for preloader logo
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>