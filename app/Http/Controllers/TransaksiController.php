<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::orderBy('id', 'desc')->get();
        return view('transaksi.index', compact('transaksis'))->with('title', 'Manajemen Transaksi');
    }

    public function create()
    {
        $kode = $this->generateKodeTransaksi();
        return view('transaksi.create', compact('kode'))->with('title', 'Tambah Transaksi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|string|max:50|unique:transaksi,kode_transaksi',
            'nama_pembeli' => 'required|string|max:150',
            'telepon_pembeli' => 'nullable|string|max:20',
            'alamat_pembeli' => 'nullable|string',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|in:pending,proses,selesai,batal',
        ]);

        Transaksi::create($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('transaksi.edit', compact('transaksi'))->with('title', 'Edit Transaksi');
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:150',
            'telepon_pembeli' => 'nullable|string|max:20',
            'alamat_pembeli' => 'nullable|string',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|in:pending,proses,selesai,batal',
        ]);

        $transaksi->update($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function laporan(Request $request)
    {
        $tanggal_mulai = $request->input('tanggal_mulai');
        $tanggal_selesai = $request->input('tanggal_selesai');
        $status = $request->input('status');

        $query = Transaksi::query();

        if ($tanggal_mulai) {
            $query->whereDate('created_at', '>=', $tanggal_mulai);
        }
        if ($tanggal_selesai) {
            $query->whereDate('created_at', '<=', $tanggal_selesai);
        }
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->get();

        // Calculate statistics
        $totalTransaksi = $transaksis->count();
        $totalNilaiTransaksi = $transaksis->sum('total_harga');
        $totalPendapatan = $transaksis->where('status', 'selesai')->sum('total_harga');
        
        $jumlahSelesai = $transaksis->where('status', 'selesai')->count();
        $jumlahProses = $transaksis->where('status', 'proses')->count();
        $jumlahPending = $transaksis->where('status', 'pending')->count();
        $jumlahBatal = $transaksis->where('status', 'batal')->count();

        return view('transaksi.laporan', compact(
            'transaksis',
            'tanggal_mulai',
            'tanggal_selesai',
            'status',
            'totalTransaksi',
            'totalNilaiTransaksi',
            'totalPendapatan',
            'jumlahSelesai',
            'jumlahProses',
            'jumlahPending',
            'jumlahBatal'
        ))->with('title', 'Laporan Transaksi');
    }

    public function cetakPdf(Request $request)
    {
        $tanggal_mulai   = $request->input('tanggal_mulai');
        $tanggal_selesai = $request->input('tanggal_selesai');
        $status          = $request->input('status');

        $query = Transaksi::query();

        if ($tanggal_mulai) {
            $query->whereDate('created_at', '>=', $tanggal_mulai);
        }
        if ($tanggal_selesai) {
            $query->whereDate('created_at', '<=', $tanggal_selesai);
        }
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        $transaksis          = $query->orderBy('created_at', 'desc')->get();
        $totalTransaksi      = $transaksis->count();
        $totalNilaiTransaksi = $transaksis->sum('total_harga');
        $totalPendapatan     = $transaksis->where('status', 'selesai')->sum('total_harga');
        $jumlahSelesai       = $transaksis->where('status', 'selesai')->count();
        $jumlahProses        = $transaksis->where('status', 'proses')->count();
        $jumlahPending       = $transaksis->where('status', 'pending')->count();
        $jumlahBatal         = $transaksis->where('status', 'batal')->count();

        return view('transaksi.laporan-print', compact(
            'transaksis',
            'tanggal_mulai',
            'tanggal_selesai',
            'status',
            'totalTransaksi',
            'totalNilaiTransaksi',
            'totalPendapatan',
            'jumlahSelesai',
            'jumlahProses',
            'jumlahPending',
            'jumlahBatal'
        ));
    }

    private function generateKodeTransaksi()
    {
        $last = Transaksi::orderBy('id', 'desc')->first();
        if (!$last) {
            return 'TRX-001';
        }
        $num = (int) substr($last->kode_transaksi, 4);
        return 'TRX-' . sprintf('%03d', $num + 1);
    }
}
