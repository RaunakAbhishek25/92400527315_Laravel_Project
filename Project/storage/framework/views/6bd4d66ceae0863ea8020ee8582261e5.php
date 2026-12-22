<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo e($service['name']); ?> – GardenCare Maintenance Services</title>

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
            background-color: #fbfdfc;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-heading {
            font-family: var(--font-heading);
            color: var(--forest-dark);
            font-weight: 700;
        }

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
            font-size: 0.86rem;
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

        /* Hero / Header for Service Details */
        .service-hero-header {
            background: linear-gradient(135deg, #f0f7f2 0%, #e3f2e8 60%, #d8ebd2 100%);
            padding: 3rem 0 2.75rem 0;
            border-bottom: 1px solid var(--sand-border);
        }

        .custom-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
            color: var(--text-muted);
        }

        .custom-breadcrumb a {
            color: var(--forest-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .custom-breadcrumb a:hover {
            text-decoration: underline;
        }

        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.9rem;
            border-radius: 30px;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 0.85rem;
        }

        .service-title {
            font-size: 2.85rem;
            line-height: 1.15;
            margin-bottom: 0.75rem;
            color: var(--forest-dark);
        }

        .service-tagline {
            font-size: 1.15rem;
            color: #3b5043;
            max-width: 800px;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .quick-spec-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            padding: 0.45rem 1rem;
            border-radius: 24px;
            font-size: 0.84rem;
            font-weight: 500;
            color: #2b3d32;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .btn-hero-solid {
            background-color: var(--forest-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 30px;
            padding: 0.7rem 1.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(24, 68, 42, 0.25);
            text-decoration: none;
        }

        .btn-hero-solid:hover {
            background-color: var(--forest-hover);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(24, 68, 42, 0.32);
        }

        .btn-outline-forest {
            background-color: #ffffff;
            color: var(--forest-primary);
            font-weight: 600;
            border-radius: 30px;
            padding: 0.65rem 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1.5px solid var(--forest-primary);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-outline-forest:hover {
            background-color: var(--mint-light);
            color: var(--forest-dark);
            transform: translateY(-2px);
        }

        /* Detail Showcase Card */
        .showcase-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(13, 40, 24, 0.04);
            margin-bottom: 2rem;
        }

        .service-image-container {
            width: 100%;
            height: 420px;
            position: relative;
            background-color: #eaf1ed;
            overflow: hidden;
        }

        .service-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .service-image-container:hover img {
            transform: scale(1.03);
        }

        .service-image-overlay-badge {
            position: absolute;
            bottom: 1.25rem;
            left: 1.25rem;
            background-color: rgba(13, 40, 24, 0.88);
            backdrop-filter: blur(8px);
            color: #ffffff;
            padding: 0.55rem 1.15rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }

        /* Benefit Cards */
        .benefit-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            transition: all 0.25s ease;
            height: 100%;
        }

        .benefit-card:hover {
            border-color: #b8d9c4;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(24, 68, 42, 0.06);
        }

        .benefit-check-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--mint-light);
            color: var(--forest-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            min-width: 32px;
            margin-top: 2px;
        }

        /* Feature Pillars (4 Grid) */
        .feature-pillar-box {
            background-color: var(--mint-soft);
            border: 1px dashed #b8d9c4;
            border-radius: 14px;
            padding: 1.25rem 1.1rem;
            text-align: center;
        }

        .feature-pillar-box h6 {
            font-weight: 700;
            color: var(--forest-dark);
            margin-bottom: 0.35rem;
            font-size: 0.95rem;
        }

        .feature-pillar-box p {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin: 0;
            line-height: 1.4;
        }

        /* Step Card */
        .workflow-step-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 14px;
            padding: 1.25rem;
            position: relative;
        }

        .workflow-step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--forest-primary);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.85rem;
        }

        /* Sticky Sidebar */
        .sidebar-booking-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(24, 68, 42, 0.07);
            position: sticky;
            top: 90px;
        }

        .sidebar-booking-header {
            background: linear-gradient(135deg, var(--forest-primary) 0%, var(--forest-dark) 100%);
            color: #ffffff;
            padding: 1.4rem 1.5rem;
        }

        .service-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            color: #2b3d32;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 0.35rem;
            border: 1px solid transparent;
        }

        .service-nav-item:hover {
            background-color: var(--mint-light);
            color: var(--forest-primary);
        }

        .service-nav-item.active {
            background-color: var(--forest-primary);
            color: #ffffff;
            font-weight: 600;
        }

        .service-nav-item.active .bi-arrow-right {
            color: #ffffff !important;
        }

        /* Service Cards on Homepage & Related */
        .service-card {
            background-color: #ffffff;
            border: 1px solid var(--sand-border);
            border-radius: 14px;
            padding: 1.5rem 1.25rem;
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
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #eaf5ed;
            color: var(--forest-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            min-width: 48px;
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

        /* Footer styling */
        .landing-footer {
            background: linear-gradient(135deg, #091d12 0%, #0d2818 100%);
            color: #ffffff;
            padding: 4rem 0 2rem 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .footer-heading {
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1.25rem;
            letter-spacing: 0.04em;
        }

        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links-list li {
            margin-bottom: 0.65rem;
        }

        .footer-links-list a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.2s ease;
        }

        .footer-links-list a:hover {
            color: #52b788;
        }

        .social-circle-link {
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            margin-right: 0.5rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .social-circle-link:hover {
            background-color: var(--forest-primary);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Multi-Service Checkbox Picker & Price Summary */
        .multi-svc-scroll {
            max-height: 205px;
            overflow-y: auto;
            padding-right: 2px;
        }

        .multi-svc-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.5rem 0.7rem;
            border: 1px solid var(--sand-border);
            border-radius: 10px;
            background-color: #ffffff;
            cursor: pointer;
            transition: all 0.18s ease;
            margin: 0;
            user-select: none;
        }

        .multi-svc-option:hover {
            border-color: #9ac5aa;
            background-color: #f8fcf9;
        }

        .multi-svc-option.selected {
            border-color: var(--forest-primary);
            background-color: #edf7f0;
            box-shadow: 0 2px 6px rgba(24, 68, 42, 0.08);
        }

        .multi-svc-checkbox:checked {
            background-color: var(--forest-primary);
            border-color: var(--forest-primary);
        }

        .multi-svc-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .multi-svc-price {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--forest-primary);
            background-color: #eaf5ed;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            white-space: nowrap;
        }

        .multi-svc-price.is-inspection {
            font-size: 0.7rem;
            color: #92400e;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
        }

        .booking-price-summary {
            background-color: var(--mint-soft);
            border: 1px solid #cce3d3;
            border-radius: 12px;
            padding: 0.75rem 0.85rem;
        }

        .summary-line-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
            color: #3b5043;
            padding: 0.15rem 0;
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">
</head>
<body>

    <!-- Top Navigation Bar -->
    <header class="landing-navbar">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Brand Logo -->
            <a href="<?php echo e(route('home')); ?>" class="landing-brand">
                <div class="brand-icon-circle">
                    <i class="bi bi-flower2"></i>
                </div>
                <div class="brand-titles">
                    <h5>GardenCare</h5>
                    <small>Maintenance System</small>
                </div>
            </a>

            <!-- Navigation Links -->
            <ul class="landing-nav-links d-none d-lg-flex">
                <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                <li><a href="<?php echo e(route('home')); ?>#about">About</a></li>
                <li><a href="<?php echo e(route('home')); ?>#services" class="active">Services</a></li>
                <li><a href="<?php echo e(route('home')); ?>#gardens">Our Gardens</a></li>
                <li><a href="<?php echo e(route('home')); ?>#contact">Contact</a></li>
            </ul>

            <!-- Account / Portal Action Buttons -->
            <div class="d-flex align-items-center gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route(Auth::user()->dashboardRouteName())); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.86rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-speedometer2"></i> My Portal
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.86rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.86rem; border-color: var(--forest-primary); color: var(--forest-primary);">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Service Details Hero Header -->
    <section class="service-hero-header">
        <div class="container">
            <!-- Server Session Flash Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>
                        <strong>Success!</strong> <?php echo e(session('success')); ?>

                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                    <div>
                        <strong>Notice:</strong> <?php echo e(session('error')); ?>

                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                        <strong>Please resolve the following booking errors:</strong>
                    </div>
                    <ul class="mb-0 small ps-4">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="custom-breadcrumb">
                <a href="<?php echo e(route('home')); ?>"><i class="bi bi-house-door me-1"></i> Home</a>
                <span>&rsaquo;</span>
                <a href="<?php echo e(route('home')); ?>#services">Our Services</a>
                <span>&rsaquo;</span>
                <span class="text-dark fw-semibold"><?php echo e($service['name']); ?></span>
            </nav>

            <div class="row align-items-center g-4">
                <div class="col-lg-8 gc-hero-enter gc-delay-1">
                    <!-- Category Badge -->
                    <span class="service-badge" style="background-color: <?php echo e($service['icon_bg']); ?>; color: <?php echo e($service['icon_color']); ?>;">
                        <i class="bi <?php echo e($service['icon']); ?>"></i> <?php echo e($service['category']); ?>

                    </span>

                    <h1 class="service-title"><?php echo e($service['name']); ?></h1>
                    <p class="service-tagline"><?php echo e($service['hero_tagline']); ?></p>

                    <!-- Quick Spec Pills -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="quick-spec-pill">
                            <i class="bi bi-clock-history text-success"></i>
                            <span><strong>Duration:</strong> <?php echo e($service['estimated_duration']); ?></span>
                        </span>
                        <span class="quick-spec-pill">
                            <i class="bi bi-calendar2-week text-success"></i>
                            <span><strong>Schedule:</strong> <?php echo e($service['recommended_frequency']); ?></span>
                        </span>
                        <span class="quick-spec-pill">
                            <i class="bi bi-cash-stack text-success"></i>
                            <span><strong>Pricing:</strong> <?php echo e($service['pricing_estimate']); ?></span>
                        </span>
                    </div>

                    <!-- Direct Action Buttons -->
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button" class="btn btn-hero-solid" data-bs-toggle="modal" data-bs-target="#bookServiceModal">
                            <i class="bi bi-calendar2-plus"></i> Book This Service
                        </button>
                        <a href="https://wa.me/919876543210?text=<?php echo e(urlencode('Hello GardenCare! I would like to book the ' . $service['name'] . ' service.')); ?>" target="_blank" class="btn btn-outline-forest">
                            <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                        </a>
                        <a href="tel:+919876543210" class="btn btn-outline-forest">
                            <i class="bi bi-telephone"></i> Call Us Directly
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 text-center text-lg-end d-none d-lg-block gc-hero-enter gc-delay-3">
                    <div class="p-3 bg-white rounded-4 shadow-sm border border-light d-inline-block text-center" style="max-width: 280px;">
                        <div class="service-icon-wrapper mx-auto mb-2" style="width: 64px; height: 64px; font-size: 1.85rem; background-color: <?php echo e($service['icon_bg']); ?>; color: <?php echo e($service['icon_color']); ?>;">
                            <i class="bi <?php echo e($service['icon']); ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark"><?php echo e($service['name']); ?></h6>
                        <small class="text-muted d-block mb-2"><?php echo e($service['subtitle']); ?></small>
                        <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 py-1 px-2 small">
                            <i class="bi bi-shield-check me-1"></i> Verified Horticultural Standard
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Left Main Content Column -->
                <div class="col-lg-8">
                    <!-- Service Image Showcase Card -->
                    <div class="showcase-card">
                        <div class="service-image-container">
                            <img src="<?php echo e(asset($service['image'])); ?>" 
                                 alt="<?php echo e($service['name']); ?> in action"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=1000&auto=format&fit=crop&q=80';">
                            <div class="service-image-overlay-badge">
                                <i class="bi bi-camera-fill text-warning"></i>
                                <span>GardenCare Professional Field Service</span>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            <h3 class="font-heading mb-3">Service Overview</h3>
                            <p class="text-muted lead fs-6 mb-4" style="line-height: 1.8;">
                                <?php echo e($service['description']); ?>

                            </p>

                            <!-- Feature Pillars Grid -->
                            <div class="row g-3 mb-5">
                                <?php $__currentLoopData = $service['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-6 col-md-3">
                                        <div class="feature-pillar-box">
                                            <i class="bi bi-check-circle-fill text-success fs-5 d-block mb-1"></i>
                                            <h6><?php echo e($feat['title']); ?></h6>
                                            <p><?php echo e($feat['desc']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Key Benefits Section -->
                            <div class="mb-5">
                                <h4 class="font-heading mb-3">Key Benefits of <?php echo e($service['name']); ?></h4>
                                <p class="text-muted small mb-4">
                                    Every property has unique ecological and botanical needs. Here is how our <?php echo e(strtolower($service['name'])); ?> solutions deliver visible, long-lasting transformation:
                                </p>

                                <div class="row g-3">
                                    <?php $__currentLoopData = $service['benefits']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6">
                                            <div class="benefit-card">
                                                <div class="benefit-check-icon">
                                                    <i class="bi bi-check2"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold text-dark d-block fs-6"><?php echo e($benefit); ?></span>
                                                    <small class="text-muted">Executed by certified garden technicians using professional-grade tools.</small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>

                            <!-- How It Works / Process -->
                            <div class="mb-5">
                                <h4 class="font-heading mb-3">Our 3-Step Service Workflow</h4>
                                <p class="text-muted small mb-4">
                                    We follow a standardized, scientific garden maintenance methodology to guarantee consistent excellence:
                                </p>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="workflow-step-card h-100">
                                            <div class="workflow-step-num">1</div>
                                            <h6 class="fw-bold mb-1">Botanical Audit</h6>
                                            <p class="small text-muted mb-0">Thorough inspection of current plant conditions, soil moisture, and foliage needs.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="workflow-step-card h-100">
                                            <div class="workflow-step-num">2</div>
                                            <h6 class="fw-bold mb-1">Care Execution</h6>
                                            <p class="small text-muted mb-0">Targeted application of treatments, precision cutting, or scheduled maintenance.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="workflow-step-card h-100">
                                            <div class="workflow-step-num">3</div>
                                            <h6 class="fw-bold mb-1">Post-Care Review</h6>
                                            <p class="small text-muted mb-0">Follow-up recommendations and automated next-visit reminders for continuous health.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Callout Card -->
                            <div class="p-4 rounded-4 bg-light border border-1 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                                <div>
                                    <h5 class="fw-bold mb-1 text-dark">Ready to refresh your garden?</h5>
                                    <p class="small text-muted mb-0">Book <?php echo e($service['name']); ?> today or speak with our botanical advisors.</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-hero-solid text-nowrap px-4" data-bs-toggle="modal" data-bs-target="#bookServiceModal">
                                        <i class="bi bi-calendar-check me-1"></i> Book Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sticky Sidebar Column -->
                <div class="col-lg-4">
                    <!-- Quick Booking Sidebar Box -->
                    <div class="sidebar-booking-card mb-4">
                        <div class="sidebar-booking-header">
                            <span class="badge text-white rounded-pill px-3 py-1 mb-2 small" style="background-color: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.25);">
                                <i class="bi bi-bookmark-star me-1"></i> Reserve Service
                            </span>
                            <h5 class="text-white fw-bold mb-1">Book <?php echo e($service['name']); ?></h5>
                            <div class="fs-6 text-white-50"><?php echo e($service['pricing_estimate']); ?></div>
                        </div>

                        <div class="p-4">
                            <?php if(auth()->guard()->guest()): ?>
                                <div class="alert alert-success bg-success-subtle border-0 py-2 px-3 small rounded-3 mb-3">
                                    <i class="bi bi-info-circle-fill me-1 text-success"></i>
                                    <a href="<?php echo e(route('login')); ?>" class="fw-semibold text-success text-decoration-underline">Login</a> or
                                    <a href="<?php echo e(route('register')); ?>" class="fw-semibold text-success text-decoration-underline">Register</a>
                                    to track your booking status in your Customer Portal.
                                </div>
                            <?php endif; ?>

                            <!-- Booking Form -->
                            <form id="sidebarBookingForm" method="POST" action="<?php echo e(route('bookings.store')); ?>" onsubmit="handleBookingSubmit(event)">
                                <?php echo csrf_field(); ?>
                                
                                <div id="sidebarAlertBox" class="d-none mb-3"></div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Garden / Lawn Size <span class="text-danger">*</span></label>
                                    <select class="form-select" name="garden_size" id="bookingSize" required>
                                        <option value="small">Small Garden (&lt; 500 sq ft)</option>
                                        <option value="medium" selected>Medium Garden (500 - 2,000 sq ft)</option>
                                        <option value="large">Large Garden / Estate (&gt; 2,000 sq ft)</option>
                                        <option value="commercial">Commercial / Institutional Property</option>
                                    </select>
                                </div>

                                <?php echo $__env->make('services._multi_service_selector', [
                                    'prefix' => 'sidebar',
                                    'bookableServices' => $bookableServices,
                                    'currentServiceSlug' => $service['slug'],
                                    'columns' => 1,
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Your Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                                        <input type="text" name="customer_name" value="<?php echo e(old('customer_name', Auth::user()?->name)); ?>" class="form-control border-start-0" placeholder="e.g. John Doe" required id="bookingName">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-telephone"></i></span>
                                        <input type="tel" name="phone_number" value="<?php echo e(old('phone_number', Auth::user()?->phone)); ?>" class="form-control border-start-0" placeholder="+91 98765 43210" required id="bookingPhone">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Preferred Date <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-calendar3"></i></span>
                                        <input type="date" name="preferred_date" class="form-control border-start-0" required id="bookingDate" min="<?php echo e(date('Y-m-d')); ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Address / Property Location <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" name="address" class="form-control border-start-0" placeholder="Street, Sector, City" required id="bookingAddress">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Special Instructions (Optional)</label>
                                    <textarea class="form-control" name="special_instructions" rows="2" placeholder="Tell us about your plants or specific goals..." id="bookingNotes"></textarea>
                                </div>

                                <button type="submit" id="sidebarSubmitBtn" class="btn btn-hero-solid w-100 py-2 justify-content-center">
                                    <i class="bi bi-check2-circle me-1"></i> Confirm Booking Request
                                </button>
                            </form>

                            <!-- Direct Fast Connect -->
                            <div class="border-top pt-3 mt-3">
                                <div class="small text-muted mb-2 text-center">Prefer instant assistance?</div>
                                <div class="d-flex gap-2">
                                    <a href="https://wa.me/919876543210?text=<?php echo e(urlencode('Hello GardenCare! I would like to book the ' . $service['name'] . ' service.')); ?>" target="_blank" class="btn btn-sm btn-outline-success w-50 py-2 text-decoration-none">
                                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                    </a>
                                    <a href="tel:+919876543210" class="btn btn-sm btn-outline-dark w-50 py-2 text-decoration-none">
                                        <i class="bi bi-telephone me-1"></i> Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- All Services Navigator Card -->
                    <div class="showcase-card p-3 mb-4">
                        <h6 class="fw-bold mb-3 px-2 text-dark">
                            <i class="bi bi-grid me-2 text-success"></i> All Garden Services
                        </h6>
                        <div class="d-flex flex-column">
                            <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $navService): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('services.show', $navService['slug'])); ?>" 
                                   class="service-nav-item <?php echo e($navService['slug'] === $service['slug'] ? 'active' : ''); ?>">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="service-arrow-circle" style="width: 28px; height: 28px; font-size: 0.8rem; background-color: <?php echo e($navService['slug'] === $service['slug'] ? 'rgba(255,255,255,0.2)' : $navService['icon_bg']); ?>; color: <?php echo e($navService['slug'] === $service['slug'] ? '#ffffff' : $navService['icon_color']); ?>;">
                                            <i class="bi <?php echo e($navService['icon']); ?>"></i>
                                        </div>
                                        <span class="small <?php echo e($navService['slug'] === $service['slug'] ? 'text-white' : 'text-dark'); ?>"><?php echo e($navService['name']); ?></span>
                                    </div>
                                    <i class="bi bi-arrow-right text-muted small"></i>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Quality Guarantee Card -->
                    <div class="showcase-card p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="brand-icon-circle bg-success bg-opacity-10 text-success">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">GardenCare Guarantee</h6>
                                <small class="text-muted">Commitment to Eco-Excellence</small>
                            </div>
                        </div>
                        <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle text-success"></i> 100% Eco-friendly fertilizers and methods
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle text-success"></i> Certified and background-checked technicians
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle text-success"></i> Punctual arrival with professional equipment
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle text-success"></i> Hassle-free rescheduling at any time
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Related Services Section -->
            <?php if(count($relatedServices) > 0): ?>
                <div class="mt-5 pt-4 border-top">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <span class="text-uppercase fw-bold text-success small letter-spacing-1">Explore More</span>
                            <h3 class="font-heading mb-1">Related Garden Maintenance Services</h3>
                            <p class="text-muted small mb-0">Complement your <?php echo e(strtolower($service['name'])); ?> plan with these specialized solutions.</p>
                        </div>
                        <a href="<?php echo e(route('home')); ?>#services" class="text-decoration-none fw-semibold small text-success d-none d-md-inline-flex align-items-center">
                            View All Services <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="row g-3">
                        <?php $__currentLoopData = $relatedServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4">
                                <a href="<?php echo e(route('services.show', $rel['slug'])); ?>" class="service-card" aria-label="View <?php echo e($rel['name']); ?> service details">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="service-icon-wrapper" style="background-color: <?php echo e($rel['icon_bg']); ?>; color: <?php echo e($rel['icon_color']); ?>;">
                                            <i class="bi <?php echo e($rel['icon']); ?>"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark"><?php echo e($rel['name']); ?></h6>
                                            <p class="small text-muted mb-0"><?php echo e($rel['subtitle']); ?></p>
                                        </div>
                                    </div>
                                    <div class="service-arrow-circle" title="View Details">
                                        <i class="bi bi-arrow-right"></i>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Interactive Book This Service Modal -->
    <div class="modal fade" id="bookServiceModal" tabindex="-1" aria-labelledby="bookServiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--forest-primary) 0%, var(--forest-dark) 100%);">
                    <div>
                        <h5 class="modal-title fw-bold" id="bookServiceModalLabel">
                            <i class="bi bi-calendar2-check me-2"></i> Book Garden Services
                        </h5>
                        <small class="text-white-50">Select one or multiple services for a single combined visit</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="modalBookingForm" method="POST" action="<?php echo e(route('bookings.store')); ?>" onsubmit="handleModalBookingSubmit(event)">
                        <?php echo csrf_field(); ?>

                        <div id="modalAlertBox" class="d-none mb-3"></div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Garden / Lawn Size <span class="text-danger">*</span></label>
                            <select class="form-select" name="garden_size" id="modalSize" required>
                                <option value="small">Small Garden (&lt; 500 sq ft)</option>
                                <option value="medium" selected>Medium Garden (500 - 2,000 sq ft)</option>
                                <option value="large">Large Garden / Estate (&gt; 2,000 sq ft)</option>
                                <option value="commercial">Commercial / Institutional Property</option>
                            </select>
                        </div>

                        <?php echo $__env->make('services._multi_service_selector', [
                            'prefix' => 'modal',
                            'bookableServices' => $bookableServices,
                            'currentServiceSlug' => $service['slug'],
                            'columns' => 2,
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Full Name" required id="modalName">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone_number" class="form-control" placeholder="+91 98765 43210" required id="modalPhone">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Preferred Date <span class="text-danger">*</span></label>
                                <input type="date" name="preferred_date" class="form-control" required id="modalDate" min="<?php echo e(date('Y-m-d')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Address / Location <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" placeholder="Street, City, Postal Code" required id="modalLocation">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Special Instructions (Optional)</label>
                            <textarea class="form-control" name="special_instructions" rows="2" placeholder="Any specific requirements or plant species..." id="modalNotes"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="modalSubmitBtn" class="btn btn-hero-solid py-2 justify-content-center">
                                <i class="bi bi-send-check me-1"></i> Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Confirmation Toast Notification -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1090">
        <div id="bookingToast" class="toast align-items-center text-white bg-success border-0 shadow-lg rounded-3" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>
                        <strong id="toastTitle">Booking Request Received!</strong>
                        <div class="small text-white-50" id="toastMessage">Our team will call you within 2 hours to confirm your schedule.</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1: Brand -->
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
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#about">About</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#services">Services</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#gardens">Our Gardens</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#contact">Contact</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services -->
                <div class="col-6 col-lg-3">
                    <h6 class="footer-heading">Our Services</h6>
                    <ul class="footer-links-list">
                        <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footService): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('services.show', $footService['slug'])); ?>">
                                    • <?php echo e($footService['name']); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <small class="text-white-50 d-block">Dedicated to healthy, beautiful, thriving garden ecosystems.</small>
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
        function formatInr(amount) {
            const num = Number(amount) || 0;
            const hasDecimals = num % 1 !== 0;
            return '₹' + num.toLocaleString('en-IN', {
                minimumFractionDigits: hasDecimals ? 2 : 0,
                maximumFractionDigits: hasDecimals ? 2 : 0
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getServicePriceForSize(checkbox, gardenSize) {
            const raw = checkbox.getAttribute('data-price-' + gardenSize);
            if (gardenSize === 'commercial') {
                if (raw === null || raw === '') {
                    return null; // Price on Inspection
                }
            }
            const parsed = parseFloat(raw);
            if (!isNaN(parsed)) {
                return parsed;
            }
            const base = parseFloat(checkbox.getAttribute('data-price-small') || checkbox.getAttribute('data-price') || '0');
            if (gardenSize === 'medium') return Math.round(base * 1.5 * 100) / 100;
            if (gardenSize === 'large') return Math.round(base * 2.0 * 100) / 100;
            return base;
        }

        function getSizeTierLabel(gardenSize) {
            switch (gardenSize) {
                case 'small': return 'Small (1x Base)';
                case 'medium': return 'Medium (1.5x)';
                case 'large': return 'Large (2x)';
                case 'commercial': return 'Inspection Quote';
                default: return gardenSize;
            }
        }

        function syncBookingSummary(form) {
            if (!form) return 0;

            const sizeSelect = form.querySelector('select[name="garden_size"]');
            const gardenSize = sizeSelect ? sizeSelect.value : 'medium';
            const checkboxes = form.querySelectorAll('.multi-svc-checkbox');
            const badgeEl = form.querySelector('.js-selected-badge');
            const tierBadgeEl = form.querySelector('.js-size-tier-badge');
            const listEl = form.querySelector('.js-selected-list');
            const totalLabelEl = form.querySelector('.js-total-label');
            const totalEl = form.querySelector('.js-total-amount');
            const inspectionNoteEl = form.querySelector('.js-inspection-note');

            let selected = [];
            let total = 0;
            let hasInspectionService = false;

            checkboxes.forEach(cb => {
                const optionLabel = cb.closest('.multi-svc-option');
                const optionPriceBadge = optionLabel ? optionLabel.querySelector('.js-option-price') : null;
                const priceForSize = getServicePriceForSize(cb, gardenSize);

                // Update every checkbox pill label to reflect current selected garden size
                if (optionPriceBadge) {
                    if (priceForSize === null) {
                        optionPriceBadge.innerText = 'On Inspection';
                        optionPriceBadge.classList.add('is-inspection');
                    } else {
                        optionPriceBadge.innerText = formatInr(priceForSize);
                        optionPriceBadge.classList.remove('is-inspection');
                    }
                }

                if (cb.checked) {
                    if (optionLabel) optionLabel.classList.add('selected');
                    const name = cb.getAttribute('data-name') || 'Service';
                    if (priceForSize === null) {
                        hasInspectionService = true;
                    } else {
                        total += priceForSize;
                    }
                    selected.push({ name, price: priceForSize });
                } else {
                    if (optionLabel) optionLabel.classList.remove('selected');
                }
            });

            if (tierBadgeEl) {
                tierBadgeEl.innerText = getSizeTierLabel(gardenSize);
            }

            if (badgeEl) {
                badgeEl.innerText = selected.length + ' Selected';
                badgeEl.className = selected.length > 0
                    ? 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill js-selected-badge'
                    : 'badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill js-selected-badge';
            }

            if (listEl) {
                if (selected.length === 0) {
                    listEl.innerHTML = '<div class="text-danger small fst-italic py-1"><i class="bi bi-exclamation-circle me-1"></i>Please select at least one service.</div>';
                } else {
                    listEl.innerHTML = selected.map(item =>
                        '<div class="summary-line-item">' +
                            '<span><i class="bi bi-check2 text-success me-1"></i>' + escapeHtml(item.name) + '</span>' +
                            (item.price === null
                                ? '<span class="badge bg-warning bg-opacity-25 text-dark border border-warning border-opacity-50" style="font-size: 0.7rem;">Price on Inspection</span>'
                                : '<span class="fw-semibold text-dark">' + formatInr(item.price) + '</span>') +
                        '</div>'
                    ).join('');
                }
            }

            if (totalLabelEl && totalEl) {
                if (selected.length > 0 && hasInspectionService) {
                    totalLabelEl.innerText = 'Quotation';
                    totalEl.innerText = 'Price on Inspection';
                    totalEl.className = 'fw-bold text-warning-emphasis fs-6 js-total-amount';
                    if (inspectionNoteEl) inspectionNoteEl.classList.remove('d-none');
                } else {
                    totalLabelEl.innerText = 'Total Amount';
                    totalEl.innerText = formatInr(total);
                    totalEl.className = 'fw-bold text-success fs-5 js-total-amount';
                    if (inspectionNoteEl) inspectionNoteEl.classList.add('d-none');
                }
            }

            return selected.length;
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#sidebarBookingForm, #modalBookingForm').forEach(form => {
                syncBookingSummary(form);
                form.addEventListener('change', function (e) {
                    if (e.target && (e.target.classList.contains('multi-svc-checkbox') || e.target.name === 'garden_size')) {
                        syncBookingSummary(form);
                    }
                });
            });
        });

        function showSuccessToast(title, message) {
            const toastEl = document.getElementById('bookingToast');
            const titleEl = document.getElementById('toastTitle');
            const msgEl = document.getElementById('toastMessage');
            if (titleEl && title) titleEl.innerText = title;
            if (msgEl && message) msgEl.innerText = message;
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl, { delay: 6000 });
                toast.show();
            }
        }

        async function submitBookingForm(form, submitBtn, alertBox, modalInstance = null) {
            alertBox.className = 'd-none';
            alertBox.innerHTML = '';

            const selectedCount = syncBookingSummary(form);
            if (selectedCount === 0) {
                alertBox.className = 'alert alert-danger py-2 px-3 small rounded-3';
                alertBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Please select at least one garden service to submit your booking.';
                return;
            }

            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting Request...';

            const formData = new FormData(form);

            try {
                const response = await fetch("<?php echo e(route('bookings.store')); ?>", {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    form.reset();
                    syncBookingSummary(form);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    showSuccessToast('Booking Confirmed! (Ref #' + data.booking_id + ' • ' + (data.formatted_total || '') + ')', data.message);
                } else {
                    let errorMessage = data.message || 'Validation error. Please check all fields.';
                    if (data.errors) {
                        errorMessage = Object.values(data.errors).flat().join('<br>');
                    }
                    alertBox.className = 'alert alert-danger py-2 px-3 small rounded-3';
                    alertBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> ' + errorMessage;
                }
            } catch (err) {
                alertBox.className = 'alert alert-danger py-2 px-3 small rounded-3';
                alertBox.innerHTML = '<i class="bi bi-wifi-off me-1"></i> Unable to connect to server. Please try again.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }

        function handleBookingSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('sidebarBookingForm');
            const btn = document.getElementById('sidebarSubmitBtn');
            const alertBox = document.getElementById('sidebarAlertBox');
            submitBookingForm(form, btn, alertBox);
        }

        function handleModalBookingSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('modalBookingForm');
            const btn = document.getElementById('modalSubmitBtn');
            const alertBox = document.getElementById('modalAlertBox');
            const modalEl = document.getElementById('bookServiceModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            submitBookingForm(form, btn, alertBox, modalInstance);
        }

        // Scroll reveal & navbar shadow + live price change pulse
        (function () {
            const navbar = document.querySelector('.landing-navbar');
            window.addEventListener('scroll', () => {
                if (navbar) navbar.classList.toggle('is-scrolled', window.scrollY > 18);
            }, { passive: true });

            if ('IntersectionObserver' in window) {
                const cards = document.querySelectorAll('.feature-pillar-box, .benefit-card, .workflow-step-card, .sidebar-booking-card');
                if (cards.length) {
                    document.documentElement.classList.add('gc-anim-ready');
                    cards.forEach((el, i) => {
                        el.classList.add('gc-reveal');
                        el.style.setProperty('--gc-delay', ((i % 4) * 65) + 'ms');
                    });
                    const obs = new IntersectionObserver((entries, o) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                o.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });
                    cards.forEach((el) => obs.observe(el));
                }
            }

            document.querySelectorAll('select[name="garden_size"], input[name="service_ids[]"]').forEach((input) => {
                input.addEventListener('change', () => {
                    document.querySelectorAll('.booking-price-summary strong, [id$="TotalAmount"]').forEach((el) => {
                        el.classList.remove('gc-price-pulse');
                        void el.offsetWidth;
                        el.classList.add('gc-price-pulse');
                    });
                });
            });
        })();
    </script>
</body>
</html>
<?php /**PATH D:\laragon\www\gardencare\resources\views/services/show.blade.php ENDPATH**/ ?>