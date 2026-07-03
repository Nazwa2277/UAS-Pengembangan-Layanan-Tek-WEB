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
        <form method="POST" action="{{ route('produk.update', $produk->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-spa"></i> Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ old('harga', $produk->harga) }}" required min="0">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-warehouse"></i> Stok</label>
                    <input type="number" name="stok" class="form-control"
                           value="{{ old('stok', $produk->stok) }}" required min="0">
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
            <div class="form-group">
                <label><i class="fas fa-image"></i> Foto Produk</label>
                @if ($produk->gambar)
                    <div style="margin-bottom: 10px;">
                        <p style="font-size:0.8rem; color:#888; margin-bottom:6px;">Foto saat ini:</p>
                        <img id="preview-img" src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                             style="max-width:180px; max-height:180px; border-radius:12px; border:2px solid var(--pink-200); object-fit:cover;">
                    </div>
                @else
                    <div id="preview-wrap" style="display:none; margin-bottom:10px;">
                        <img id="preview-img" src="" alt="Preview"
                             style="max-width:180px; max-height:180px; border-radius:12px; border:2px solid var(--pink-200); object-fit:cover;">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp" onchange="previewGambar(this)">
                <small style="color:#bbb;">Kosongkan jika tidak ingin mengganti foto. Format: JPG, PNG, WEBP. Maks 2MB.</small>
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

@push('scripts')
<script>
function previewGambar(input) {
    const img = document.getElementById('preview-img');
    const wrap = document.getElementById('preview-wrap');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            if (wrap) wrap.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
