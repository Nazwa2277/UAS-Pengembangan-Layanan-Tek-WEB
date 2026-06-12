@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Manajemen <span>Kategori</span></h2>
    <a href="{{ route('kategori.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-tags"></i> Daftar Kategori</h3>
        <span class="badge badge-pink">{{ count($kategoris) }} data</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $i => $k)
                <tr>
                    <td style="color: #bbb; font-weight: 600">{{ $i + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, var(--pink-400), var(--pink-600)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: .9rem;">
                                <i class="fas fa-tag"></i>
                            </div>
                            <strong>{{ $k->nama_kategori }}</strong>
                        </div>
                    </td>
                    <td style="color: #777; max-width: 250px;">{{ $k->deskripsi ?? '-' }}</td>
                    <td><span class="badge badge-pink">{{ $k->produk_count }} Produk</span></td>
                    <td style="color: #aaa; font-size: .8rem;">{{ $k->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-tags"></i>
                            <p>Belum ada kategori. <a href="{{ route('kategori.create') }}" style="color: var(--pink-500)">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
