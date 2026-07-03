@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Tambah <span>Produk</span></h2>
    <a href="{{ route('produk.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 750px;">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Form Tambah Produk</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-spa"></i> Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Nama produk makeup..." value="{{ old('nama_produk') }}" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="deskripsi" class="form-control" placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="85000" value="{{ old('harga') }}" required min="0">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-warehouse"></i> Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="0" value="{{ old('stok') }}" required min="0">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-truck"></i> Supplier</label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-image"></i> Foto Produk</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp" onchange="previewGambar(this)">
                <small style="color:#bbb;">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                <div id="preview-wrap" style="display:none; margin-top:10px;">
                    <img id="preview-img" src="" alt="Preview" style="max-width:180px; max-height:180px; border-radius:12px; border:2px solid var(--pink-200); object-fit:cover;">
                </div>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Simpan Produk
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewGambar(input) {
    const wrap = document.getElementById('preview-wrap');
    const img = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            wrap.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        wrap.style.display = 'none';
    }
}
</script>
@endpush
@endsection
