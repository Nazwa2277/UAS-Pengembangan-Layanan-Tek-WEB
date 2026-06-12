@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Tambah <span>Kategori</span></h2>
    <a href="{{ route('kategori.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Form Tambah Kategori</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Lipstick, Foundation..." required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="deskripsi" class="form-control" placeholder="Deskripsi kategori..."></textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Simpan Kategori
                </button>
                <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
