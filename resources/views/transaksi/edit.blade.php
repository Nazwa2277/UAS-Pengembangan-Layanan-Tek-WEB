@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Edit <span>Transaksi</span></h2>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Form Edit Transaksi</h3>
        <span class="badge badge-pink">{{ $transaksi->kode_transaksi }}</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('transaksi.update', $transaksi->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Pembeli</label>
                <input type="text" name="nama_pembeli" class="form-control"
                       value="{{ $transaksi->nama_pembeli }}" required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Telepon</label>
                    <input type="text" name="telepon_pembeli" class="form-control"
                           value="{{ $transaksi->telepon_pembeli }}">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-coins"></i> Total Harga (Rp)</label>
                    <input type="number" name="total_harga" class="form-control"
                           value="{{ $transaksi->total_harga }}" required min="0">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat Pembeli</label>
                <textarea name="alamat_pembeli" class="form-control">{{ $transaksi->alamat_pembeli }}</textarea>
            </div>
            <div class="form-group">
                <label><i class="fas fa-info-circle"></i> Status</label>
                <select name="status" class="form-control">
                    <option value="pending" {{ $transaksi->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="proses"  {{ $transaksi->status === 'proses'  ? 'selected' : '' }}>🔄 Proses</option>
                    <option value="selesai" {{ $transaksi->status === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    <option value="batal"   {{ $transaksi->status === 'batal'   ? 'selected' : '' }}>❌ Batal</option>
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Update Transaksi
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
