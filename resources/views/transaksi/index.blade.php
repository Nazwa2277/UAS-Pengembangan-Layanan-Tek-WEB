@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Manajemen <span>Transaksi</span></h2>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('transaksi.laporan') }}" class="btn btn-outline">
            <i class="fas fa-file-alt"></i> Laporan
        </a>
        <a href="{{ route('transaksi.create') }}" class="btn btn-pink">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-receipt"></i> Daftar Transaksi</h3>
        <span class="badge badge-pink">{{ count($transaksis) }} transaksi</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Pembeli</th>
                    <th>Telepon</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $i => $t)
                @php
                    $badgeClass = match($t->status) {
                        'selesai' => 'badge-success',
                        'proses'  => 'badge-info',
                        'batal'   => 'badge-danger',
                        default   => 'badge-warning',
                    };
                    $statusIcon = match($t->status) {
                        'selesai' => 'fa-check-circle',
                        'proses'  => 'fa-spinner',
                        'batal'   => 'fa-times-circle',
                        default   => 'fa-clock',
                    };
                @endphp
                <tr>
                    <td style="color: #bbb; font-weight: 600">{{ $i + 1 }}</td>
                    <td>
                        <span style="font-weight: 700; color: var(--pink-600); font-family: monospace; font-size: .9rem;">
                            {{ $t->kode_transaksi }}
                        </span>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--dark)">{{ $t->nama_pembeli }}</div>
                        <div style="font-size: 0.74rem; color: #aaa; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $t->alamat_pembeli }}
                        </div>
                    </td>
                    <td style="color: #555">{{ $t->telepon_pembeli ?? '-' }}</td>
                    <td style="font-weight: 700; color: var(--pink-700);">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="badge {{ $badgeClass }}">
                            <i class="fas {{ $statusIcon }}"></i>
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td style="color: #aaa; font-size: .8rem;">{{ $t->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                            <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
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
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <p>Belum ada transaksi. <a href="{{ route('transaksi.create') }}" style="color: var(--pink-500)">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
