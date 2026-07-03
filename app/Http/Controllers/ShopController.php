<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategoriId = $request->query('kategori');

        $query = Produk::query();

        if ($search) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $products = $query->get();
        $categories = Kategori::all();
        $title = 'Koleksi Kecantikan';
        return view('shop.index', compact('products', 'categories', 'title'));
    }

    public function show($id)
    {
        $product = Produk::findOrFail($id);
        $title = $product->nama_produk;
        return view('shop.show', compact('product', 'title'));
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $title = 'Keranjang Belanja';
        return view('shop.cart', compact('cart', 'title'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->nama_produk,
                "quantity" => 1,
                "price" => $product->harga,
                "image" => $product->gambar
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            $action = $request->input('action');
            if ($action === 'increase') {
                // Optionally check stock
                $produk = Produk::find($id);
                if ($produk && $cart[$id]['quantity'] < $produk->stok) {
                    $cart[$id]['quantity']++;
                } else {
                    return redirect()->back()->with('error', 'Stok tidak mencukupi!');
                }
            } elseif ($action === 'decrease') {
                $cart[$id]['quantity']--;
                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang Anda kosong!');
        }
        $title = 'Checkout';
        return view('shop.checkout', compact('cart', 'title'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:150',
            'telepon_pembeli' => 'required|string|max:20',
            'alamat_pembeli' => 'required|string',
        ]);

        $cart = session()->get('cart');
        if(empty($cart)) return redirect()->route('shop.index');

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . strtoupper(substr(uniqid(), 7)),
                'nama_pembeli' => $request->nama_pembeli,
                'telepon_pembeli' => $request->telepon_pembeli,
                'alamat_pembeli' => $request->alamat_pembeli,
                'total_harga' => $total,
                'status' => 'pending'
            ]);

            foreach($cart as $id => $details) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $id,
                    'jumlah' => $details['quantity'],
                    'harga_satuan' => $details['price'],
                    'subtotal' => $details['price'] * $details['quantity']
                ]);

                // Update stock
                $produk = Produk::find($id);
                if ($produk) {
                    $produk->stok -= $details['quantity'];
                    $produk->save();
                }
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('checkout.success', $transaksi->id);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $title = 'Pesanan Berhasil';
        return view('shop.success', compact('transaksi', 'title'));
    }
}
