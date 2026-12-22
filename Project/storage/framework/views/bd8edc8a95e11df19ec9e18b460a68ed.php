<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Account - GardenCare Maintenance System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">

    <style>
        :root {
            --bg-gradient-start: #eaf2eb;
            --bg-gradient-end: #dce7de;
            --dark-panel-top: #103220;
            --dark-panel-bottom: #1d4e34;
            --accent-mint: #52c17c;
            --text-dark: #162a1d;
            --text-muted: #6c7a71;
            --input-border: #e1e8e3;
            --btn-primary-green: #16482b;
            --btn-primary-hover: #0e331e;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, #e1ece3 50%, var(--bg-gradient-end) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: var(--text-dark);
        }
        .auth-split-card {
            width: 100%;
            max-width: 960px;
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 25px 60px rgba(13, 38, 22, 0.14), 0 4px 18px rgba(13, 38, 22, 0.06);
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        .auth-left-panel {
            width: 44%;
            background: linear-gradient(155deg, var(--dark-panel-top) 0%, #153e28 50%, var(--dark-panel-bottom) 100%);
            padding: 3rem 2.5rem;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .brand-logo-row { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2.5rem; }
        .brand-leaf-circle {
            width: 38px; height: 38px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex; align-items: center; justify-content: center;
        }
        .brand-name { font-size: 1.35rem; font-weight: 700; color: #ffffff; }
        .hero-headline { font-family: 'Playfair Display', serif; font-size: 2.1rem; line-height: 1.2; margin-bottom: 1rem; }
        .hero-subtext { font-size: 0.92rem; line-height: 1.65; color: rgba(235, 245, 238, 0.82); }
        .pill-badge {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.76rem; padding: 0.35rem 0.8rem; border-radius: 50px;
        }
        .auth-right-panel {
            width: 56%;
            padding: 2.75rem 3rem;
            background: #ffffff;
        }
        .form-heading-title { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700; color: #162a1d; }
        .form-label-custom { font-size: 0.82rem; font-weight: 600; color: #36473d; margin-bottom: 0.35rem; display: block; }
        .input-custom {
            width: 100%; height: 46px; padding: 0 1rem 0 2.5rem;
            border: 1.5px solid var(--input-border); border-radius: 12px;
            font-size: 0.92rem; color: #162a1d; background: #fbfdfb;
        }
        .input-custom:focus { outline: none; border-color: #21663e; background: #fff; box-shadow: 0 0 0 4px rgba(33,102,62,0.1); }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: #7a8b81; }
        .btn-submit-green {
            width: 100%; height: 48px;
            background: linear-gradient(135deg, #1b5633 0%, var(--btn-primary-green) 100%);
            color: #ffffff; border: none; border-radius: 12px; font-weight: 600;
            box-shadow: 0 8px 20px rgba(22, 72, 43, 0.25);
        }
        .btn-submit-green:hover { background: var(--btn-primary-hover); }
        .link-green { color: #1d5d38; font-weight: 600; text-decoration: none; }
        .link-green:hover { text-decoration: underline; }
        @media (max-width: 820px) {
            .auth-split-card { flex-direction: column; }
            .auth-left-panel, .auth-right-panel { width: 100%; padding: 2rem 1.75rem; }
        }
    </style>
</head>
<body>
<div class="auth-split-card">
    <div class="auth-left-panel">
        <div>
            <div class="brand-logo-row">
                <div class="brand-leaf-circle">
                    <i class="bi bi-tree-fill text-success-subtle"></i>
                </div>
                <span class="brand-name">GardenCare</span>
            </div>
            <h1 class="hero-headline">Join Our Botanical Care Portal</h1>
            <p class="hero-subtext">
                Create your customer account to book maintenance services, track service requests, and manage your garden care appointments securely.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="pill-badge"><i class="bi bi-calendar-check text-success"></i> Track Bookings</span>
            <span class="pill-badge"><i class="bi bi-shield-lock text-success"></i> Encrypted Auth</span>
        </div>
    </div>

    <div class="auth-right-panel">
        <div class="mb-4">
            <h2 class="form-heading-title mb-1">Create Customer Account</h2>
            <p class="text-muted small mb-0">Register to manage your GardenCare bookings</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('register.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label-custom" for="name">Full Name</label>
                <div class="input-wrap">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" id="name" name="name" class="input-custom" value="<?php echo e(old('name')); ?>" placeholder="Enter your full name" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label-custom" for="email">Email Address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="input-custom" value="<?php echo e(old('email')); ?>" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label-custom" for="password">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="input-custom" placeholder="Min. 8 chars (upper, lower, number)" autocomplete="new-password" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label-custom" for="password_confirmation">Confirm Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input-custom" placeholder="Re-enter password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit-green mb-3">
                <i class="bi bi-person-plus me-1"></i> Create Account
            </button>

            <div class="d-flex justify-content-between align-items-center small pt-1">
                <a href="<?php echo e(route('home')); ?>" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
                <span>Already registered? <a href="<?php echo e(route('login')); ?>" class="link-green">Login</a></span>
            </div>
        </form>
    </div>
</div>
</body>
</html>
<?php /**PATH D:\laragon\www\gardencare\resources\views/auth/register.blade.php ENDPATH**/ ?>