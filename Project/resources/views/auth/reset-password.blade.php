<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - GardenCare Maintenance System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf2eb 0%, #dce7de 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .recovery-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(13, 38, 22, 0.12);
            overflow: hidden;
        }
        .recovery-banner {
            background: linear-gradient(135deg, #103220 0%, #1d4e34 100%);
            color: #ffffff;
            padding: 2rem;
            text-align: center;
        }
        .recovery-title { font-family: 'Playfair Display', serif; font-size: 1.65rem; font-weight: 700; margin-bottom: 0.4rem; }
        .input-custom {
            width: 100%; height: 48px; padding: 0 1rem 0 2.5rem;
            border: 1.5px solid #e1e8e3; border-radius: 12px; background: #fbfdfb;
        }
        .input-custom:focus { outline: none; border-color: #21663e; background: #fff; box-shadow: 0 0 0 4px rgba(33,102,62,0.1); }
        .btn-submit-green {
            width: 100%; height: 48px;
            background: linear-gradient(135deg, #1b5633 0%, #16482b 100%);
            color: #ffffff; border: none; border-radius: 12px; font-weight: 600;
        }
    </style>
</head>
<body>
<div class="recovery-card">
    <div class="recovery-banner">
        <div class="mb-2"><i class="bi bi-shield-lock-fill fs-2 text-success-subtle"></i></div>
        <h1 class="recovery-title">Set New Password</h1>
        <p class="small mb-0 opacity-75">Choose a strong password for your GardenCare account.</p>
    </div>

    <div class="p-4">
        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark" for="email">Email Address</label>
                <div class="position-relative">
                    <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    <input type="email" id="email" name="email" class="input-custom" value="{{ old('email', $email) }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark" for="password">New Password</label>
                <div class="position-relative">
                    <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    <input type="password" id="password" name="password" class="input-custom" placeholder="Min. 8 chars (upper, lower, number)" autocomplete="new-password" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-dark" for="password_confirmation">Confirm New Password</label>
                <div class="position-relative">
                    <i class="bi bi-lock-fill position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input-custom" placeholder="Confirm your new password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit-green mb-3">
                <i class="bi bi-check2-circle me-1"></i> Reset Password
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="small text-success fw-semibold text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
