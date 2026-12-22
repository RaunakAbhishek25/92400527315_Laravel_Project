<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – GardenCare Maintenance System</title>

    <!-- Google Fonts: DM Sans, Playfair Display & Caveat (for Cursive "Green Spaces Better Lives") -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">

    <style>
        :root {
            --forest-deep: #0f2d1e;
            --forest-primary: #18482d;
            --forest-light: #2d6b47;
            --mint-bg: #f2f6f3;
            --sand-border: #dce6e0;
            --text-dark: #1a2d21;
            --text-muted: #6e8275;
            --font-body: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-heading: 'Playfair Display', Georgia, serif;
            --font-script: 'Caveat', cursive;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--mint-bg);
            color: var(--text-dark);
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Botanical Decorative Leaves in 4 Corners (Matching Mockup) */
        .corner-leaf {
            position: fixed;
            pointer-events: none;
            z-index: 1;
            opacity: 0.92;
            transition: opacity 0.3s ease;
        }

        .leaf-top-right {
            top: -20px;
            right: -20px;
            width: 260px;
            height: 260px;
        }

        .leaf-bottom-left {
            bottom: -30px;
            left: -30px;
            width: 290px;
            height: 290px;
        }

        .leaf-top-left {
            top: -15px;
            left: -15px;
            width: 170px;
            height: 170px;
            opacity: 0.85;
        }

        .leaf-bottom-right {
            bottom: -20px;
            right: -20px;
            width: 190px;
            height: 190px;
            opacity: 0.85;
        }

        /* Main Login Card Container */
        .login-master-card {
            position: relative;
            z-index: 10;
            max-width: 1060px;
            width: 100%;
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 25px 60px rgba(15, 45, 25, 0.12), 0 8px 24px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            display: flex;
            min-height: 640px;
            border: 1px solid rgba(220, 230, 224, 0.7);
        }

        /* Left Visual / Branding Column (50% Width) */
        .login-left-panel {
            width: 50%;
            position: relative;
            background: #113422 url('https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1200&q=80') center center / cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.75rem 2.75rem 2.5rem 2.75rem;
            color: #ffffff;
            overflow: hidden;
        }

        /* Gradient Overlay: Deep forest at top fading into the vibrant garden image at bottom */
        .login-left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(15, 45, 30, 0.96) 0%,
                rgba(15, 45, 30, 0.90) 38%,
                rgba(15, 45, 30, 0.62) 65%,
                rgba(15, 45, 30, 0.20) 88%,
                rgba(15, 45, 30, 0.05) 100%
            );
            z-index: 1;
        }

        .left-panel-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Top Brand Header in Left Panel */
        .left-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            width: 100%;
        }

        .left-brand-group {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .left-logo-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.4rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .left-brand-text h4 {
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 1.35rem;
            margin: 0;
            color: #ffffff;
            letter-spacing: -0.3px;
        }

        .left-brand-text small {
            display: block;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
            letter-spacing: 0.2px;
        }

        /* Cursive "Green Spaces Better Lives" (Exact to Mockup) */
        .left-cursive-tag {
            font-family: var(--font-script);
            font-size: 1.45rem;
            line-height: 1.1;
            color: #ffffff;
            text-align: right;
            transform: rotate(-3deg);
            padding-right: 0.25rem;
            position: relative;
        }

        .left-cursive-tag .curved-underline {
            display: block;
            margin-top: 2px;
            margin-left: auto;
            width: 58px;
            height: 6px;
        }

        /* Center Content: Welcome Back, Admin! */
        .welcome-content-wrap {
            margin-top: auto;
            margin-bottom: 2.25rem;
        }

        .welcome-heading {
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 2.65rem;
            line-height: 1.15;
            color: #ffffff;
            margin-bottom: 0.85rem;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .welcome-subtext {
            font-size: 0.95rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.88);
            max-width: 380px;
            margin-bottom: 2rem;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }

        /* Feature Badges Row (3 items separated by thin lines) */
        .feature-badges-row {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: rgba(15, 45, 30, 0.45);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            padding: 0.85rem 1rem;
            max-width: 440px;
        }

        .feature-badge-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex: 1;
        }

        .feature-badge-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .feature-badge-text {
            font-size: 0.76rem;
            font-weight: 500;
            line-height: 1.25;
            color: #ffffff;
            max-width: 92px;
        }

        .feature-badge-divider {
            width: 1px;
            height: 28px;
            background: rgba(255, 255, 255, 0.2);
            margin: 0 0.85rem;
        }

        /* Right Form Column (50% Width) */
        .login-right-panel {
            width: 50%;
            background: #ffffff;
            padding: 3.25rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Top Centered Brand in Form Column */
        .right-brand-center {
            text-align: center;
            margin-bottom: 1.85rem;
        }

        .right-logo-circle {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: 2.5px solid var(--forest-primary);
            color: var(--forest-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            margin-bottom: 0.65rem;
            background: rgba(24, 72, 45, 0.04);
            box-shadow: 0 4px 12px rgba(24, 72, 45, 0.08);
        }

        .right-brand-title {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--forest-deep);
            margin: 0;
            letter-spacing: -0.5px;
        }

        /* Decorative Horizontal Divider with "Maintenance System" */
        .system-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 0.4rem;
        }

        .system-divider-line {
            width: 44px;
            height: 1px;
            background: #7a9c87;
            opacity: 0.7;
        }

        .system-divider-text {
            font-size: 0.84rem;
            color: #3b6b4e;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* Form Header */
        .form-heading-area {
            text-align: center;
            margin-bottom: 1.85rem;
        }

        .form-heading-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.25rem 0;
        }

        .form-heading-sub {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Inputs Styling */
        .form-group-custom {
            margin-bottom: 1.15rem;
        }

        .form-label-custom {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #273a2e;
            margin-bottom: 0.45rem;
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            color: #839a8c;
            font-size: 1.05rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-custom {
            width: 100%;
            height: 48px;
            padding: 0.75rem 1rem 0.75rem 2.65rem;
            font-size: 0.93rem;
            color: var(--text-dark);
            background-color: #ffffff;
            border: 1.5px solid var(--sand-border);
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .input-custom::placeholder {
            color: #9cb0a3;
            font-size: 0.9rem;
        }

        .input-custom:focus {
            border-color: var(--forest-primary);
            box-shadow: 0 0 0 3.5px rgba(24, 72, 45, 0.12);
            outline: none;
        }

        .input-icon-wrap:focus-within .input-icon-left {
            color: var(--forest-primary);
        }

        /* Password Toggle Icon */
        .btn-toggle-eye {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #839a8c;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .btn-toggle-eye:hover {
            color: var(--forest-primary);
        }

        /* Remember & Forgot Row */
        .remember-forgot-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .custom-checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #4b6053;
            cursor: pointer;
            user-select: none;
            margin: 0;
        }

        .custom-checkbox {
            width: 17px;
            height: 17px;
            accent-color: var(--forest-primary);
            border-radius: 4px;
            cursor: pointer;
        }

        .forgot-pass-link {
            color: var(--forest-light);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-pass-link:hover {
            color: var(--forest-deep);
            text-decoration: underline;
        }

        /* Login Button (Deep Green, Full Width) */
        .btn-login-submit {
            width: 100%;
            height: 48px;
            background-color: var(--forest-deep);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.22s ease;
            box-shadow: 0 4px 14px rgba(15, 45, 30, 0.2);
        }

        .btn-login-submit:hover {
            background-color: #16402a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 45, 30, 0.3);
            color: #ffffff;
        }

        .btn-login-submit:active {
            transform: translateY(0);
        }

        /* Bottom Leaf Divider (Matching Mockup) */
        .bottom-leaf-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }

        .bottom-leaf-line {
            flex: 1;
            height: 1px;
            background: #e4ece7;
        }

        .bottom-leaf-icon {
            padding: 0 0.85rem;
            color: var(--forest-light);
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }

        .copyright-text {
            text-align: center;
            font-size: 0.82rem;
            color: #8c9e93;
            margin: 0;
        }

        /* Demo Helper Pill (College Project Demo) */
        .demo-pill-hint {
            margin-top: 1rem;
            background-color: #f3f8f5;
            border: 1px dashed #b2d5c1;
            border-radius: 8px;
            padding: 0.5rem 0.85rem;
            text-align: center;
            font-size: 0.8rem;
            color: #276241;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .demo-pill-hint:hover {
            background-color: #e8f4ed;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            body {
                padding: 1rem;
            }

            .login-master-card {
                flex-direction: column;
                max-width: 520px;
            }

            .login-left-panel {
                width: 100%;
                min-height: 380px;
                padding: 2rem;
            }

            .login-right-panel {
                width: 100%;
                padding: 2.25rem 2rem;
            }

            .welcome-heading {
                font-size: 2.15rem;
            }

            .corner-leaf {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- 1. Botanical Decorative Corner Leaves (SVG Vector Art) -->
    <!-- Top-Right Branch -->
    <svg class="corner-leaf leaf-top-right" viewBox="0 0 260 260" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M260 20C220 50 180 90 150 140C125 180 110 220 100 260" stroke="#2d6b47" stroke-width="2.5" stroke-linecap="round" opacity="0.6"/>
        <!-- Leaf 1 -->
        <path d="M210 50C210 50 170 45 160 70C150 95 185 105 185 105C185 105 220 100 225 75C230 50 210 50 210 50Z" fill="#3e825a" opacity="0.85"/>
        <path d="M210 50L172 87" stroke="#235438" stroke-width="1.2"/>
        <!-- Leaf 2 -->
        <path d="M175 105C175 105 135 110 130 135C125 160 160 165 160 165C160 165 195 155 195 130C195 105 175 105 175 105Z" fill="#52996e" opacity="0.8"/>
        <!-- Leaf 3 -->
        <path d="M245 80C245 80 210 95 215 125C220 155 250 145 250 145C250 145 275 125 270 95C265 65 245 80 245 80Z" fill="#2d6b47" opacity="0.9"/>
        <!-- Leaf 4 (Tip) -->
        <path d="M140 160C140 160 105 180 110 210C115 240 145 230 145 230C145 230 170 205 165 175C160 145 140 160 140 160Z" fill="#6ba882" opacity="0.75"/>
    </svg>

    <!-- Bottom-Left Branch -->
    <svg class="corner-leaf leaf-bottom-left" viewBox="0 0 290 290" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 270C50 240 100 200 140 140C170 95 195 50 210 0" stroke="#2d6b47" stroke-width="2.5" stroke-linecap="round" opacity="0.6"/>
        <!-- Leaf 1 -->
        <path d="M50 220C50 220 90 225 100 200C110 175 75 165 75 165C75 165 40 170 35 195C30 220 50 220 50 220Z" fill="#3e825a" opacity="0.85"/>
        <path d="M50 220L88 183" stroke="#235438" stroke-width="1.2"/>
        <!-- Leaf 2 -->
        <path d="M95 170C95 170 135 165 140 140C145 115 110 110 110 110C110 110 75 120 75 145C75 170 95 170 95 170Z" fill="#52996e" opacity="0.8"/>
        <!-- Leaf 3 -->
        <path d="M145 120C145 120 180 105 175 75C170 45 140 55 140 55C140 55 115 75 120 105C125 135 145 120 145 120Z" fill="#2d6b47" opacity="0.9"/>
        <!-- Leaf 4 -->
        <path d="M40 250C40 250 80 270 110 255C140 240 125 210 125 210C125 210 95 200 70 220C45 240 40 250 40 250Z" fill="#6ba882" opacity="0.75"/>
    </svg>

    <!-- Top-Left Branch -->
    <svg class="corner-leaf leaf-top-left" viewBox="0 0 170 170" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0C40 30 70 70 90 120" stroke="#3e825a" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
        <path d="M30 40C30 40 70 35 75 60C80 85 45 90 45 90C45 90 15 80 15 55C15 30 30 40 30 40Z" fill="#52996e" opacity="0.7"/>
        <path d="M60 85C60 85 95 90 100 115C105 140 75 145 75 145C75 145 50 135 50 110C50 85 60 85 60 85Z" fill="#3e825a" opacity="0.8"/>
    </svg>

    <!-- Bottom-Right Branch -->
    <svg class="corner-leaf leaf-bottom-right" viewBox="0 0 190 190" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M190 190C150 160 120 120 100 70" stroke="#3e825a" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
        <path d="M150 140C150 140 110 145 105 120C100 95 135 90 135 90C135 90 165 100 165 125C165 150 150 140 150 140Z" fill="#52996e" opacity="0.7"/>
        <path d="M120 95C120 95 85 90 80 65C75 40 105 35 105 35C105 35 130 45 130 70C130 95 120 95 120 95Z" fill="#3e825a" opacity="0.8"/>
    </svg>

    <!-- 2. Main Login Master Card -->
    <div class="login-master-card">

        <!-- ================= LEFT PANEL ================= -->
        <div class="login-left-panel">
            <div class="left-panel-content">
                <!-- Top Brand & Cursive Motto Row -->
                <div class="left-header-row">
                    <div class="left-brand-group">
                        <div class="left-logo-icon">
                            <!-- Custom Stylized Leaf inside circle -->
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                            </svg>
                        </div>
                        <div class="left-brand-text">
                            <h4>GardenCare</h4>
                            <small>Maintenance System</small>
                        </div>
                    </div>

                    <!-- Script Tag: Green Spaces, Better Lives -->
                    <div class="left-cursive-tag">
                        <div>Green Spaces</div>
                        <div>Better Lives</div>
                        <svg class="curved-underline" viewBox="0 0 58 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 3C18 5.5 40 5 56 2" stroke="rgba(255,255,255,0.7)" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <!-- Center Content: Welcome Back, Admin! -->
                <div class="welcome-content-wrap">
                    <h1 class="welcome-heading">
                        Welcome Back,<br>
                        Admin!
                    </h1>
                    <p class="welcome-subtext">
                        Manage your gardens, track maintenance, and keep them healthy.
                    </p>

                    <!-- Feature Badges (3 items in row with divider) -->
                    <div class="feature-badges-row">
                        <div class="feature-badge-item">
                            <div class="feature-badge-icon">
                                <i class="bi bi-flower2"></i>
                            </div>
                            <div class="feature-badge-text">
                                Garden Management
                            </div>
                        </div>

                        <div class="feature-badge-divider"></div>

                        <div class="feature-badge-item">
                            <div class="feature-badge-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>
                            <div class="feature-badge-text">
                                Maintenance Tracking
                            </div>
                        </div>

                        <div class="feature-badge-divider"></div>

                        <div class="feature-badge-item">
                            <div class="feature-badge-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="feature-badge-text">
                                Secure Access
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT PANEL ================= -->
        <div class="login-right-panel">

            <!-- Top Centered Brand Logo & Title -->
            <div class="right-brand-center">
                <div class="right-logo-circle">
                    <!-- Leaf inside Circle Logo matching Left -->
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                </div>
                <h3 class="right-brand-title">GardenCare</h3>
                <div class="system-divider">
                    <span class="system-divider-line"></span>
                    <span class="system-divider-text">Maintenance System</span>
                    <span class="system-divider-line"></span>
                </div>
            </div>

            <!-- Form Heading Area -->
            <div class="form-heading-area">
                <h2 class="form-heading-title">Portal Login</h2>
                <span class="visually-hidden">Admin Login</span>
                <p class="form-heading-sub">Access your dashboard (Admin, Customer, or Staff)</p>
            </div>

            <!-- Validation / Status Alerts -->
            <?php if(session('status') || session('success')): ?>
                <div class="alert alert-success py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    <div><?php echo e(session('status') ?? session('success')); ?></div>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                    <div><?php echo e($errors->first()); ?></div>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="<?php echo e(route('login.post')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- Email Address Field -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="emailInput">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope input-icon-left"></i>
                        <input type="email"
                               id="emailInput"
                               name="email"
                               class="input-custom <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('email')); ?>"
                               placeholder="Enter your email address"
                               required
                               autofocus>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="passwordInput">Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock input-icon-left"></i>
                        <input type="password"
                               id="passwordInput"
                               name="password"
                               class="input-custom <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Enter your password"
                               autocomplete="current-password"
                               required>
                        <button type="button" class="btn-toggle-eye" id="togglePasswordBtn" title="Toggle password visibility">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="remember-forgot-row">
                    <label class="custom-checkbox-label" for="rememberMe">
                        <input type="checkbox" name="remember" id="rememberMe" class="custom-checkbox" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <span>Remember me</span>
                    </label>

                    <a href="<?php echo e(route('password.request')); ?>" class="forgot-pass-link">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit Button (Deep Green Login) -->
                <button type="submit" class="btn-login-submit">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login</span>
                </button>
            </form>

            <!-- Bottom Leaf Divider (Matching Mockup) -->
            <div class="bottom-leaf-divider">
                <span class="bottom-leaf-line"></span>
                <span class="bottom-leaf-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#2d6b47">
                        <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"/>
                    </svg>
                </span>
                <span class="bottom-leaf-line"></span>
            </div>

            <!-- Copyright -->
            <p class="copyright-text">
                &copy; 2026 GardenCare. All rights reserved.
            </p>

            <!-- Customer Registration Link -->
            <div class="text-center mt-3 mb-1">
                <span class="small text-muted">New customer?</span>
                <a href="<?php echo e(route('register')); ?>" class="forgot-pass-link ms-1">Create Customer Account</a>
            </div>

            <!-- Back to Public Site Link -->
            <div class="text-center mt-2">
                <a href="<?php echo e(route('home')); ?>" class="text-muted small text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Back to Public Website
                </a>
            </div>
        </div>
    </div>

    <!-- Script for Eye Password Toggle -->
    <script>
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passInput && eyeIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passInput.getAttribute('type') === 'password';
                passInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.classList.toggle('bi-eye', !isPassword);
                eyeIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }
    </script>
</body>
</html>
<?php /**PATH D:\laragon\www\gardencare\resources\views/auth/login.blade.php ENDPATH**/ ?>