<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GlowUp Beauty Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-50:  #fff0f6;
            --pink-100: #ffe0ee;
            --pink-200: #ffc2d9;
            --pink-300: #ff94be;
            --pink-400: #ff5c9a;
            --pink-500: #f72d7a;
            --pink-600: #e0105e;
            --pink-700: #bc0a4c;
            --mauve:    #c9a0dc;
            --cream:    #fff8f0;
            --dark:     #2d1b2e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2d1b2e 0%, #5c1a45 40%, #8b2252 70%, #c9a0dc 100%);
            position: relative;
            overflow: hidden;
        }

        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: .08;
            animation: float 8s ease-in-out infinite;
        }

        body::before {
            width: 500px; height: 500px;
            background: var(--pink-400);
            top: -120px; right: -100px;
        }

        body::after {
            width: 400px; height: 400px;
            background: var(--mauve);
            bottom: -80px; left: -60px;
            animation-delay: 3s;
            animation-direction: reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            position: relative;
            z-index: 10;
            animation: fadeInUp .6s ease-out;
        }

        .login-card {
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow:
                0 20px 60px rgba(92, 26, 69, .3),
                0 0 0 1px rgba(255, 255, 255, .1);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-brand .logo-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--pink-500), var(--pink-700));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fff;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(247, 45, 122, .35);
        }

        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--dark);
            line-height: 1.1;
        }

        .login-brand p {
            font-size: .78rem;
            color: #999;
            margin-top: 4px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: .78rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .form-group label i {
            color: var(--pink-500);
            margin-right: 6px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pink-300);
            font-size: .88rem;
            transition: color .2s;
        }

        .form-control {
            width: 100%;
            padding: 11px 16px 11px 46px;
            border: 2px solid #f0d9e8;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: .88rem;
            color: var(--dark);
            background: var(--pink-50);
            transition: all .25s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--pink-400);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(247, 45, 122, .1);
        }

        .form-control:focus + i {
            color: var(--pink-500);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--pink-500), var(--pink-700));
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: .92rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 24px rgba(247, 45, 122, .35);
            transition: all .25s;
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.15), transparent);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(247, 45, 122, .45);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .8rem;
            font-weight: 500;
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #ffc9c9;
            color: #c0392b;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: .75rem;
            color: rgba(255, 255, 255, .5);
        }

        .login-footer i { color: var(--pink-300); }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-brand">
            <div class="logo-icon">
                <i class="fas fa-spa"></i>
            </div>
            <h1>Daftar Akun</h1>
            <p>GlowUp Beauty Store</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                <div class="input-wrapper">
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Amanda"
                           value="{{ old('name') }}" required autofocus>
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-control" placeholder="amanda@email.com"
                           value="{{ old('email') }}" required>
                    <i class="fas fa-envelope"></i>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" class="form-control"
                           placeholder="Minimal 6 karakter..." required>
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Konfirmasi Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Ulangi password..." required>
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-user-plus"></i> Daftar
            </button>
            <div style="text-align: center; margin-top: 15px; font-size: 0.82rem;">
                <span style="color: #777;">Sudah punya akun?</span>
                <a href="{{ route('login') }}" style="color: var(--pink-600); font-weight: 600; text-decoration: none;">Masuk disini</a>
            </div>
        </form>
    </div>

    <div class="login-footer">
        <i class="fas fa-heart"></i> GlowUp Beauty Store &copy; 2026
    </div>
</div>

</body>
</html>
