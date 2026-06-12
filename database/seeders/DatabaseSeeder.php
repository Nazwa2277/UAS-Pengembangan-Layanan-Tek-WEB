<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin / Test User
        User::updateOrCreate(
            ['email' => 'admin@glowup.com'],
            [
                'name' => 'Admin GlowUp',
                'email_verified_at' => now(),
                'password' => bcrypt('admin123'),
            ]
        );

        // Kategori
        $kategori1 = Kategori::create(['nama_kategori' => 'Lipstick', 'deskripsi' => 'Pewarna bibir berbagai warna cantik']);
        $kategori2 = Kategori::create(['nama_kategori' => 'Foundation', 'deskripsi' => 'Alas bedak untuk kulit sempurna']);
        $kategori3 = Kategori::create(['nama_kategori' => 'Eyeshadow', 'deskripsi' => 'Warna mata yang memukau']);
        $kategori4 = Kategori::create(['nama_kategori' => 'Blush On', 'deskripsi' => 'Perona pipi untuk tampilan segar']);
        $kategori5 = Kategori::create(['nama_kategori' => 'Skincare', 'deskripsi' => 'Perawatan kulit wajah']);

        // Supplier
        $supplier1 = Supplier::create(['nama_supplier' => 'PT Beauty Indonesia', 'alamat' => 'Jl. Sudirman No. 10, Jakarta', 'telepon' => '0212345678', 'email' => 'beauty@indonesia.com']);
        $supplier2 = Supplier::create(['nama_supplier' => 'CV Kosmetik Cantik', 'alamat' => 'Jl. Gatot Subroto No. 5, Bandung', 'telepon' => '0227654321', 'email' => 'cantik@kosmetik.com']);
        $supplier3 = Supplier::create(['nama_supplier' => 'UD Glam Shop', 'alamat' => 'Jl. Pemuda No. 22, Surabaya', 'telepon' => '0318765432', 'email' => 'glam@shop.com']);

        // Produk
        $produk1 = Produk::create(['nama_produk' => 'Lipstick Matte Rose', 'deskripsi' => 'Lipstick matte tahan lama warna rose gold', 'harga' => 85000, 'stok' => 50, 'kategori_id' => $kategori1->id, 'supplier_id' => $supplier1->id]);
        $produk2 = Produk::create(['nama_produk' => 'Lipstick Glossy Coral', 'deskripsi' => 'Lipstick glossy warna coral cerah', 'harga' => 75000, 'stok' => 30, 'kategori_id' => $kategori1->id, 'supplier_id' => $supplier2->id]);
        $produk3 = Produk::create(['nama_produk' => 'Foundation Porcelain', 'deskripsi' => 'Foundation ringan coverage tinggi shade porcelain', 'harga' => 150000, 'stok' => 25, 'kategori_id' => $kategori2->id, 'supplier_id' => $supplier1->id]);
        $produk4 = Produk::create(['nama_produk' => 'Foundation Beige Natural', 'deskripsi' => 'Foundation natural finish warna beige', 'harga' => 165000, 'stok' => 20, 'kategori_id' => $kategori2->id, 'supplier_id' => $supplier3->id]);
        $produk5 = Produk::create(['nama_produk' => 'Eyeshadow Palette Pink', 'deskripsi' => 'Palet eyeshadow 12 warna tema pink', 'harga' => 220000, 'stok' => 15, 'kategori_id' => $kategori3->id, 'supplier_id' => $supplier2->id]);
        $produk6 = Produk::create(['nama_produk' => 'Eyeshadow Glitter Gold', 'deskripsi' => 'Eyeshadow glitter gold shimmer', 'harga' => 95000, 'stok' => 40, 'kategori_id' => $kategori3->id, 'supplier_id' => $supplier1->id]);
        $produk7 = Produk::create(['nama_produk' => 'Blush On Peach', 'deskripsi' => 'Blush on warna peach lembut', 'harga' => 80000, 'stok' => 35, 'kategori_id' => $kategori4->id, 'supplier_id' => $supplier3->id]);
        $produk8 = Produk::create(['nama_produk' => 'Blush On Pink Berry', 'deskripsi' => 'Blush on warna pink berry', 'harga' => 85000, 'stok' => 28, 'kategori_id' => $kategori4->id, 'supplier_id' => $supplier2->id]);
        $produk9 = Produk::create(['nama_produk' => 'Serum Vitamin C', 'deskripsi' => 'Serum brightening vitamin C 30ml', 'harga' => 180000, 'stok' => 20, 'kategori_id' => $kategori5->id, 'supplier_id' => $supplier1->id]);
        $produk10 = Produk::create(['nama_produk' => 'Moisturizer Pink Glow', 'deskripsi' => 'Pelembab harian pink glow effect', 'harga' => 145000, 'stok' => 22, 'kategori_id' => $kategori5->id, 'supplier_id' => $supplier3->id]);

        // Transaksi
        $t1 = Transaksi::create(['kode_transaksi' => 'TRX-001', 'nama_pembeli' => 'Siti Rahayu', 'telepon_pembeli' => '081234567890', 'alamat_pembeli' => 'Jl. Melati No. 5, Jakarta Selatan', 'total_harga' => 245000, 'status' => 'selesai']);
        $t2 = Transaksi::create(['kode_transaksi' => 'TRX-002', 'nama_pembeli' => 'Dewi Lestari', 'telepon_pembeli' => '082345678901', 'alamat_pembeli' => 'Jl. Anggrek No. 12, Bandung', 'total_harga' => 380000, 'status' => 'proses']);
        $t3 = Transaksi::create(['kode_transaksi' => 'TRX-003', 'nama_pembeli' => 'Aulia Putri', 'telepon_pembeli' => '083456789012', 'alamat_pembeli' => 'Jl. Mawar No. 8, Surabaya', 'total_harga' => 165000, 'status' => 'pending']);

        // Detail Transaksi
        DetailTransaksi::create(['transaksi_id' => $t1->id, 'produk_id' => $produk1->id, 'jumlah' => 1, 'harga_satuan' => 85000, 'subtotal' => 85000]);
        DetailTransaksi::create(['transaksi_id' => $t1->id, 'produk_id' => $produk7->id, 'jumlah' => 1, 'harga_satuan' => 80000, 'subtotal' => 80000]);
        DetailTransaksi::create(['transaksi_id' => $t1->id, 'produk_id' => $produk9->id, 'jumlah' => 1, 'harga_satuan' => 180000, 'subtotal' => 180000]);
        DetailTransaksi::create(['transaksi_id' => $t2->id, 'produk_id' => $produk5->id, 'jumlah' => 1, 'harga_satuan' => 220000, 'subtotal' => 220000]);
        DetailTransaksi::create(['transaksi_id' => $t2->id, 'produk_id' => $produk4->id, 'jumlah' => 1, 'harga_satuan' => 165000, 'subtotal' => 165000]);
        DetailTransaksi::create(['transaksi_id' => $t3->id, 'produk_id' => $produk3->id, 'jumlah' => 1, 'harga_satuan' => 165000, 'subtotal' => 165000]);
    }
}
