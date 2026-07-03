@extends('layouts.shop')

@section('styles')
<style>
    .detail-wrap {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 50px;
        align-items: start;
        margin-top: 20px;
    }

    .detail-image {
        background: var(--pink-50);
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid var(--pink-100);
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-info {
        padding: 10px 0;
    }

    .detail-category {
        font-size: 0.85rem;
        color: var(--pink-600);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 15px;
        display: inline-block;
        background: var(--pink-50);
        padding: 5px 15px;
        border-radius: 20px;
    }

    .detail-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .detail-price {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--pink-500);
        margin-bottom: 25px;
    }

    .detail-desc {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.8;
        margin-bottom: 35px;
        border-top: 1px solid var(--pink-50);
        padding-top: 25px;
    }

    .detail-meta {
        display: flex;
        gap: 30px;
        margin-bottom: 35px;
        font-size: 0.9rem;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
    }

    .meta-label {
        color: #aaa;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .meta-value {
        font-weight: 600;
        color: var(--dark);
    }

    .btn-buy {
        padding: 15px 40px;
        background: var(--dark);
        color: #fff;
        border: none;
        border-radius: 15px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-buy:hover {
        background: var(--pink-500);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(247,45,122,.25);
    }

    @media (max-width: 768px) {
        .detail-wrap { grid-template-columns: 1fr; gap: 30px; }
        .detail-image { height: 350px; }
        .detail-title { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="detail-wrap">
    <div class="detail-image">
        @if($product->gambar)
            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
        @else
            <div style="height:100%; display:flex; align-items:center; justify-content:center; background:#f5f5f5; width: 100%;">
                <i class="fas fa-image fa-4x text-muted" style="color:#ddd;"></i>
            </div>
        @endif
    </div>
    
    <div class="detail-info">
        <span class="detail-category">{{ $product->kategori->nama_kategori ?? 'Umum' }}</span>
        <h2 class="detail-title">{{ $product->nama_produk }}</h2>
        <div class="detail-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
        
        <div class="detail-meta">
            <div class="meta-item">
                <span class="meta-label">Ketersediaan</span>
                <span class="meta-value" style="{{ $product->stok > 0 ? 'color:#2ecc71;' : 'color:#e74c3c;' }}">
                    {{ $product->stok > 0 ? 'Stok Ready (' . $product->stok . ')' : 'Stok Habis' }}
                </span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Pemasok</span>
                <span class="meta-value">{{ $product->supplier->nama_supplier ?? 'GlowUp Dist' }}</span>
            </div>
        </div>

        <div class="detail-desc">
            <h4 style="margin-bottom: 10px; color: var(--dark);">Deskripsi Produk</h4>
            <p>{{ $product->deskripsi ?? 'Tidak ada deskripsi produk.' }}</p>
        </div>

        @auth
            @if($product->stok > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-buy">
                        <i class="fas fa-shopping-bag"></i> Masukkan ke Keranjang
                    </button>
                </form>
            @else
                <button class="btn-buy" style="background:#ccc; cursor:not-allowed;" disabled>
                    <i class="fas fa-ban"></i> Stok Habis
                </button>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-buy" style="background: var(--pink-500); color: #fff; text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Login untuk Membeli
            </a>
        @endauth
        
        <a href="{{ route('shop.index') }}" style="display: inline-block; margin-top: 25px; color: #999; text-decoration: none; font-size: 0.9rem; transition: color 0.2s;">
            <i class="fas fa-arrow-left"></i> Kembali ke Galeri Produk
        </a>
    </div>
</div>
@endsection
