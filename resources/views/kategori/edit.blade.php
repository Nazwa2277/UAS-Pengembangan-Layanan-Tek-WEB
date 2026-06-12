@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Edit <span>Kategori</span></h2>
    <a href="{{ route('kategori.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Form Edit Kategori</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('kategori.update', $kategori->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control"
                       value="{{ $kategori->nama_kategori }}" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $kategori->deskripsi }}</textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Update Kategori
                </button>
                <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
