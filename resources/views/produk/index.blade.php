@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Manajemen <span>Produk</span></h2>
    <a href="{{ route('produk.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-box-open"></i> Daftar Produk Makeup</h3>
        <span class="badge badge-pink">{{ count($produks) }} produk</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $i => $p)
                <tr>
                    <td style="color: #bbb; font-weight: 600">{{ $i + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            @if ($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}"
                                     style="width:40px; height:40px; border-radius:10px; object-fit:cover; border:2px solid var(--pink-200);">
                            @else
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #ffb3c1, var(--pink-500)); display: flex; align-items: center; justify-content: center; color: #fff;">
                                    <i class="fas fa-spa"></i>
                                </div>
                            @endif
                            <div>
                                <div style="font-weight: 600; color: var(--dark)">{{ $p->nama_produk }}</div>
                                <div style="font-size: 0.73rem; color: #bbb; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($p->deskripsi, 50) }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-pink">{{ $p->kategori->nama_kategori ?? '-' }}</span></td>
                    <td style="color: #777">{{ $p->supplier->nama_supplier ?? '-' }}</td>
                    <td style="color: var(--pink-600); font-weight: 700;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $stok = (int)$p->stok;
                            $stokClass = $stok > 20 ? 'badge-success' : ($stok > 5 ? 'badge-warning' : 'badge-danger');
                        @endphp
                        <span class="badge {{ $stokClass }}">{{ $stok }}</span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>Belum ada produk. <a href="{{ route('produk.create') }}" style="color: var(--pink-500)">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
