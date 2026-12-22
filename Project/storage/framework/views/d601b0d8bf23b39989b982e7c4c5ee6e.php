<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GardenCare – Garden Maintenance Management System</title>

    <!-- Google Fonts: DM Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons 1.11.3 (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --forest-primary: #18442a;
            --forest-dark: #0d2818;
            --forest-hover: #123520;
            --mint-light: #eaf5ed;
            --mint-soft: #f4faf6;
            --sand-border: #e3ece6;
            --text-dark: #1b2820;
            --text-muted: #64746b;
            --font-heading: 'Playfair Display', Georgia, serif;
            --font-body: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            font-family: var(--font-body);
            color: var(--text-dark);
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-heading {
            font-family: var(--font-heading);
            color: var(--forest-dark);
            font-weight: 700;
        }

        /* Fluid Full-Width Container Overrides (Removes empty side gutters) */
        .container {
            width: 100% !important;
            max-width: 94% !important;
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }

        @media (min-width: 1200px) {
            .container {
                max-width: 94% !important;
                padding-left: 2.5rem !important;
                padding-right: 2.5rem !important;
            }
        }

        @media (min-width: 1600px) {
            .container {
                max-width: 93% !important;
                padding-left: 3.5rem !important;
                padding-right: 3.5rem !important;
            }
        }

        /* Top Header Navbar */
        .landing-navbar {
            background-color: #ffffff;
            padding: 1rem 0;
            box-shadow: 0 1px 10px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .landing-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: var(--forest-dark);
        }

        .brand-icon-circle {
            width: 40px;
            height: 40px;
            background-color: var(--forest-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.25rem;
        }

        .brand-titles h5 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.1;
        }

        .brand-titles small {
            font-size: 0.75rem;
            color: var(--text-muted);
            letter-spacing: 0.02em;
        }

        .landing-nav-links {
            display: flex;
            gap: 1.75rem;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .landing-nav-links a {
            color: #415248;
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .landing-nav-links a:hover,
        .landing-nav-links a.active {
            color: var(--forest-primary);
            font-weight: 600;
        }

        .btn-admin-login {
            background-color: transparent;
            color: var(--forest-primary) !important;
            border: 1px solid var(--forest-primary);
            padding: 0.5rem 1rem;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-admin-login:hover {
            background-color: var(--forest-primary);
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(24, 68, 42, 0.2);
        }

        /* Hero Section */
        .hero-landing-section {
            background: linear-gradient(135deg, #f0f7f2 0%, #e3f2e8 60%, #d8ebd2 100%);
            padding: 4.5rem 0 3.5rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-pretitle {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--forest-primary);
            text-transform: uppercase;
            margin-bottom: 0.75rem;
            display: block;
        }

        .hero-headline {
            font-size: 3.4rem;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
            color: var(--forest-dark);
        }

        .hero-desc {
            font-size: 1.1rem;
            color: #4b6354;
            max-width: 520px;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .btn-hero-solid {
            background-color: var(--forest-primary);
            color: #ffffff;
            border-radius: 30px;
            padding: 0.75rem 1.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 14px rgba(24, 68, 42, 0.2);
            transition: all 0.2s ease;
        }

        .btn-hero-solid:hover {
            background-color: var(--forest-hover);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-hero-outline {
            background-color: #ffffff;
            color: var(--forest-dark);
            border: 1px solid var(--sand-border);
            border-radius: 30px;
            padding: 0.75rem 1.7rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        .btn-hero-outline:hover {
            background-color: #f7faf8;
            color: var(--forest-primary);
        }

        .hero-features-row {
            display: flex;
            gap: 1.5rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .hero-feature-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .hero-feature-icon {
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(24, 68, 42, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--forest-primary);
            font-size: 1rem;
        }

        .hero-feature-text strong {
            font-size: 0.82rem;
            color: var(--forest-dark);
            display: block;
            line-height: 1.1;
        }

        .hero-feature-text small {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .hero-visual-frame {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(13, 40, 24, 0.14);
            height: 440px;
            background-color: #123520;
        }

        .hero-visual-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .hero-visual-frame:hover .hero-visual-img {
            transform: scale(1.03);
        }

        .hero-visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(13, 40, 24, 0.1) 0%, rgba(13, 40, 24, 0.35) 45%, rgba(13, 40, 24, 0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2rem 1.75rem;
            color: #ffffff;
            z-index: 2;
        }

        .hero-visual-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            padding: 0.35rem 0.85rem;
            border-radius: 30px;
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            width: fit-content;
        }

        .about-visual-frame {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 350px;
            background-color: #1a422e;
            box-shadow: 0 12px 30px rgba(13, 40, 24, 0.1);
        }

        .about-visual-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .about-visual-frame:hover .about-visual-img {
            transform: scale(1.03);
        }

        .about-visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.05) 0%, rgba(13, 40, 24, 0.3) 40%, rgba(13, 40, 24, 0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.5rem 1.75rem 2.25rem 1.75rem;
            z-index: 2;
        }

        /* Section Headers */
        .section-label {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #2e7d4c;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: block;
        }

        .section-title {
            font-size: 2.3rem;
            margin-bottom: 0.65rem;
            color: var(--forest-dark);
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 0.98rem;
            max-width: 600px;
        }

        /* Service Cards */
        .service-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 14px;
            padding: 1.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.25s ease;
            text-decoration: none;
            color: inherit;
        }

        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(24, 68, 42, 0.08);
            border-color: #b8d9c4;
            color: inherit;
        }

        .service-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background-color: #eaf5ed;
            color: var(--forest-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            min-width: 52px;
        }

        .service-arrow-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #f1f6f3;
            color: #4b6354;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            min-width: 32px;
            transition: all 0.2s ease;
        }

        .service-card:hover .service-arrow-circle {
            background-color: var(--forest-primary);
            color: #ffffff;
        }

        /* Featured Garden Cards */
        .featured-garden-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.03);
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .featured-garden-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(24, 68, 42, 0.1);
        }

        .featured-card-img-holder {
            height: 180px;
            position: relative;
            background: linear-gradient(135deg, #18442a 0%, #2e7d4c 100%);
            overflow: hidden;
        }

        .featured-card-img-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .featured-garden-card:hover .featured-card-img-holder img {
            transform: scale(1.05);
        }

        /* The Advantage Section */
        .advantage-banner {
            background: linear-gradient(135deg, #eaf5ed 0%, #d8ece0 100%);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            margin: 4rem 0;
            border: 1px solid #d1e5d8;
        }

        .advantage-pillar-box {
            text-align: center;
            padding: 1.25rem 0.75rem;
        }

        .advantage-pillar-icon {
            font-size: 2rem;
            color: var(--forest-primary);
            margin-bottom: 0.65rem;
            display: block;
        }

        /* Contact Section */
        .contact-card-box {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 18px;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }

        /* Footer */
        .landing-footer {
            background-color: var(--forest-dark);
            color: #d6e8de;
            padding: 4.5rem 0 2rem 0;
        }

        .footer-heading {
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .footer-links-list a {
            color: #a3c4b2;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s ease;
        }

        .footer-links-list a:hover {
            color: #ffffff;
        }

        .social-circle-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            margin-right: 0.5rem;
            transition: all 0.2s ease;
        }

        .social-circle-link:hover {
            background-color: #52b788;
            color: #ffffff;
            transform: translateY(-2px);
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">
</head>
<body>

    <!-- Header Navigation Bar (Matching Mockup) -->
    <nav class="landing-navbar">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Brand -->
            <a href="<?php echo e(route('home')); ?>" class="landing-brand">
                <div class="brand-icon-circle">
                    <i class="bi bi-flower2"></i>
                </div>
                <div class="brand-titles">
                    <h5>GardenCare</h5>
                    <small>Garden Maintenance System</small>
                </div>
            </a>

            <!-- Menu Navigation Links -->
            <ul class="landing-nav-links d-none d-lg-flex">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#gardens">Our Gardens</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <!-- Account / Portal Action Buttons (Responsive Mobile Design) -->
            <div class="d-flex align-items-center gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route(Auth::user()->dashboardRouteName())); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.88rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-speedometer2"></i> <span class="d-none d-sm-inline">My </span>Portal
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-none d-sm-inline-flex align-items-center gap-1" style="font-size: 0.88rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.88rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-person-fill"></i> <span class="d-none d-sm-inline">Login</span><span class="visually-hidden">Admin Login</span><span class="d-inline d-sm-none">Login</span>
                    </a>
                <?php endif; ?>
                <button class="btn btn-outline-success navbar-toggler d-lg-none border-0 fs-3 p-1 text-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavOffcanvas" aria-controls="mobileNavOffcanvas" aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Offcanvas Menu (Responsive Mobile Design) -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNavOffcanvas" aria-labelledby="mobileNavLabel">
        <div class="offcanvas-header border-bottom">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-icon-circle" style="width: 34px; height: 34px; font-size: 1rem;">
                    <i class="bi bi-flower2"></i>
                </div>
                <h6 class="mb-0 fw-bold" id="mobileNavLabel">GardenCare</h6>
            </div>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
            <ul class="list-unstyled d-flex flex-column gap-3 mb-0 fs-5">
                <li><a href="#home" class="text-decoration-none text-dark fw-semibold" data-bs-dismiss="offcanvas"><i class="bi bi-house me-2 text-success"></i> Home</a></li>
                <li><a href="#about" class="text-decoration-none text-dark fw-semibold" data-bs-dismiss="offcanvas"><i class="bi bi-info-circle me-2 text-success"></i> About</a></li>
                <li><a href="#services" class="text-decoration-none text-dark fw-semibold" data-bs-dismiss="offcanvas"><i class="bi bi-gear me-2 text-success"></i> Services</a></li>
                <li><a href="#gardens" class="text-decoration-none text-dark fw-semibold" data-bs-dismiss="offcanvas"><i class="bi bi-flower1 me-2 text-success"></i> Our Gardens</a></li>
                <li><a href="#contact" class="text-decoration-none text-dark fw-semibold" data-bs-dismiss="offcanvas"><i class="bi bi-envelope me-2 text-success"></i> Contact</a></li>
            </ul>

            <div class="border-top pt-4">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route(Auth::user()->dashboardRouteName())); ?>" class="btn btn-hero-solid w-100 justify-content-center py-2 mb-2">
                        <i class="bi bi-speedometer2 me-1"></i> My Portal
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-hero-solid w-100 justify-content-center py-2 mb-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Account Login
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-success w-100 justify-content-center py-2 mb-2 rounded-pill fw-semibold">
                        <i class="bi bi-person-plus me-1"></i> Customer Register
                    </a>
                <?php endif; ?>
                <p class="small text-muted text-center mb-0">&copy; <?php echo e(date('Y')); ?> GardenCare System</p>
            </div>
        </div>
    </div>

    <!-- Hero Section (Matching Mockup) -->
    <section class="hero-landing-section" id="home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="hero-pretitle gc-hero-enter gc-delay-1">Welcome to GardenCare</span>
                    <h1 class="hero-headline gc-hero-enter gc-delay-2">Grow a Greener,<br>Happier Garden</h1>
                    <p class="hero-desc gc-hero-enter gc-delay-3">
                        Thoughtful garden care, beautiful green spaces, and smarter garden management — all in one place.
                    </p>

                    <div class="d-flex flex-wrap gap-3 align-items-center gc-hero-enter gc-delay-4">
                        <a href="#gardens" class="btn-hero-solid">
                            <i class="bi bi-flower1"></i> Explore Our Gardens <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="#about" class="btn-hero-outline">
                            Learn More <i class="bi bi-play-circle-fill text-success ms-1"></i>
                        </a>
                    </div>

                    <!-- 3 Feature Badges -->
                    <div class="hero-features-row gc-hero-enter gc-delay-5">
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="bi bi-flower2"></i></div>
                            <div class="hero-feature-text">
                                <strong>Healthy Plants</strong>
                                <small>Better Tomorrow</small>
                            </div>
                        </div>
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="bi bi-droplet-half"></i></div>
                            <div class="hero-feature-text">
                                <strong>Smart Maintenance</strong>
                                <small>Less Effort</small>
                            </div>
                        </div>
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="bi bi-heart"></i></div>
                            <div class="hero-feature-text">
                                <strong>Beautiful Spaces</strong>
                                <small>More Happiness</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Pergola Garden Landscape Art -->
                <div class="col-lg-5 gc-hero-enter gc-delay-3">
                    <div class="hero-visual-frame">
                        <img src="<?php echo e(asset('images/hero-botanical-sanctuary.jpg')); ?>" 
                             alt="Botanical Landscape Sanctuary - Pergola and Garden Pathway" 
                             class="hero-visual-img"
                             loading="eager">
                        <div class="hero-visual-overlay">
                            <div class="hero-visual-badge gc-float-slow">
                                <i class="bi bi-flower2"></i> Botanical Sanctuary
                            </div>
                            <h4 class="fw-bold mb-1 text-white" style="font-family: var(--font-heading); font-size: 1.6rem; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">Botanical Landscape Sanctuary</h4>
                            <p class="small text-white text-opacity-90 mb-0" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5); font-size: 0.92rem;">Organic foliage, heritage perennials &amp; living pergolas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section (Matching Mockup) -->
    <section class="py-5 my-4" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-label">About GardenCare</span>
                    <h2 class="section-title">About GardenCare</h2>
                    <p class="text-secondary leading-relaxed mb-4" style="line-height: 1.8;">
                        GardenCare is a simple and efficient garden maintenance management system designed to help you organize, track and maintain your gardens with ease. Our goal is to make garden care smarter, greener and more sustainable for everyone.
                    </p>
                    <a href="#services" class="btn-hero-solid">
                        <i class="bi bi-leaf"></i> Learn More <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="about-visual-frame shadow-sm">
                            <img src="<?php echo e(asset('images/about-landscape-architecture.jpg')); ?>" 
                                 alt="Nature-Inspired Architecture - Professionally Designed Garden" 
                                 class="about-visual-img"
                                 loading="lazy">
                            <div class="about-visual-overlay">
                                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-2 small fw-semibold" style="width: fit-content; backdrop-filter: blur(4px);">
                                    <i class="bi bi-compass me-1"></i> Garden Architecture
                                </span>
                                <div class="fw-bold fs-5 text-white" style="text-shadow: 0 2px 6px rgba(0,0,0,0.6);">Nature-Inspired Architecture</div>
                            </div>
                        </div>

                        <!-- Floating Badge from Mockup -->
                        <div class="position-absolute bottom-0 end-0 m-4 bg-white p-3 rounded-4 shadow d-flex align-items-center gap-3">
                            <div class="brand-icon-circle" style="width: 36px; height: 36px; font-size: 1rem; background-color: #2e7d4c;">
                                <i class="bi bi-flower1"></i>
                            </div>
                            <div>
                                <strong class="d-block small text-dark">Better Gardens</strong>
                                <small class="text-muted" style="font-size: 0.75rem;">Better Living</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section (Matching Mockup) -->
    <section class="py-5 bg-light" id="services">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="section-label">What We Do</span>
                    <h2 class="section-title mb-1">Our Services</h2>
                    <p class="section-subtitle mb-0">We provide complete garden maintenance solutions to keep your outdoor spaces healthy, beautiful and thriving.</p>
                </div>
                <a href="#services" class="text-decoration-none fw-semibold small d-none d-md-block" style="color: var(--forest-primary);">
                    View All Services <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- 6 Service Cards (3x2 Grid) -->
            <div class="row g-3">
                <?php $servicesList = $services ?? \App\Services\GardenServiceCatalog::all(); ?>
                <?php $__currentLoopData = $servicesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <!-- <?php echo e($item['id']); ?>. <?php echo e($item['name']); ?> -->
                    <div class="col-md-6 col-lg-4">
                        <a href="<?php echo e(route('services.show', $item['slug'])); ?>" class="service-card" aria-label="Explore <?php echo e($item['name']); ?> service details">
                            <div class="d-flex align-items-center gap-3">
                                <div class="service-icon-wrapper" style="background-color: <?php echo e($item['icon_bg']); ?>; color: <?php echo e($item['icon_color']); ?>;">
                                    <i class="bi <?php echo e($item['icon']); ?>"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark"><?php echo e($item['name']); ?></h6>
                                    <p class="small text-muted mb-0"><?php echo e($item['subtitle']); ?></p>
                                </div>
                            </div>
                            <div class="service-arrow-circle" title="View <?php echo e($item['name']); ?> Details">
                                <i class="bi bi-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Featured Gardens Section (Matching Mockup) -->
    <section class="py-5" id="gardens">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="section-label">Our Gardens</span>
                    <h2 class="section-title mb-1">Featured Gardens</h2>
                    <p class="section-subtitle mb-0">Explore some of our most beautiful and well-maintained gardens.</p>
                </div>
                <a href="<?php echo e(route('gardens.index')); ?>" class="text-decoration-none fw-semibold small" style="color: var(--forest-primary);">
                    View All Gardens <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Cards Row (Dynamic from MySQL Database) -->
            <div class="row g-3">
                <?php $__empty_1 = true; $__currentLoopData = $featuredGardens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $garden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="featured-garden-card">
                            <div class="featured-card-img-holder">
                                <?php if($garden->image_url): ?>
                                    <img src="<?php echo e($garden->image_url); ?>" alt="<?php echo e($garden->name); ?>">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white">
                                        <i class="bi bi-flower2 fs-2 mb-1"></i>
                                        <small class="text-white-50 letter-spacing-1">GardenCare</small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h6 class="fw-bold mb-2 text-dark"><?php echo e($garden->name); ?></h6>
                                <div class="small text-muted mb-1 d-flex align-items-center gap-1">
                                    <i class="bi bi-geo-alt text-danger"></i> <?php echo e(Str::limit($garden->location, 25)); ?>

                                </div>
                                <div class="small text-muted mb-3 d-flex align-items-center gap-1">
                                    <i class="bi bi-bounding-box text-success"></i> <?php echo e(number_format($garden->size, 1)); ?> acre
                                </div>

                                <div class="mt-auto pt-2 border-top">
                                    <a href="<?php echo e(route('gardens.show', $garden)); ?>" class="btn btn-sm btn-outline-success w-100 py-1" style="font-size: 0.82rem;">
                                        View Details <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <!-- Fallback Sample Gardens from Mockup -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="featured-garden-card">
                            <div class="featured-card-img-holder">
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white">
                                    <i class="bi bi-flower2 fs-2"></i>
                                </div>
                            </div>
                            <div class="p-3">
                                <h6 class="fw-bold mb-2">Rose Garden</h6>
                                <div class="small text-muted mb-1"><i class="bi bi-geo-alt text-danger"></i> Gopalganj</div>
                                <div class="small text-muted mb-3"><i class="bi bi-bounding-box text-success"></i> 2.5 acre</div>
                                <a href="<?php echo e(route('gardens.create')); ?>" class="btn btn-sm btn-outline-success w-100">View Details →</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Why Choose GardenCare (The Advantage) -->
    <div class="container">
        <div class="advantage-banner">
            <div class="row align-items-center g-4">
                <div class="col-lg-4 text-center text-lg-start">
                    <span class="section-label">The Advantage</span>
                    <h3 class="section-title fs-2 mb-2">Why Choose GardenCare?</h3>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        We make garden maintenance simple, organized and more efficient for you.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="advantage-pillar-box">
                                <i class="bi bi-card-checklist advantage-pillar-icon"></i>
                                <strong class="d-block small text-dark mb-1">Organized Records</strong>
                                <small class="text-muted" style="font-size: 0.76rem;">Keep all your garden data in one place.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="advantage-pillar-box">
                                <i class="bi bi-arrow-repeat advantage-pillar-icon"></i>
                                <strong class="d-block small text-dark mb-1">Easy Management</strong>
                                <small class="text-muted" style="font-size: 0.76rem;">Add, edit and track with a few clicks.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="advantage-pillar-box">
                                <i class="bi bi-calendar-check advantage-pillar-icon"></i>
                                <strong class="d-block small text-dark mb-1">Maintenance Planning</strong>
                                <small class="text-muted" style="font-size: 0.76rem;">Stay on schedule with smart reminders.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="advantage-pillar-box">
                                <i class="bi bi-people advantage-pillar-icon"></i>
                                <strong class="d-block small text-dark mb-1">User Friendly</strong>
                                <small class="text-muted" style="font-size: 0.76rem;">Clean, modern and responsive design.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Us Section (Get in Touch - Matching Mockup) -->
    <section class="py-5" id="contact">
        <div class="container">
            <div class="contact-card-box">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <span class="section-label">Contact Us</span>
                        <h2 class="section-title mb-2">Get in Touch</h2>
                        <p class="text-muted small mb-4">Have questions or want to know more? We're here to help!</p>

                        <div class="d-flex flex-column gap-3 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="brand-icon-circle" style="width: 38px; height: 38px; font-size: 1rem; background-color: var(--forest-primary);">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div>
                                    <strong class="d-block small text-dark">Email</strong>
                                    <span class="small text-muted">support@gardencare.com</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <div class="brand-icon-circle" style="width: 38px; height: 38px; font-size: 1rem; background-color: var(--forest-primary);">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div>
                                    <strong class="d-block small text-dark">Phone</strong>
                                    <span class="small text-muted">+91 98765 43210</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <div class="brand-icon-circle" style="width: 38px; height: 38px; font-size: 1rem; background-color: var(--forest-primary);">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <strong class="d-block small text-dark">Location</strong>
                                    <span class="small text-muted">Gopalganj, Bihar, India</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-lg-7">
                        <form onsubmit="alert('Thank you for reaching out! Your message has been sent to GardenCare team.'); this.reset(); return false;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="Enter your name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" placeholder="Enter your email" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Subject</label>
                                    <select class="form-select">
                                        <option selected>General Inquiry</option>
                                        <option>Maintenance Consultation</option>
                                        <option>Garden Registration Assistance</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" rows="4" placeholder="Enter your message" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-hero-solid px-4">
                                        <i class="bi bi-send me-1"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Matching Mockup) -->
    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1 -->
                <div class="col-lg-4">
                    <a href="<?php echo e(route('home')); ?>" class="landing-brand text-white mb-3 d-inline-flex">
                        <div class="brand-icon-circle bg-white text-dark">
                            <i class="bi bi-flower2 text-success"></i>
                        </div>
                        <div class="brand-titles text-white">
                            <h5 class="text-white">GardenCare</h5>
                            <small class="text-white-50">Garden Maintenance System</small>
                        </div>
                    </a>
                    <p class="small text-white-50 pe-lg-4" style="line-height: 1.7;">
                        A complete, nature-inspired Garden Maintenance Management System empowering garden owners and horticulturists.
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-6 col-lg-2">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links-list">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#gardens">Our Gardens</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services -->
                <div class="col-6 col-lg-3">
                    <h6 class="footer-heading">Our Services</h6>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo e(route('services.show', 'plant-care')); ?>">• Plant Care</a></li>
                        <li><a href="<?php echo e(route('services.show', 'watering-management')); ?>">• Watering Management</a></li>
                        <li><a href="<?php echo e(route('services.show', 'pruning-and-trimming')); ?>">• Pruning and Trimming</a></li>
                        <li><a href="<?php echo e(route('services.show', 'lawn-maintenance')); ?>">• Lawn Maintenance</a></li>
                        <li><a href="<?php echo e(route('services.show', 'garden-cleaning')); ?>">• Garden Cleaning</a></li>
                        <li><a href="<?php echo e(route('services.show', 'seasonal-garden-care')); ?>">• Seasonal Garden Care</a></li>
                    </ul>
                </div>

                <!-- Col 4: Follow Us -->
                <div class="col-lg-3">
                    <h6 class="footer-heading">Follow Us</h6>
                    <div class="d-flex align-items-center mb-3">
                        <a href="https://facebook.com" target="_blank" class="social-circle-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://instagram.com" target="_blank" class="social-circle-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://youtube.com" target="_blank" class="social-circle-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        <a href="https://linkedin.com" target="_blank" class="social-circle-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    </div>
                    <small class="text-white-50 d-block">Designed for college presentation &amp; real-world garden management.</small>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="pt-4 border-top border-white border-opacity-10 d-flex flex-column flex-sm-row align-items-center justify-content-between small text-white-50">
                <div>&copy; <?php echo e(date('Y')); ?> GardenCare. All rights reserved.</div>
                <div class="mt-2 mt-sm-0 text-success">
                    <i class="bi bi-flower1 me-1"></i> Greener Tomorrow Starts Here
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const navbar = document.querySelector('.landing-navbar');
            const handleScroll = () => {
                if (navbar) {
                    navbar.classList.toggle('is-scrolled', window.scrollY > 18);
                }
            };
            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();

            if (!('IntersectionObserver' in window)) return;

            const targets = document.querySelectorAll(
                '#about .about-visual-box, #about .col-lg-6:last-child, .service-row-card, .featured-garden-card, .advantage-card, #contact form'
            );
            if (!targets.length) return;

            document.documentElement.classList.add('gc-anim-ready');
            targets.forEach((el, idx) => {
                el.classList.add('gc-reveal');
                el.style.setProperty('--gc-delay', ((idx % 4) * 70) + 'ms');
            });

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

            targets.forEach((el) => observer.observe(el));
        })();
    </script>
</body>
</html>
<?php /**PATH D:\laragon\www\gardencare\resources\views/home.blade.php ENDPATH**/ ?>