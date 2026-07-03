@extends('layouts.main')

@section('content')
<div class="page-header">
    <h2>Laporan <span>Transaksi</span></h2>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

{{-- Filter Form --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <h3><i class="fas fa-filter"></i> Filter Laporan</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('transaksi.laporan') }}" id="filterForm">
            <div class="form-grid" style="grid-template-columns: repeat(3, 1fr); gap: 16px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label><i class="fas fa-calendar"></i> Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ $tanggal_mulai ?? '' }}">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label><i class="fas fa-calendar"></i> Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control"
                           value="{{ $tanggal_selesai ?? '' }}">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label><i class="fas fa-info-circle"></i> Status</label>
                    <select name="status" class="form-control">
                        <option value="semua" {{ ($status ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending"  {{ ($status ?? '') === 'pending'  ? 'selected' : '' }}>Pending</option>
                        <option value="proses"   {{ ($status ?? '') === 'proses'   ? 'selected' : '' }}>Proses</option>
                        <option value="selesai"  {{ ($status ?? '') === 'selesai'  ? 'selected' : '' }}>Selesai</option>
                        <option value="batal"    {{ ($status ?? '') === 'batal'    ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-top:16px;">
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
                <a href="{{ route('transaksi.laporan') }}" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Reset
                </a>
                {{-- Tombol Cetak PDF --}}
                <a href="{{ route('transaksi.pdf', array_filter(['tanggal_mulai' => $tanggal_mulai, 'tanggal_selesai' => $tanggal_selesai, 'status' => $status])) }}"
                   class="btn btn-pdf" style="margin-left:auto;">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Statistik --}}
<div style="display:grid; grid-template-columns: repeat(4,1fr); gap:14px; margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#f06292,#e91e8c);">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $totalTransaksi }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#4db6ac,#00897b);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan (Selesai)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#ffb74d,#f57c00);">
            <i class="fas fa-coins"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">Rp {{ number_format($totalNilaiTransaksi, 0, ',', '.') }}</div>
            <div class="stat-label">Total Nilai Semua</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#9575cd,#512da8);">
            <i class="fas fa-chart-bar"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $jumlahSelesai }} / {{ $jumlahProses }} / {{ $jumlahPending }}</div>
            <div class="stat-label">Selesai / Proses / Pending</div>
        </div>
    </div>
</div>

{{-- Tabel --}}
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-table"></i> Data Transaksi</h3>
        <span class="badge badge-pink">{{ $totalTransaksi }} transaksi</span>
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
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $i => $t)
                <tr>
                    <td style="color:#bbb; font-weight:600;">{{ $i + 1 }}</td>
                    <td><strong>{{ $t->kode_transaksi }}</strong></td>
                    <td>{{ $t->nama_pembeli }}</td>
                    <td style="color:#888;">{{ $t->telepon_pembeli ?? '-' }}</td>
                    <td style="color:var(--pink-600); font-weight:700;">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                    <td>
                        @php
                            $badgeMap = ['selesai'=>'badge-success','proses'=>'badge-info','pending'=>'badge-warning','batal'=>'badge-danger'];
                            $badgeClass = $badgeMap[$t->status] ?? 'badge-pink';
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($t->status) }}</span>
                    </td>
                    <td style="color:#888;">{{ $t->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <p>Tidak ada data transaksi untuk filter ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<style>
.btn-pdf {
    background: linear-gradient(135deg, #e53935, #c62828);
    color: #fff;
    padding: 9px 18px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    font-size: 0.88rem;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.2s;
}
.btn-pdf:hover { opacity: 0.88; color: #fff; }

.stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 8px rgba(233,30,140,0.07);
    border: 1px solid #fce4ec;
}
.stat-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 18px;
    flex-shrink: 0;
}
.stat-value { font-size: 1.1rem; font-weight: 700; color: var(--dark); }
.stat-label { font-size: 0.75rem; color: #aaa; margin-top: 2px; }
</style>
@endpush
@endsection
