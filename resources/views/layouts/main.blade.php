<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GlowUp Store' }} - GlowUp Beauty</title>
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
            background: var(--cream);
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(160deg, #2d1b2e 0%, #5c1a45 60%, #8b2252 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(199,56,119,.25);
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            text-align: center;
        }

        .sidebar-brand .logo-icon {
            font-size: 2.2rem;
            color: var(--pink-300);
            margin-bottom: 6px;
            display: block;
        }

        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-brand span {
            font-size: .75rem;
            color: var(--pink-300);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 20px 0;
            flex: 1;
        }

        .nav-label {
            font-size: .65rem;
            color: rgba(255,255,255,.4);
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 14px 24px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 24px;
            color: rgba(255,255,255,.7);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: all .25s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255,255,255,.1);
            color: #fff;
            border-left-color: var(--pink-400);
        }

        .nav-item i { width: 20px; text-align: center; font-size: 1rem; }

        .sidebar-footer {
            padding: 18px 24px;
            border-top: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.5);
            font-size: .75rem;
            text-align: center;
        }

        /* ===== MAIN ===== */
        .main-wrap {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f0e0ea;
            box-shadow: 0 2px 8px rgba(199,56,119,.08);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-title i { color: var(--pink-500); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-badge {
            background: linear-gradient(135deg, var(--pink-500), var(--mauve));
            color: #fff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-content {
            padding: 28px 32px;
            flex: 1;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .88rem;
            font-weight: 500;
        }

        .alert-success {
            background: #fff0f6;
            border: 1px solid var(--pink-200);
            color: var(--pink-700);
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #ffc9c9;
            color: #c0392b;
        }

        /* ===== CARDS ===== */
        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(199,56,119,.08);
            border: 1px solid #fce8f3;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            background: linear-gradient(135deg, var(--pink-50), #fff);
            border-bottom: 1px solid #fce8f3;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-header h3 i { color: var(--pink-500); }
        .card-body { padding: 24px; }

        /* ===== STAT CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 2px 16px rgba(199,56,119,.08);
            border: 1px solid #fce8f3;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform .2s;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-icon.pink   { background: linear-gradient(135deg, var(--pink-400), var(--pink-600)); color: #fff; }
        .stat-icon.rose   { background: linear-gradient(135deg, #ff8fab, #c9184a);                color: #fff; }
        .stat-icon.mauve  { background: linear-gradient(135deg, #c9a0dc, #9a4f8c);                color: #fff; }
        .stat-icon.peach  { background: linear-gradient(135deg, #ffb3c1, #e05c73);                color: #fff; }

        .stat-info h4 { font-size: 1.6rem; font-weight: 700; color: var(--dark); }
        .stat-info p  { font-size: .78rem; color: #999; font-weight: 500; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: .85rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-pink {
            background: linear-gradient(135deg, var(--pink-500), var(--pink-700));
            color: #fff;
            box-shadow: 0 4px 14px rgba(247,45,122,.3);
        }

        .btn-pink:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(247,45,122,.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--pink-600);
            border: 2px solid var(--pink-300);
        }

        .btn-outline:hover { background: var(--pink-50); }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b8a, #c0392b);
            color: #fff;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffbe76, #f0932b);
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, #78e08f, #38ada9);
            color: #fff;
        }

        .btn-sm { padding: 6px 13px; font-size: .78rem; }

        /* ===== TABLE ===== */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .85rem;
        }

        thead {
            background: linear-gradient(135deg, var(--pink-50), #fff0f9);
        }

        th {
            padding: 13px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--pink-700);
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 2px solid var(--pink-200);
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid #fce8f3;
            color: #444;
        }

        tr:hover td { background: var(--pink-50); }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
        }

        .badge-pink    { background: var(--pink-100); color: var(--pink-700); }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger  { background: #f8d7da; color: #721c24; }
        .badge-info    { background: #d1ecf1; color: #0c5460; }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .form-group label i { color: var(--pink-500); margin-right: 4px; }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #f0d9e8;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: .88rem;
            color: var(--dark);
            background: var(--pink-50);
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--pink-400);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(247,45,122,.1);
        }

        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 90px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--dark);
        }

        .page-header h2 span {
            color: var(--pink-500);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #ccc;
        }

        .empty-state i { font-size: 3rem; margin-bottom: 14px; color: var(--pink-200); }
        .empty-state p { font-size: .9rem; }

        /* ===== LOGOUT BTN ===== */
        .btn-logout {
            background: none;
            border: 2px solid rgba(255,255,255,.25);
            color: rgba(255,255,255,.7);
            padding: 8px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: .78rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all .2s;
            width: 100%;
            justify-content: center;
            margin-top: 10px;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,.1);
            border-color: var(--pink-400);
            color: #fff;
        }

        .topbar-logout {
            background: none;
            border: 2px solid var(--pink-300);
            color: var(--pink-600);
            padding: 6px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: .78rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all .2s;
        }

        .topbar-logout:hover {
            background: var(--pink-50);
            border-color: var(--pink-500);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .main-wrap { margin-left: 200px; }
            .page-content { padding: 18px; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-spa logo-icon"></i>
        <h1>GlowUp</h1>
        <span>Beauty Store</span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <div class="nav-label">Manajemen</div>
        <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Kategori
        </a>
        <a href="{{ route('produk.index') }}" class="nav-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i> Produk
        </a>
        <a href="{{ route('supplier.index') }}" class="nav-item {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="fas fa-truck"></i> Supplier
        </a>
        <a href="{{ route('transaksi.index') }}" class="nav-item {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="fas fa-receipt"></i> Transaksi
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="margin-bottom: 8px;">
            <i class="fas fa-user-circle" style="color:var(--pink-300);margin-right:4px;"></i>
            <span style="color:rgba(255,255,255,.8);font-weight:600;font-size:.82rem;">{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
        <div style="margin-top:12px;">
            <i class="fas fa-heart" style="color:var(--pink-400)"></i> GlowUp Beauty &copy; 2026
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
    <div class="topbar">
        <div class="topbar-title">
            <i class="fas fa-spa"></i>
            {{ $title ?? 'Dashboard' }}
        </div>
        <div class="topbar-right">
            <div class="admin-badge">
                <i class="fas fa-user-shield"></i> {{ Auth::user()->name }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="topbar-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="page-content">
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">
                <i class="fas fa-times-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

</body>
</html>
