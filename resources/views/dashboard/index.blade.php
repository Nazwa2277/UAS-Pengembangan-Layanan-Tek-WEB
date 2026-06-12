@extends('layouts.main')

@section('content')
<!-- STATS GRID -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon pink"><i class="fas fa-tags"></i></div>
        <div class="stat-info">
            <h4>{{ $totalKategori }}</h4>
            <p>Total Kategori</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon rose"><i class="fas fa-box-open"></i></div>
        <div class="stat-info">
            <h4>{{ $totalProduk }}</h4>
            <p>Total Produk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon mauve"><i class="fas fa-truck"></i></div>
        <div class="stat-info">
            <h4>{{ $totalSupplier }}</h4>
            <p>Total Supplier</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon peach"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <h4>{{ $totalTransaksi }}</h4>
            <p>Total Transaksi</p>
        </div>
    </div>
</div>

<!-- REVENUE CARDS -->
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 28px;">
    <div class="stat-card" style="border: 2px solid var(--pink-200);">
        <div class="stat-icon pink"><i class="fas fa-coins"></i></div>
        <div class="stat-info">
            <h4 style="font-size: 1.15rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
            <p>Total Pendapatan (Selesai)</p>
        </div>
    </div>
    <div class="stat-card" style="border: 2px solid var(--pink-200);">
        <div class="stat-icon rose"><i class="fas fa-warehouse"></i></div>
        <div class="stat-info">
            <h4 style="font-size: 1.15rem;">Rp {{ number_format($nilaiProduk, 0, ',', '.') }}</h4>
            <p>Nilai Stok Produk</p>
        </div>
    </div>
</div>

<!-- TABLES ROW -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">

    <!-- Produk Terbaru -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-box-open"></i> Produk Terbaru</h3>
            <a href="{{ route('produk.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkTerbaru as $p)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: var(--dark)">{{ $p->nama_produk }}</div>
                                <div style="font-size: 0.75rem; color: #aaa">{{ $p->kategori->nama_kategori ?? '-' }}</div>
                            </td>
                            <td style="color: var(--pink-600); font-weight: 600;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td><span class="badge badge-pink">{{ $p->stok }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="fas fa-box-open"></i>
                                    <p>Belum ada produk</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-receipt"></i> Transaksi Terbaru</h3>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pembeli</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiTerbaru as $t)
                        @php
                            $badgeClass = match($t->status) {
                                'selesai' => 'badge-success',
                                'proses'  => 'badge-info',
                                'batal'   => 'badge-danger',
                                default   => 'badge-warning',
                            };
                        @endphp
                        <tr>
                            <td style="font-weight: 600; color: var(--pink-600)">{{ $t->kode_transaksi }}</td>
                            <td>{{ $t->nama_pembeli }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ ucfirst($t->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="fas fa-receipt"></i>
                                    <p>Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
