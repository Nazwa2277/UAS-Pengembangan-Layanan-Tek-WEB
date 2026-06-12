@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Edit <span>Supplier</span></h2>
    <a href="{{ route('supplier.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 650px;">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Form Edit Supplier</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('supplier.update', $supplier->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label><i class="fas fa-building"></i> Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control"
                       value="{{ $supplier->nama_supplier }}" required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                           value="{{ $supplier->telepon }}">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ $supplier->email }}">
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                <textarea name="alamat" class="form-control">{{ $supplier->alamat }}</textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Update Supplier
                </button>
                <a href="{{ route('supplier.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
