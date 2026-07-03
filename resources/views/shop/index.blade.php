@extends('layouts.shop')

@section('styles')
<style>
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 30px;
    }

    .product-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s;
        border: 1px solid var(--pink-100);
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(199,56,119,.1);
        border-color: var(--pink-200);
    }

    .product-image {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: var(--pink-50);
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255,255,255,0.9);
        color: var(--pink-600);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        backdrop-filter: blur(5px);
    }

    .product-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 0.75rem;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--pink-500);
        margin-top: auto;
        margin-bottom: 15px;
    }

    .btn-add {
        width: 100%;
        padding: 12px;
        background: var(--dark);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-add:hover {
        background: var(--pink-500);
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-title::after {
        content: '';
        height: 2px;
        background: var(--pink-200);
        flex-grow: 1;
    }

    .search-filter-bar {
        background: #fff;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(199,56,119,.04);
        border: 1px solid var(--pink-100);
        margin-bottom: 40px;
    }

    .search-form {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .input-group, .select-group {
        position: relative;
        flex-grow: 1;
        min-width: 200px;
    }

    .input-group i, .select-group i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--pink-400);
        font-size: 0.95rem;
    }

    .search-input, .filter-select {
        width: 100%;
        padding: 12px 15px 12px 42px;
        border: 1px solid #f0d9e8;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        background: var(--pink-50);
        outline: none;
        transition: all 0.3s;
        color: var(--dark);
    }

    .search-input:focus, .filter-select:focus {
        border-color: var(--pink-400);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(247,45,122,.1);
    }

    .filter-select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f72d7a'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 20px;
    }

    .btn-search {
        padding: 12px 30px;
        background: var(--pink-500);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Poppins', sans-serif;
    }

    .btn-search:hover {
        background: var(--pink-600);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(247,45,122,.2);
    }

    .btn-clear-filter {
        padding: 12px 20px;
        background: #f5f5f5;
        color: #666;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s;
        display: inline-block;
        text-align: center;
    }

    .btn-clear-filter:hover {
        background: #e5e5e5;
        color: #333;
    }
</style>
@endsection

@section('content')
<div id="produk">
    <h2 class="section-title">Koleksi Produk <span>Terbaik</span></h2>

    <!-- Search and Filter Bar -->
    <div class="search-filter-bar">
        <form action="{{ route('shop.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" placeholder="Cari produk kecantikan..." value="{{ request('search') }}" class="search-input">
            </div>
            <div class="select-group">
                <i class="fas fa-tags filter-icon"></i>
                <select name="kategori" class="filter-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('kategori') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-search">
                <i class="fas fa-search"></i> Cari
            </button>
            @if(request('search') || request('kategori'))
                <a href="{{ route('shop.index') }}" class="btn-clear-filter">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <div class="product-card">
                <div class="product-image">
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                    @else
                        <div style="height:100%; display:flex; align-items:center; justify-content:center; background:#f5f5f5;">
                            <i class="fas fa-image fa-3x text-muted" style="color:#ddd;"></i>
                        </div>
                    @endif
                    <div class="product-badge">{{ $product->kategori->nama_kategori ?? 'Umum' }}</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Stok: {{ $product->stok }}</span>
                    <h3 class="product-title">{{ $product->nama_produk }}</h3>
                    <div class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                    
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('shop.show', $product->id) }}" class="btn-add" style="background: var(--pink-50); color: var(--pink-600); border: 1px solid var(--pink-200); flex-grow: 1; text-align: center;">
                            Detail
                        </a>
                        @auth
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="flex-grow: 1;">
                                @csrf
                                <button type="submit" class="btn-add">
                                    <i class="fas fa-cart-plus"></i> + Keranjang
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 100px 0;">
                <i class="fas fa-box-open fa-4x" style="color: var(--pink-100); margin-bottom: 20px; display: block;"></i>
                <h3>Belum ada produk tersedia.</h3>
                <p>Silakan hubungi admin untuk informasi lebih lanjut.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
