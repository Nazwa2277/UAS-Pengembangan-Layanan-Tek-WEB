@extends('layouts.shop')

@section('styles')
<style>
    .checkout-wrap {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 40px;
    }

    .checkout-form {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(199,56,119,.05);
        border: 1px solid var(--pink-100);
    }

    .form-section-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--dark);
    }

    .form-section-title i { color: var(--pink-500); }

    .form-group { margin-bottom: 20px; }

    .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--pink-500);
        outline: none;
        box-shadow: 0 0 0 3px var(--pink-50);
    }

    .order-summary {
        background: #f9f9f9;
        border-radius: 20px;
        padding: 30px;
        border: 1px solid #eee;
        height: fit-content;
    }

    .item-mini {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: #666;
    }

    .total-big {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px dashed #ddd;
        display: flex;
        justify-content: space-between;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--pink-600);
    }

    .btn-pay {
        width: 100%;
        padding: 15px;
        background: var(--dark);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 30px;
        transition: all 0.3s;
    }

    .btn-pay:hover {
        background: var(--pink-500);
        transform: translateY(-2px);
    }

    @media (max-width: 992px) {
        .checkout-wrap { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<h2 class="section-title">Informasi <span>Pengiriman</span></h2>

<div class="checkout-wrap">
    <div class="checkout-form">
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="form-section-title">
                <i class="fas fa-user"></i> Data Diri
            </div>
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_pembeli" class="form-control" placeholder="Contoh: Siti Aisyah" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon / WhatsApp</label>
                <input type="text" name="telepon_pembeli" class="form-control" placeholder="Contoh: 08123456789" required>
            </div>

            <div class="form-section-title" style="margin-top: 40px;">
                <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat_pembeli" class="form-control" rows="4" placeholder="Jalan, No Rumah, Kelurahan, Kecamatan, Kota, Kode Pos" required></textarea>
            </div>

            <div class="form-section-title" style="margin-top: 40px;">
                <i class="fas fa-credit-card"></i> Metode Pembayaran
            </div>
            <div style="padding: 15px; background: var(--pink-50); border-radius: 10px; border: 1px solid var(--pink-200); color: var(--pink-700); font-size: 0.9rem; font-weight: 500;">
                <i class="fas fa-info-circle"></i> Saat ini kami hanya melayani pembayaran via <strong>Transfer Bank</strong>. Detail rekening akan dikirim setelah checkout.
            </div>

            <button type="submit" class="btn-pay">
                Buat Pesanan Sekarang <i class="fas fa-check-circle" style="margin-left: 10px;"></i>
            </button>
        </form>
    </div>

    <div class="order-summary">
        <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 25px;">Pesanan Anda</h3>
        
        @php $total = 0; @endphp
        @foreach($cart as $id => $details)
            @php $total += $details['price'] * $details['quantity'] @endphp
            <div class="item-mini">
                <span>{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                <span>Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
            </div>
        @endforeach

        <div class="item-mini" style="margin-top: 15px;">
            <span>Subtotal</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <div class="item-mini">
            <span>Ongkos Kirim</span>
            <span style="color: #78e08f; font-weight: 600;">GRATIS</span>
        </div>

        <div class="total-big">
            <span>Total Bayar</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <div style="margin-top: 25px; font-size: 0.8rem; color: #999; text-align: center;">
            <i class="fas fa-shield-alt"></i> Transaksi Anda aman dan terenkripsi.
        </div>
    </div>
</div>
@endsection
