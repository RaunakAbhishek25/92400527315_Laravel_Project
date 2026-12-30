<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - GardenCare Maintenance System</title>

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
            max-width: 460px;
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
        <div class="mb-2"><i class="bi bi-key-fill fs-2 text-success-subtle"></i></div>
        <h1 class="recovery-title">Forgot Password</h1>
        <p class="small mb-0 opacity-75">Enter your email address to receive a secure password reset link.</p>
    </div>

    <div class="p-4">
        @if (session('status'))
            <div class="alert alert-success py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label small fw-semibold text-dark" for="email">Email Address</label>
                <div class="position-relative">
                    <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    <input type="email" id="email" name="email" class="input-custom" value="{{ old('email') }}" placeholder="Enter your registered email" required autofocus>
                </div>
            </div>

            <button type="submit" class="btn-submit-green mb-3">
                <i class="bi bi-send me-1"></i> Send Reset Link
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
