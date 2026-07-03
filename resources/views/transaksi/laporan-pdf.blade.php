<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            background: #fff;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #e91e8c, #f06292);
            color: #fff;
            padding: 18px 24px;
            margin-bottom: 18px;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .brand { font-size: 22px; font-weight: 700; letter-spacing: 1px; }
        .brand span { font-size: 12px; font-weight: 400; display: block; opacity: 0.85; margin-top: 2px; }
        .report-title { text-align: right; }
        .report-title h2 { font-size: 16px; font-weight: 700; }
        .report-title p { font-size: 10px; opacity: 0.85; margin-top: 4px; }

        /* Filter info */
        .filter-info {
            background: #fce4ec;
            border-left: 4px solid #e91e8c;
            padding: 8px 14px;
            margin-bottom: 16px;
            font-size: 10px;
            color: #555;
        }
        .filter-info span { font-weight: 600; color: #e91e8c; }

        /* Stats */
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 6px;
        }
        .stat-box {
            display: table-cell;
            background: #fff;
            border: 1px solid #f8bbd0;
            border-radius: 6px;
            padding: 10px 14px;
            text-align: center;
            width: 25%;
        }
        .stat-box .stat-label { font-size: 9px; color: #999; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-box .stat-value { font-size: 16px; font-weight: 700; color: #e91e8c; margin: 3px 0; }
        .stat-box .stat-sub { font-size: 9px; color: #777; }

        /* Status badges */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 600;
        }
        .badge-selesai  { background: #e8f5e9; color: #2e7d32; }
        .badge-proses   { background: #e3f2fd; color: #1565c0; }
        .badge-pending  { background: #fff8e1; color: #f57f17; }
        .badge-batal    { background: #fce4ec; color: #b71c1c; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        thead tr {
            background: #e91e8c;
            color: #fff;
        }
        thead th {
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
        }
        tbody tr:nth-child(even) { background: #fce4ec22; }
        tbody tr:nth-child(odd)  { background: #fff; }
        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #f8bbd0;
            font-size: 10px;
            vertical-align: top;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Total row */
        tfoot tr {
            background: #fce4ec;
            font-weight: 700;
        }
        tfoot td {
            padding: 8px 10px;
            font-size: 10px;
            border-top: 2px solid #e91e8c;
        }

        /* Footer */
        .footer {
            border-top: 1px solid #f8bbd0;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #aaa;
        }

        /* Status summary */
        .status-row {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 6px;
        }
        .status-cell {
            display: table-cell;
            text-align: center;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <div class="brand">
                ✿ GlowUp Beauty
                <span>Sistem Manajemen Toko Kecantikan</span>
            </div>
            <div class="report-title">
                <h2>LAPORAN TRANSAKSI</h2>
                <p>Dicetak: {{ now()->format('d F Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>

    {{-- Filter Info --}}
    <div class="filter-info">
        Periode:
        <span>{{ $tanggal_mulai ? \Carbon\Carbon::parse($tanggal_mulai)->format('d F Y') : 'Semua' }}</span>
        @if($tanggal_selesai)
            s/d <span>{{ \Carbon\Carbon::parse($tanggal_selesai)->format('d F Y') }}</span>
        @endif
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Status: <span>{{ $status && $status !== 'semua' ? ucfirst($status) : 'Semua Status' }}</span>
    </div>

    {{-- Stats --}}
    <table class="stats">
        <tr>
            <td class="stat-box">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTransaksi }}</div>
                <div class="stat-sub">transaksi</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Total Nilai</div>
                <div class="stat-value">Rp {{ number_format($totalNilaiTransaksi, 0, ',', '.') }}</div>
                <div class="stat-sub">semua status</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Pendapatan Selesai</div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <div class="stat-sub">status selesai</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Selesai / Proses / Pending / Batal</div>
                <div class="stat-value" style="font-size:13px;">{{ $jumlahSelesai }} / {{ $jumlahProses }} / {{ $jumlahPending }} / {{ $jumlahBatal }}</div>
                <div class="stat-sub">per status</div>
            </td>
        </tr>
    </table>

    {{-- Tabel Transaksi --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Transaksi</th>
                <th>Nama Pembeli</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th class="text-right">Total Harga</th>
                <th class="text-center">Status</th>
                <th class="text-center">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $t->kode_transaksi }}</strong></td>
                <td>{{ $t->nama_pembeli }}</td>
                <td>{{ $t->telepon_pembeli ?? '-' }}</td>
                <td>{{ $t->alamat_pembeli ? \Illuminate\Support\Str::limit($t->alamat_pembeli, 40) : '-' }}</td>
                <td class="text-right"><strong>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                <td class="text-center">
                    <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                </td>
                <td class="text-center">{{ $t->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:20px; color:#aaa;">
                    Tidak ada data transaksi
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">TOTAL NILAI TRANSAKSI</td>
                <td class="text-right" style="color:#e91e8c;">
                    Rp {{ number_format($totalNilaiTransaksi, 0, ',', '.') }}
                </td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <span>GlowUp Beauty &mdash; Sistem Manajemen Toko Kecantikan</span>
        <span>Laporan ini digenerate secara otomatis oleh sistem</span>
        <span>{{ now()->format('d/m/Y H:i') }}</span>
    </div>

</body>
</html>
