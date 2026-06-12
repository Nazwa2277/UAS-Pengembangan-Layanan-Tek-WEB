<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        $totalSupplier = Supplier::count();
        $totalTransaksi = Transaksi::count();

        $totalPendapatan = Transaksi::where('status', 'selesai')->sum('total_harga');
        $nilaiProduk = Produk::selectRaw('SUM(harga * stok) as total')->value('total') ?? 0;

        $produkTerbaru = Produk::with('kategori')->orderBy('id', 'desc')->take(5)->get();
        $transaksiTerbaru = Transaksi::orderBy('id', 'desc')->take(5)->get();

        return view('dashboard.index', compact(
            'totalKategori',
            'totalProduk',
            'totalSupplier',
            'totalTransaksi',
            'totalPendapatan',
            'nilaiProduk',
            'produkTerbaru',
            'transaksiTerbaru'
        ))->with('title', 'Dashboard');
    }
}
