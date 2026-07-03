@extends('layouts.shop')

@section('styles')
<style>
    .cart-wrap {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
    }

    .cart-table {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(199,56,119,.05);
        border: 1px solid var(--pink-100);
    }

    .cart-item {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 20px;
        padding: 20px 0;
        border-bottom: 1px solid var(--pink-50);
        align-items: center;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item-img {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--pink-50);
    }

    .cart-item-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-item-info h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .cart-item-info p {
        color: var(--pink-500);
        font-weight: 700;
        font-size: 1rem;
    }

    .cart-qty {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid var(--pink-200);
        background: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--pink-600);
        transition: all 0.2s;
    }

    .qty-btn:hover {
        background: var(--pink-500);
        color: #fff;
        border-color: var(--pink-500);
    }

    .cart-summary {
        background: var(--dark);
        color: #fff;
        border-radius: 20px;
        padding: 30px;
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 0.95rem;
    }

    .summary-total {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
        display: flex;
        justify-content: space-between;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .btn-checkout {
        display: block;
        width: 100%;
        padding: 15px;
        background: var(--pink-500);
        color: #fff;
        text-align: center;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        margin-top: 30px;
        transition: all 0.3s;
    }

    .btn-checkout:hover {
        background: var(--pink-600);
        transform: translateY(-2px);
    }

    .btn-remove {
        color: #ff4d4d;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    @media (max-width: 992px) {
        .cart-wrap { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<h2 class="section-title">Keranjang <span>Belanja</span></h2>

@if(count($cart) > 0)
    <div class="cart-wrap">
        <div class="cart-table">
            @php $total = 0; @endphp
            @foreach($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity'] @endphp
                <div class="cart-item">
                    <div class="cart-item-img">
                        @if($details['image'])
                            <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}">
                        @else
                            <div style="height:100%; display:flex; align-items:center; justify-content:center; background:#f5f5f5;">
                                <i class="fas fa-image" style="color:#ddd;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="cart-item-info">
                        <h3>{{ $details['name'] }}</h3>
                        <p>Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-remove">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                    <div class="cart-qty">
                        <form action="{{ route('cart.update', $id) }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit" class="qty-btn">-</button>
                        </form>
                        <span style="font-weight: 600; min-width: 20px; text-align: center;">{{ $details['quantity'] }}</span>
                        <form action="{{ route('cart.update', $id) }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="action" value="increase">
                            <button type="submit" class="qty-btn">+</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="cart-summary">
            <h3 class="summary-title">Ringkasan Pesanan</h3>
            <div class="summary-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Biaya Pengiriman</span>
                <span style="color: #77e08f;">GRATIS</span>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            
            <a href="{{ route('checkout.index') }}" class="btn-checkout">
                Lanjut ke Checkout <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
            </a>
            
            <a href="{{ route('shop.index') }}" style="display: block; text-align: center; color: #aaa; text-decoration: none; font-size: 0.9rem; margin-top: 20px;">
                <i class="fas fa-arrow-left"></i> Kembali Belanja
            </a>
        </div>
    </div>
@else
    <div style="text-align: center; padding: 80px 0;">
        <i class="fas fa-shopping-bag fa-4x" style="color: var(--pink-100); margin-bottom: 25px; display: block;"></i>
        <h3 style="font-size: 1.5rem; margin-bottom: 15px;">Keranjang Anda masih kosong</h3>
        <p style="color: #666; margin-bottom: 30px;">Yuk, temukan produk kecantikan impianmu sekarang!</p>
        <a href="{{ route('shop.index') }}" class="btn-login" style="background: var(--pink-500); color:#fff; padding: 12px 40px;">
            Mulai Belanja
        </a>
    </div>
@endif
@endsection
