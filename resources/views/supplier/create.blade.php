@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Tambah <span>Supplier</span></h2>
    <a href="{{ route('supplier.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 650px;">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Form Tambah Supplier</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('supplier.store') }}">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-building"></i> Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" placeholder="Nama perusahaan supplier..." required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Telepon</label>
                    <input type="text" name="telepon" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@supplier.com">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Alamat lengkap supplier..."></textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Simpan Supplier
                </button>
                <a href="{{ route('supplier.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
