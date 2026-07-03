@extends('layouts.shop')

@section('content')
<div style="max-width: 600px; margin: 60px auto; text-align: center; background: #fff; padding: 50px; border-radius: 30px; box-shadow: 0 20px 50px rgba(199,56,119,.1); border: 1px solid var(--pink-100);">
    <div style="width: 80px; height: 80px; background: #e6fffa; color: #38b2ac; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 30px;">
        <i class="fas fa-check"></i>
    </div>
    
    <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 15px;">Terima Kasih!</h2>
    <p style="color: #666; margin-bottom: 30px; line-height: 1.8;">
        Pesanan Anda telah kami terima dengan kode transaksi: <br>
        <strong style="color: var(--pink-600); font-size: 1.2rem;">{{ $transaksi->kode_transaksi }}</strong>
    </p>

    <div style="background: var(--pink-50); padding: 25px; border-radius: 20px; text-align: left; margin-bottom: 35px; border: 1px solid var(--pink-100);">
        <h4 style="margin-bottom: 15px; color: var(--pink-700);"><i class="fas fa-university"></i> Instruksi Pembayaran:</h4>
        <p style="font-size: 0.9rem; margin-bottom: 10px;">Silakan transfer sebesar <strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong> ke rekening berikut:</p>
        <div style="background: #fff; padding: 15px; border-radius: 10px; font-weight: 600; color: var(--dark);">
            Bank BCA <br>
            9823-1234-567 <br>
            a/n GlowUp Beauty Store
        </div>
        <p style="font-size: 0.85rem; margin-top: 15px; color: #888;">*Jangan lupa lampirkan bukti transfer saat konfirmasi via WhatsApp.</p>
    </div>

    <div style="display: flex; gap: 15px; justify-content: center;">
        <a href="{{ route('shop.index') }}" class="btn-login" style="padding: 12px 25px;">Kembali Belanja</a>
        <a href="https://wa.me/628123456789?text=Halo%20GlowUp,%20saya%20ingin%20konfirmasi%20pembayaran%20untuk%20pesanan%20{{ $transaksi->kode_transaksi }}" target="_blank" class="btn-login" style="background: #25D366; color: #fff; border-color: #25D366; padding: 12px 25px;">
            <i class="fab fa-whatsapp"></i> Konfirmasi WA
        </a>
    </div>
</div>
@endsection
