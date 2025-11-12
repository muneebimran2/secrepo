<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Contact FitGym - Get in Touch | Premium Fitness Support"/>
    <meta name="keywords" content="gym contact, fitness inquiry, gym membership"/>
    <title>Contact Us - FitGym Premium Fitness</title>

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

        /* Preloader - SAME */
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

        /* Header - EXACT SAME */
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

        /* Contact Hero */
        .contact-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 140px 20px 80px;
            background: linear-gradient(rgba(0,0,0,0.78), rgba(0,0,0,0.88)), 
                        url('https://images.unsplash.com/photo-1549570652-97324981a6fd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
        }
        .contact-hero h1 {
            font-size: 4.8rem;
            font-weight: 800;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            animation: slideIn 1s ease-out;
        }
        .contact-hero p {
            font-size: 1.4rem;
            max-width: 700px;
            opacity: 0.9;
            animation: fadeInUp 1.2s ease-out;
        }

        /* Contact Form Section */
        .form-section {
            padding: 100px 5%;
            background: var(--gray);
        }
        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,77,77,0.2);
            border-radius: 25px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .form-group {
            position: relative;
            margin-bottom: 30px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255,255,255,0.1);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(255,77,77,0.3);
        }
        .form-group label {
            position: absolute;
            top: 15px;
            left: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 1.1rem;
            pointer-events: none;
            transition: 0.3s;
        }
        .form-group input:focus ~ label,
        .form-group input:valid ~ label,
        .form-group textarea:focus ~ label,
        .form-group textarea:valid ~ label {
            top: -12px;
            left: 15px;
            font-size: 0.9rem;
            background: var(--gray);
            padding: 0 10px;
            color: var(--primary);
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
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
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.6s;
        }
        .submit-btn:hover::before { left: 100%; }
        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255,77,77,0.6);
        }

        /* Contact Info */
        .contact-info {
            margin-top: 60px;
            text-align: center;
            padding: 40px;
            background: rgba(0,0,0,0.3);
            border-radius: 20px;
        }
        .contact-info h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--primary);
        }
        .contact-info p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 10px 0;
        }
        .contact-info a {
            color: var(--secondary);
            text-decoration: none;
        }

        /* Footer - SAME */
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
        @media (max-width: 768px) {
            header { flex-direction: column; gap: 15px; padding: 15px 5%; }
            .contact-hero h1 { font-size: 3rem; }
            .form-container { padding: 40px 25px; }
            .submit-btn { font-size: 1.1rem; padding: 16px; }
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

    <!-- Contact Hero -->
    <section class="contact-hero">
        <h1>GET IN TOUCH</h1>
        <p>Have questions? Ready to start your fitness journey? We're here 24/7.</p>
    </section>

    <!-- Form Section -->
    <section class="form-section">
        <div class="form-container">
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" required />
                    <label>Your Name</label>
                </div>
                <div class="form-group">
                    <input type="email" name="email" required />
                    <label>Your Email</label>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="5" required></textarea>
                    <label>Your Message</label>
                </div>
                <button type="submit" class="submit-btn">SEND MESSAGE</button>
            </form>
            @if(session('success'))
    <div style="margin-top: 25px; padding: 20px; background: rgba(0, 255, 0, 0.2); 
                border: 2px solid #0f0; border-radius: 20px; text-align: center; 
                color: #0ff; font-weight: 700; font-size: 1.1rem; 
                animation: fadeInUp 0.8s;">
        {{ session('success') }}
    </div>
@endif

            <div class="contact-info">
                <h3>Visit Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Fitness Street, karchi , pakistan</p>
                <p><i class="fas fa-phone"></i> <a href="tel:+919876543210">+91 98765 43210</a></p>
                <p><i class="fas fa-envelope"></i> <a href="mailto:info@fitgym.com">info@fitgym.com</a></p>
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
        <p>© 2025 FitGym. All Rights Reserved. | Premium Fitness Redefined</p>
    </footer>

    <script>
        // Preloader
        window.addEventListener('load', () => {
            document.querySelector('.preloader').classList.add('hide');
        });

        // Header scroll
        window.addEventListener('scroll', () => {
            document.querySelector('header').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Pulse for preloader
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.15); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>