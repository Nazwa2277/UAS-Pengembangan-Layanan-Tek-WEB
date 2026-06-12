@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Manajemen <span>Supplier</span></h2>
    <a href="{{ route('supplier.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Tambah Supplier
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-truck"></i> Daftar Supplier</h3>
        <span class="badge badge-pink">{{ count($suppliers) }} supplier</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Supplier</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $i => $s)
                <tr>
                    <td style="color: #bbb; font-weight: 600">{{ $i + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, var(--mauve), #9a4f8c); display: flex; align-items: center; justify-content: center; color: #fff;">
                                <i class="fas fa-building"></i>
                            </div>
                            <strong>{{ $s->nama_supplier }}</strong>
                        </div>
                    </td>
                    <td style="color: #555"><i class="fas fa-phone" style="color: var(--pink-400); margin-right: 5px; font-size: .8rem;"></i>{{ $s->telepon ?? '-' }}</td>
                    <td style="color: #555"><i class="fas fa-envelope" style="color: var(--pink-400); margin-right: 5px; font-size: .8rem;"></i>{{ $s->email ?? '-' }}</td>
                    <td style="color: #777; max-width: 180px; font-size: .82rem;">{{ $s->alamat ?? '-' }}</td>
                    <td><span class="badge badge-pink">{{ $s->produk_count }} Produk</span></td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('supplier.edit', $s->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('supplier.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?')">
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
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-truck"></i>
                            <p>Belum ada supplier. <a href="{{ route('supplier.create') }}" style="color: var(--pink-500)">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
