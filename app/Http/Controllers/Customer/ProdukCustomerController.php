<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukCustomerController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategoriProduk')
            ->where('aktif', true)
            ->latest()
            ->paginate(12);

        return view('customer.produk.index', compact('produk'));
    }

    public function show($id)
    {
        $produk = Produk::with(['kategoriProduk', 'komposisiProduk.itemStok'])
            ->where('aktif', true)
            ->findOrFail($id);

        // Ambil produk terkait (kategori yang sama)
        $relatedProducts = Produk::where('kategori_produk_id', $produk->kategori_produk_id)
            ->where('id', '!=', $produk->id)
            ->where('aktif', true)
            ->limit(4)
            ->get();

        return view('customer.produk.show', compact('produk', 'relatedProducts'));
    }
}