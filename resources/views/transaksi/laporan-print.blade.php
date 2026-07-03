<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - GlowUp Beauty</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            background: #f5f5f5;
        }

        .page {
            width: 270mm;
            min-height: 190mm;
            margin: 20px auto;
            background: #fff;
            padding: 20mm 18mm;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 14px;
            border-bottom: 3px solid #e91e8c;
            margin-bottom: 14px;
        }
        .brand-name {
            font-size: 22px;
            font-weight: 800;
            color: #e91e8c;
            letter-spacing: 1px;
        }
        .brand-sub {
            font-size: 10px;
            color: #888;
            margin-top: 2px;
        }
        .report-meta { text-align: right; }
        .report-meta h2 {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .report-meta p { font-size: 10px; color: #888; margin-top: 3px; }

        /* Filter bar */
        .filter-bar {
            background: #fce4ec;
            border-left: 4px solid #e91e8c;
            padding: 7px 12px;
            margin-bottom: 14px;
            font-size: 10px;
            color: #555;
            border-radius: 0 6px 6px 0;
        }
        .filter-bar strong { color: #e91e8c; }

        /* Stats grid */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }
        .stat-box {
            border: 1px solid #f8bbd0;
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }
        .stat-box .lbl { font-size: 9px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .stat-box .val { font-size: 15px; font-weight: 700; color: #e91e8c; }
        .stat-box .sub { font-size: 9px; color: #999; margin-top: 2px; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        thead th {
            background: #e91e8c;
            color: #fff;
            padding: 8px 10px;
            font-size: 10px;
            font-weight: 700;
            text-align: left;
        }
        tbody tr:nth-child(even) { background: #fff5f8; }
        tbody td {
            padding: 7px 10px;
            font-size: 10px;
            border-bottom: 1px solid #fce4ec;
            vertical-align: middle;
        }
        tfoot td {
            padding: 8px 10px;
            font-size: 10px;
            font-weight: 700;
            background: #fce4ec;
            border-top: 2px solid #e91e8c;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
        }
        .badge-selesai { background: #e8f5e9; color: #2e7d32; }
        .badge-proses  { background: #e3f2fd; color: #1565c0; }
        .badge-pending { background: #fff8e1; color: #f57f17; }
        .badge-batal   { background: #fce4ec; color: #b71c1c; }

        /* Footer */
        .footer {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #bbb;
            padding-top: 10px;
            border-top: 1px solid #f8bbd0;
        }

        /* Print button - hidden when printing */
        .print-actions {
            text-align: center;
            padding: 16px 0 8px;
        }
        .btn-print {
            background: #e91e8c;
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 10px;
        }
        .btn-back {
            background: #fff;
            color: #e91e8c;
            border: 2px solid #e91e8c;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            body { background: #fff; }
            .page { margin: 0; padding: 12mm 14mm; box-shadow: none; width: 100%; }
            .print-actions { display: none !important; }
            @page { size: A4 landscape; margin: 10mm; }
        }
    </style>
</head>
<body>

<div class="print-actions">
    <button class="btn-print" onclick="window.print()">
        🖨️ Cetak / Simpan PDF
    </button>
    <a class="btn-back" href="javascript:history.back()">← Kembali</a>
</div>

<div class="page">

    {{-- Header --}}
    <div class="header">
        <div>
            <div class="brand-name">✿ GlowUp Beauty</div>
            <div class="brand-sub">Sistem Manajemen Toko Kecantikan</div>
        </div>
        <div class="report-meta">
            <h2>Laporan Transaksi</h2>
            <p>Dicetak: {{ now()->format('d F Y, H:i') }} WIB</p>
        </div>
    </div>

    {{-- Filter Info --}}
    <div class="filter-bar">
        Periode:
        <strong>{{ $tanggal_mulai ? \Carbon\Carbon::parse($tanggal_mulai)->format('d F Y') : 'Semua tanggal' }}</strong>
        @if($tanggal_selesai)
            s/d <strong>{{ \Carbon\Carbon::parse($tanggal_selesai)->format('d F Y') }}</strong>
        @endif
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Status: <strong>{{ ($status && $status !== 'semua') ? ucfirst($status) : 'Semua Status' }}</strong>
    </div>

    {{-- Statistik --}}
    <div class="stats">
        <div class="stat-box">
            <div class="lbl">Total Transaksi</div>
            <div class="val">{{ $totalTransaksi }}</div>
            <div class="sub">transaksi</div>
        </div>
        <div class="stat-box">
            <div class="lbl">Total Nilai</div>
            <div class="val" style="font-size:12px;">Rp {{ number_format($totalNilaiTransaksi, 0, ',', '.') }}</div>
            <div class="sub">semua status</div>
        </div>
        <div class="stat-box">
            <div class="lbl">Pendapatan Selesai</div>
            <div class="val" style="font-size:12px;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="sub">status selesai</div>
        </div>
        <div class="stat-box">
            <div class="lbl">Per Status</div>
            <div class="val" style="font-size:12px;">{{ $jumlahSelesai }} / {{ $jumlahProses }} / {{ $jumlahPending }} / {{ $jumlahBatal }}</div>
            <div class="sub">Selesai / Proses / Pending / Batal</div>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <table>
        <thead>
            <tr>
                <th style="width:30px">#</th>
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
                <td class="text-center">{{ $i + 1 }}</td>
                <td><strong>{{ $t->kode_transaksi }}</strong></td>
                <td>{{ $t->nama_pembeli }}</td>
                <td>{{ $t->telepon_pembeli ?? '-' }}</td>
                <td>{{ $t->alamat_pembeli ? \Illuminate\Support\Str::limit($t->alamat_pembeli, 45) : '-' }}</td>
                <td class="text-right"><strong>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                <td class="text-center">
                    <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                </td>
                <td class="text-center">{{ $t->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:20px; color:#bbb;">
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
        <span>GlowUp Beauty &mdash; Laporan Transaksi</span>
        <span>Total {{ $totalTransaksi }} transaksi</span>
        <span>{{ now()->format('d/m/Y H:i') }}</span>
    </div>

</div>

<script>
    // Auto-trigger print dialog saat halaman dibuka
    window.onload = function() {
        // Beri sedikit delay agar halaman render sempurna dulu
        setTimeout(function() {
            window.print();
        }, 500);
    };
</script>

</body>
</html>
