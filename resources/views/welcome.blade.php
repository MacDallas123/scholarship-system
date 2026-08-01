{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Scholarship Platform') }} - Your Gateway to Global Education</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --secondary: #764ba2;
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-hover: linear-gradient(135deg, #5a67d8 0%, #6b3d8a 100%);
        }
        
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            transition: all 0.3s ease;
            background: transparent;
        }
        
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.08);
            padding: 12px 0;
        }
        
        .navbar .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .navbar-brand .logo-icon {
            width: 42px;
            height: 42px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .navbar-brand .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand .logo-text span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }
        
        .navbar-links a {
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
            position: relative;
        }
        
        .navbar-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient);
            transition: width 0.3s ease;
        }
        
        .navbar-links a:hover::after {
            width: 100%;
        }
        
        .navbar-links a:hover {
            color: var(--primary);
        }
        
        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .btn-login {
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            color: var(--primary);
            background: transparent;
            border: 2px solid var(--primary);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-login:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn-register {
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            color: white;
            background: var(--gradient);
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-dashboard {
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            color: white;
            background: var(--gradient);
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
        }
        
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #1a1a2e;
            cursor: pointer;
        }
        
        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 24px 80px;
            background: linear-gradient(180deg, #f8faff 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .hero .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-content {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            color: var(--primary);
            width: fit-content;
            border: 1px solid rgba(102, 126, 234, 0.15);
        }
        
        .hero h1 {
            font-size: clamp(40px, 5vw, 64px);
            font-weight: 900;
            line-height: 1.08;
            color: #1a1a2e;
            letter-spacing: -1.5px;
        }
        
        .hero h1 .highlight {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero p {
            font-size: 18px;
            color: #4a5568;
            line-height: 1.7;
            max-width: 520px;
        }
        
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 8px;
        }
        
        .btn-hero-primary {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            color: white;
            background: var(--gradient);
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.35);
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(102, 126, 234, 0.45);
        }
        
        .btn-hero-secondary {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
            background: transparent;
            border: 2px solid var(--primary);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-hero-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.25);
        }
        
        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 8px;
            padding-top: 24px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
        }
        
        .hero-stats .stat .number {
            font-size: 28px;
            font-weight: 800;
            color: #1a1a2e;
        }
        
        .hero-stats .stat .label {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }
        
        .hero-image .image-wrapper {
            width: 100%;
            max-width: 560px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
        }
        
        .hero-image .image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* ===== SECTION TITLES ===== */
        .section-title {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 60px;
        }
        
        .section-title .badge {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 8px;
        }
        
        .section-title h2 {
            font-size: clamp(32px, 3vw, 40px);
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 12px;
        }
        
        .section-title h2 span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-title p {
            color: #4a5568;
            font-size: 18px;
            line-height: 1.6;
        }
        
        /* ===== HOW IT WORKS ===== */
        .how-it-works {
            padding: 80px 24px;
            background: #ffffff;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .step-card {
            text-align: center;
            padding: 32px 24px;
            border-radius: 20px;
            background: #f8faff;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.08);
            position: relative;
        }
        
        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.1);
            background: white;
        }
        
        .step-number {
            width: 64px;
            height: 64px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            color: white;
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .step-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        
        .step-card p {
            color: #4a5568;
            line-height: 1.6;
            font-size: 15px;
        }
        
        .step-card .step-icon {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 16px;
            display: block;
        }
        
        /* ===== UNIVERSITIES ===== */
        .universities-section {
            padding: 80px 24px;
            background: #f8faff;
        }
        
        .universities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .university-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.08);
            text-decoration: none;
            display: block;
        }
        
        .university-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.12);
            border-color: var(--primary);
        }
        
        .university-card .uni-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }
        
        .university-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
        }
        
        .university-card p {
            font-size: 13px;
            color: #718096;
        }
        
        .university-card .uni-link {
            display: inline-block;
            margin-top: 8px;
            font-size: 13px;
            color: var(--primary);
            font-weight: 600;
        }
        
        /* ===== TESTIMONIALS ===== */
        .testimonials-section {
            padding: 80px 24px;
            background: #ffffff;
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .testimonial-card {
            background: #f8faff;
            border-radius: 20px;
            padding: 32px;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.08);
        }
        
        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.08);
            background: white;
        }
        
        .testimonial-card .stars {
            color: #f59e0b;
            margin-bottom: 12px;
            font-size: 16px;
        }
        
        .testimonial-card blockquote {
            color: #1a1a2e;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 16px;
            font-style: italic;
        }
        
        .testimonial-card .author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .testimonial-card .author img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .testimonial-card .author .name {
            font-weight: 700;
            color: #1a1a2e;
            font-size: 15px;
        }
        
        .testimonial-card .author .role {
            font-size: 13px;
            color: #718096;
        }
        
        /* ===== FAQ ===== */
        .faq-section {
            padding: 80px 24px;
            background: #f8faff;
        }
        
        .faq-grid {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .faq-item {
            background: white;
            border-radius: 12px;
            border: 1px solid rgba(102, 126, 234, 0.08);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            border-color: var(--primary);
        }
        
        .faq-question {
            padding: 20px 24px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            transition: all 0.3s ease;
        }
        
        .faq-question:hover {
            color: var(--primary);
        }
        
        .faq-question .icon {
            font-size: 18px;
            color: var(--primary);
            transition: transform 0.3s ease;
            flex-shrink: 0;
            margin-left: 16px;
        }
        
        .faq-item.active .faq-question .icon {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        
        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 0 24px 20px;
        }
        
        .faq-answer p {
            color: #4a5568;
            line-height: 1.7;
            font-size: 15px;
        }
        
        /* ===== CTA ===== */
        .cta-section {
            padding: 80px 24px;
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.05;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .cta-content h2 {
            font-size: clamp(32px, 3vw, 44px);
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
        }
        
        .cta-content p {
            font-size: 18px;
            color: rgba(255,255,255,0.9);
            max-width: 560px;
            margin: 0 auto 32px;
        }
        
        .cta-content .btn-white {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
            background: white;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        }
        
        .cta-content .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: #1a1a2e;
            padding: 48px 24px;
        }
        
        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }
        
        .footer h4 {
            color: white;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .footer p, .footer a {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .footer a {
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--primary);
        }
        
        .footer ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .footer .social-links {
            display: flex;
            gap: 12px;
        }
        
        .footer .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .footer .social-links a:hover {
            background: var(--primary);
            color: white;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.06);
            margin-top: 32px;
            padding-top: 24px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .hero .container {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .hero p {
                max-width: 100%;
                margin: 0 auto;
            }
            
            .hero-badge {
                margin: 0 auto;
            }
            
            .hero-actions {
                justify-content: center;
            }
            
            .hero-stats {
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .navbar-links {
                display: none;
            }
            
            .navbar-links.open {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                padding: 24px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                gap: 16px;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .hero {
                padding: 80px 16px 60px;
            }
            
            .hero h1 {
                font-size: 32px;
            }
            
            .hero p {
                font-size: 16px;
            }
            
            .hero-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-actions a {
                width: 100%;
                justify-content: center;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 12px;
                align-items: center;
            }
            
            .nav-buttons .btn-login {
                display: none;
            }
            
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .universities-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .navbar .container {
                padding: 0 16px;
            }
            
            .navbar-brand .logo-text {
                font-size: 18px;
            }
            
            .hero h1 {
                font-size: 28px;
            }
            
            .universities-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .steps-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="logo-text">Scholarship<span> Hub</span></span>
            </a>
            
            <ul class="navbar-links" id="navLinks">
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#universities">Universities</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
            
            <div class="nav-buttons">
                @auth
                    <a href="{{ auth()->user()->isStudent() ? route('student.dashboard') : (auth()->user()->isUniversity() ? route('university.dashboard') : route('admin.dashboard')) }}" 
                       class="btn-dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn-register">
                        <i class="fas fa-user-plus"></i> Get Started
                    </a>
                @endauth
            </div>
            
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
   <section class="hero" id="home">
        <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; text-align: center;">
            <div class="hero-content" data-aos="fade-up" data-aos-duration="800" style="display: flex; flex-direction: column; align-items: center; justify-content: center; max-width: 1100px; margin: 0 auto; width: 100%;">
            <div class="hero-badge">
                <i class="fas fa-rocket"></i> Launch Your Global Education Journey
            </div>
            <h1 style="font-size: clamp(2rem, 5vw, 4rem); line-height: 1.2; margin-bottom: 1rem;">
                Your Gateway to <span class="highlight" style="display: inline-block;">International Scholarships</span>
            </h1>
            <p style="max-width: 100%; width: 100%; ch-width: 65ch; font-size: clamp(1rem, 2.5vw, 1.25rem); line-height: 1.6;">
                Connect with top universities worldwide, apply for scholarships, and turn your academic dreams into reality. Start your journey today.
            </p>

            <div class="hero-actions" style="display: flex; justify-content: center; gap: 15px; width: 100%;">
                @guest
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    <i class="fas fa-graduation-cap"></i> Get Started Free
                </a>
                <a href="#how-it-works" class="btn-hero-secondary">
                    <i class="fas fa-play-circle"></i> Learn More
                </a>
                @else
                <a href="{{ auth()->user()->isStudent() ? route('student.dashboard') : (auth()->user()->isUniversity() ? route('university.dashboard') : route('admin.dashboard')) }}" class="btn-hero-primary">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                @endauth
            </div>
            <div class="hero-stats" style="display: flex; justify-content: center; gap: 30px; width: 100%;">
                <div class="stat">
                <span class="number">2,500+</span>
                <span class="label">Active Students</span>
                </div>
                <div class="stat">
                <span class="number">120+</span>
                <span class="label">Partner Universities</span>
                </div>
                <div class="stat">
                <span class="number">5,000+</span>
                <span class="label">Applications Processed</span>
                </div>
            </div>
            </div>
        </div>
    </section>



    <!-- ===== HOW IT WORKS ===== -->
    <section class="how-it-works" id="how-it-works">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Process</span>
            <h2>How It <span>Works</span></h2>
            <p>Getting started is easy. Follow these simple steps to begin your scholarship journey.</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                <div class="step-number">1</div>
                <span class="step-icon"><i class="fas fa-user-plus"></i></span>
                <h3>Create Account</h3>
                <p>Sign up for free and create your student profile. Fill in your academic background and preferences.</p>
            </div>
            
            <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                <div class="step-number">2</div>
                <span class="step-icon"><i class="fas fa-search"></i></span>
                <h3>Find Opportunities</h3>
                <p>Browse through thousands of scholarships from top universities worldwide. Use filters to find the perfect match.</p>
            </div>
            
            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">3</div>
                <span class="step-icon"><i class="fas fa-paper-plane"></i></span>
                <h3>Apply & Get Accepted</h3>
                <p>Submit your application with required documents and fees. Track your status and get accepted to your dream university.</p>
            </div>

            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">4</div>
                <span class="step-icon text-success" aria-hidden="true">
                    <i class="fas fa-check-circle fa-lg"></i>
                </span>

                <h3>recieve confirmation mails</h3>
                <p>Once submittion send and payment confirm , you recieve a confirmation mail for processing of datas. Track your status and get accepted to your dream university.</p>
            </div>
        </div>
    </section>

    <!-- ===== UNIVERSITIES ===== -->
    <section class="universities-section" id="universities">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Partners</span>
            <h2>Top <span>Universities</span></h2>
            <p>We partner with prestigious universities around the world to bring you the best scholarship opportunities.</p>
        </div>
        
        <div class="universities-grid">
            @php
                $universities = [
                    ['name' => 'Harvard University', 'location' => 'USA', 'color' => '#e74c3c', 'url' => 'https://www.harvard.edu'],
                    ['name' => 'Stanford University', 'location' => 'USA', 'color' => '#3498db', 'url' => 'https://www.stanford.edu'],
                    ['name' => 'University of Cambridge', 'location' => 'UK', 'color' => '#f39c12', 'url' => 'https://www.cam.ac.uk'],
                    ['name' => 'University of Oxford', 'location' => 'UK', 'color' => '#2ecc71', 'url' => 'https://www.ox.ac.uk'],
                    ['name' => 'MIT', 'location' => 'USA', 'color' => '#9b59b6', 'url' => 'https://www.mit.edu'],
                    ['name' => 'University of Toronto', 'location' => 'Canada', 'color' => '#e67e22', 'url' => 'https://www.utoronto.ca'],
                    ['name' => 'University of Melbourne', 'location' => 'Australia', 'color' => '#1abc9c', 'url' => 'https://www.unimelb.edu.au'],
                    ['name' => 'ETH Zurich', 'location' => 'Switzerland', 'color' => '#34495e', 'url' => 'https://ethz.ch'],
                ];
            @endphp
            
            @foreach($universities as $uni)
                <a href="{{ $uni['url'] }}" target="_blank" class="university-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <div class="uni-icon" style="background: {{ $uni['color'] }};">
                        <i class="fas fa-university"></i>
                    </div>
                    <h4>{{ $uni['name'] }}</h4>
                    <p>{{ $uni['location'] }}</p>
                    <span class="uni-link">Visit Website <i class="fas fa-external-link-alt"></i></span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="testimonials-section" id="testimonials">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Testimonials</span>
            <h2>What Our <span>Students Say</span></h2>
            <p>Hear from students who have successfully secured scholarships through our platform.</p>
        </div>
        
        <div class="testimonials-grid">
            @php
                $testimonials = [
                    [
                        'name' => 'Sarah Johnson',
                        'role' => 'PhD Student at Harvard',
                        'image' => 'https://i.pravatar.cc/150?img=1',
                        'text' => 'This platform completely changed my academic journey. I found the perfect scholarship and am now studying at my dream university.',
                        'rating' => 5
                    ],
                    [
                        'name' => 'Michael Chen',
                        'role' => "Master's Student at Cambridge",
                        'image' => 'https://i.pravatar.cc/150?img=2',
                        'text' => 'The application process was seamless. The team guided me every step of the way. I highly recommend this platform to every student.',
                        'rating' => 5
                    ],
                    [
                        'name' => 'Emily Rodriguez',
                        'role' => 'Undergraduate at Stanford',
                        'image' => 'https://i.pravatar.cc/150?img=3',
                        'text' => 'I never thought I could afford studying abroad. This platform made it possible. Thank you for making my dream come true!',
                        'rating' => 5
                    ],
                    [
                        'name' => 'David Kim',
                        'role' => 'MBA Candidate at Oxford',
                        'image' => 'https://i.pravatar.cc/150?img=4',
                        'text' => 'The scholarship matching system is incredible. I found opportunities I never knew existed. This is a game-changer for international students.',
                        'rating' => 5
                    ],
                ];
            @endphp
            
            @foreach($testimonials as $testimonial)
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="stars">
                        @for($i = 0; $i < $testimonial['rating']; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <blockquote>"{{ $testimonial['text'] }}"</blockquote>
                    <div class="author">
                        <img src="{{ $testimonial['image'] }}" alt="{{ $testimonial['name'] }}">
                        <div>
                            <div class="name">{{ $testimonial['name'] }}</div>
                            <div class="role">{{ $testimonial['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ===== FAQ ===== -->
    <section class="faq-section" id="faq">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">FAQ</span>
            <h2>Frequently Asked <span>Questions</span></h2>
            <p>Find answers to common questions about our scholarship platform.</p>
        </div>
        
        <div class="faq-grid" data-aos="fade-up">
            @php
                $faqs = [
                    [
                        'question' => 'How do I apply for a scholarship?',
                        'answer' => 'To apply for a scholarship, create an account, complete your profile, browse available scholarships, and submit your application with the required documents. Our platform will guide you through each step of the process.'
                    ],
                    [
                        'question' => 'Is there a fee to use the platform?',
                        'answer' => 'Creating an account and browsing scholarships is completely free. There is a small processing fee when you submit an application, which covers document verification and application processing.'
                    ],
                    [
                        'question' => 'What documents do I need to submit?',
                        'answer' => 'Typically, you will need to submit your academic transcripts, CV/resume, recommendation letters, a motivation letter, and a copy of your passport. Specific requirements may vary by scholarship.'
                    ],
                    [
                        'question' => 'How long does the application process take?',
                        'answer' => 'The application process typically takes 4-6 weeks from submission to decision. This includes document verification, review by the university, and final decision making.'
                    ],
                    [
                        'question' => 'Can I apply to multiple scholarships?',
                        'answer' => 'Yes, you can apply to multiple scholarships simultaneously. Our platform allows you to track all your applications in one place and monitor their status.'
                    ],
                    [
                        'question' => 'What happens after I submit my application?',
                        'answer' => 'After submission, your application goes through verification, payment confirmation, and review by the university. You will receive email notifications at each stage of the process.'
                    ],
                    [
                        'question' => 'Is my personal information secure?',
                        'answer' => 'Yes, we take data security seriously. All your personal information is encrypted and protected using enterprise-grade security measures. We never share your data with third parties without your consent.'
                    ],
                    [
                        'question' => 'What if my application is rejected?',
                        'answer' => 'If your application is rejected, you will receive feedback from the university. You can use this feedback to improve your application for future opportunities.'
                    ],
                ];
            @endphp
            
            @foreach($faqs as $index => $faq)
                <div class="faq-item" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span>{{ $faq['question'] }}</span>
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>{{ $faq['answer'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ===== CTA SECTION ===== -->
    <section class="cta-section">
        <div class="cta-content" data-aos="fade-up">
            <h2>Ready to Start Your<br>Global Education Journey?</h2>
            <p>Join thousands of students who have found their dream scholarships through our platform.</p>
            @guest
                <a href="{{ route('register') }}" class="btn-white">
                    <i class="fas fa-rocket"></i> Get Started Today
                </a>
            @else
                <a href="{{ auth()->user()->isStudent() ? route('student.dashboard') : (auth()->user()->isUniversity() ? route('university.dashboard') : route('admin.dashboard')) }}" 
                   class="btn-white">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
            @endauth
            <p style="color: rgba(255,255,255,0.7); font-size: 14px; margin-top: 16px;">
                <i class="fas fa-lock"></i> Free to sign up • No credit card required
            </p>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                        <div style="width: 36px; height: 36px; background: var(--gradient); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span style="font-size: 20px; font-weight: 700; color: white;">Scholar<span style="color: var(--primary);">Hub</span></span>
                    </div>
                    <p style="max-width: 260px; line-height: 1.6;">
                        Your gateway to international scholarships and global education opportunities.
                    </p>
                </div>
                
                <div>
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#universities">Universities</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4>Connect</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                    <p style="margin-top: 12px;">
                        <i class="fas fa-envelope"></i> support@scholarhub.com
                    </p>
                    <p>
                        <i class="fas fa-phone"></i> +1 (555) 123-4567
                    </p>
                </div>
            </div>
            
            <div class="footer-bottom">
                &copy; {{ date('Y') }} ScholarHub. All rights reserved. Since 1997 and now in Africa for students worldwide.
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
        
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        
        mobileToggle.addEventListener('click', function() {
            navLinks.classList.toggle('open');
            const icon = this.querySelector('i');
            if (navLinks.classList.contains('open')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
        
        // Close mobile menu on link click
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('click', function() {
                navLinks.classList.remove('open');
                document.querySelector('#mobileToggle i').className = 'fas fa-bars';
            });
        });
        
        // FAQ Toggle
        function toggleFaq(button) {
            const item = button.closest('.faq-item');
            const isActive = item.classList.contains('active');
            
            // Close all FAQ items
            document.querySelectorAll('.faq-item').forEach(el => {
                el.classList.remove('active');
            });
            
            // Open the clicked one if it wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        }
        
        // Open first FAQ item by default
        document.querySelector('.faq-item')?.classList.add('active');
    </script>
</body>
</html>