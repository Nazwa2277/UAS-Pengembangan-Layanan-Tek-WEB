@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Edit <span>Produk</span></h2>
    <a href="{{ route('produk.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 750px;">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Form Edit Produk</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('produk.update', $produk->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-spa"></i> Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="{{ $produk->nama_produk }}" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $produk->deskripsi }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ $produk->harga }}" required min="0">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-warehouse"></i> Stok</label>
                    <input type="number" name="stok" class="form-control"
                           value="{{ $produk->stok }}" required min="0">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-truck"></i> Supplier</label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ $produk->supplier_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Update Produk
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
