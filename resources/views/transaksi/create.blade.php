@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Tambah <span>Transaksi</span></h2>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Form Tambah Transaksi</h3>
        <span class="badge badge-pink">Kode: {{ $kode }}</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('transaksi.store') }}">
            @csrf
            <!-- Info Kode -->
            <div class="form-group">
                <label><i class="fas fa-barcode"></i> Kode Transaksi (Auto-generate)</label>
                <input type="text" name="kode_transaksi" class="form-control" value="{{ $kode }}" readonly
                       style="background: #f5f5f5; color: #999; cursor: not-allowed;">
            </div>

            <div style="border-top: 2px dashed var(--pink-200); margin: 16px 0;"></div>
            <p style="font-size: .82rem; font-weight: 600; color: var(--pink-600); margin-bottom: 14px;">
                <i class="fas fa-user"></i> Data Pembeli
            </p>

            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Pembeli</label>
                <input type="text" name="nama_pembeli" class="form-control" placeholder="Nama lengkap pembeli..." required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Telepon</label>
                    <input type="text" name="telepon_pembeli" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-coins"></i> Total Harga (Rp)</label>
                    <input type="number" name="total_harga" class="form-control" placeholder="0" required min="0" id="totalHarga">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat Pembeli</label>
                <textarea name="alamat_pembeli" class="form-control" placeholder="Alamat pengiriman..."></textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-info-circle"></i> Status</label>
                <select name="status" class="form-control">
                    <option value="pending">⏳ Pending</option>
                    <option value="proses">🔄 Proses</option>
                    <option value="selesai">✅ Selesai</option>
                    <option value="batal">❌ Batal</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Simpan Transaksi
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
