<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GlowUp Beauty' }} - GlowUp Store</title>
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
            --rose:     #ff4785;
            --mauve:    #c9a0dc;
            --cream:    #fff8f0;
            --dark:     #2d1b2e;
            --gray-l:   #f9f0f4;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: var(--dark);
            line-height: 1.6;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #fff;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(199,56,119,.08);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--pink-500);
        }

        .navbar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--dark);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--pink-500);
        }

        .nav-link.active {
            color: var(--pink-500);
            font-weight: 600;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .cart-icon {
            position: relative;
            font-size: 1.4rem;
            color: var(--dark);
            text-decoration: none;
            transition: color 0.3s;
        }

        .cart-icon:hover {
            color: var(--pink-500);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--pink-500);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .btn-login {
            background: var(--pink-50);
            color: var(--pink-600);
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid var(--pink-200);
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: var(--pink-500);
            color: #fff;
            border-color: var(--pink-500);
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, var(--pink-50) 0%, #fff 100%);
            padding: 60px 5%;
            text-align: center;
            border-bottom: 1px solid var(--pink-100);
        }

        .hero h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .hero p {
            color: #666;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .alert-success {
            background: #e6fffa;
            border: 1px solid #b2f5ea;
            color: #2c7a7b;
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark);
            color: #fff;
            padding: 60px 5% 30px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .footer-brand p {
            color: #aaa;
            font-size: 0.9rem;
        }

        .footer-links h4 {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--pink-300);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            text-decoration: none;
            color: #ccc;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #fff;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #777;
            font-size: 0.85rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero h2 { font-size: 2rem; }
            .nav-links { display: none; }
        }
    </style>
    @yield('styles')
</head>
<body>

<nav class="navbar">
    <a href="{{ route('shop.index') }}" class="navbar-brand">
        <i class="fas fa-spa"></i>
        <h1>GlowUp</h1>
    </a>

    <div class="nav-links">
        @if(request()->routeIs('shop.index'))
            <a href="{{ route('shop.index') }}" class="nav-link active">Beranda</a>
        @elseif(request()->routeIs('shop.show'))
            <a href="{{ route('shop.index') }}" class="nav-link">Beranda</a>
            <span style="color: #ccc; margin: 0 5px;">/</span>
            <span class="nav-link active" style="pointer-events: none;">Detail Produk</span>
        @elseif(request()->routeIs('cart.index'))
            <a href="{{ route('shop.index') }}" class="nav-link">Beranda</a>
            <span style="color: #ccc; margin: 0 5px;">/</span>
            <span class="nav-link active" style="pointer-events: none;">Keranjang</span>
        @elseif(request()->routeIs('checkout.index'))
            <a href="{{ route('shop.index') }}" class="nav-link">Beranda</a>
            <span style="color: #ccc; margin: 0 5px;">/</span>
            <span class="nav-link active" style="pointer-events: none;">Checkout</span>
        @elseif(request()->routeIs('checkout.success'))
            <a href="{{ route('shop.index') }}" class="nav-link">Beranda</a>
            <span style="color: #ccc; margin: 0 5px;">/</span>
            <span class="nav-link active" style="pointer-events: none;">Pesanan Sukses</span>
        @else
            <a href="{{ route('shop.index') }}" class="nav-link active">Beranda</a>
        @endif
    </div>

    <div class="nav-actions">
        <a href="{{ route('cart.index') }}" class="cart-icon">
            <i class="fas fa-shopping-bag"></i>
            @php $cart = session('cart', []); $count = count($cart); @endphp
            @if($count > 0)
                <span class="cart-count">{{ $count }}</span>
            @endif
        </a>
        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="btn-login">Dashboard</a>
            @else
                <span style="font-weight: 600; color: var(--dark); font-size: 0.9rem; margin-right: 5px;">Hai, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-login" style="background: none; border: 1px solid var(--pink-300); color: var(--pink-600); cursor: pointer;">Keluar</button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-login">Masuk</a>
        @endauth
    </div>
</nav>

@if(request()->routeIs('shop.index'))
    @guest
    <section class="hero">
        <h2>Beauty in Every Detail</h2>
        <p>Temukan koleksi makeup dan skincare premium untuk melengkapi kilau alami Anda setiap hari.</p>
        <a href="#produk" class="btn-login" style="background: var(--pink-500); color:#fff; padding: 12px 30px;">Mulai Belanja</a>
    </section>
    @endguest
@endif

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert" style="background: #fff5f5; border:1px solid #feb2b2; color: #c53030;">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

<footer>
    <div class="footer-content">
        <div class="footer-brand">
            <h3>GlowUp Beauty</h3>
            <p>Penyedia produk kecantikan terlengkap dan terpercaya sejak 2024. Kami percaya setiap orang berhak merasa cantik dan percaya diri.</p>
        </div>
        <div class="footer-links">
            <h4>Belanja</h4>
            <ul>
                <li><a href="#">Best Seller</a></li>
                <li><a href="#">Produk Baru</a></li>
                <li><a href="#">Skincare</a></li>
                <li><a href="#">Makeup</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4>Bantuan</h4>
            <ul>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Kebijakan Pengiriman</a></li>
                <li><a href="#">Lacak Pesanan</a></li>
                <li><a href="#">Hubungi Kami</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4>Ikuti Kami</h4>
            <div style="display: flex; gap: 15px; font-size: 1.2rem;">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 GlowUp Beauty Store. All Rights Reserved.</p>
    </div>
</footer>

@yield('scripts')
</body>
</html>
