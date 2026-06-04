<?php

namespace App\Http\Controllers;

use App\Models\KomposisiProduk;
use App\Models\Produk;
use App\Models\ItemStok;
use Illuminate\Http\Request;

class KomposisiProdukController extends Controller
{
    public function index()
    {
        $komposisiProduk = KomposisiProduk::with(['produk', 'itemStok'])
            ->latest()
            ->paginate(10);

        return view('admin.komposisi_produk.index', compact('komposisiProduk'));
    }

    public function create()
    {
        $produk = Produk::where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        $itemStok = ItemStok::where('aktif', true)
            ->orderBy('nama_item')
            ->get();

        return view('admin.komposisi_produk.create', compact('produk', 'itemStok'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'item_stok_id' => 'required|exists:item_stok,id',
            'jumlah_pakai' => 'required|integer|min:1',
        ]);

        $exists = KomposisiProduk::where('produk_id', $request->produk_id)
            ->where('item_stok_id', $request->item_stok_id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['item_stok_id' => 'Item stok ini sudah ada pada komposisi produk tersebut.']);
        }

        KomposisiProduk::create($validated);

        return redirect()
            ->route('admin.komposisi-produk.index')
            ->with('success', 'Komposisi produk berhasil ditambahkan.');
    }

    public function edit(KomposisiProduk $komposisiProduk)
    {
        $produk = Produk::where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        $itemStok = ItemStok::where('aktif', true)
            ->orderBy('nama_item')
            ->get();

        return view('admin.komposisi_produk.edit', compact('komposisiProduk', 'produk', 'itemStok'));
    }

    public function update(Request $request, KomposisiProduk $komposisiProduk)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'item_stok_id' => 'required|exists:item_stok,id',
            'jumlah_pakai' => 'required|integer|min:1',
        ]);

        $exists = KomposisiProduk::where('produk_id', $request->produk_id)
            ->where('item_stok_id', $request->item_stok_id)
            ->where('id', '!=', $komposisiProduk->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['item_stok_id' => 'Item stok ini sudah ada pada komposisi produk tersebut.']);
        }

        $komposisiProduk->update($validated);

        return redirect()
            ->route('admin.komposisi-produk.index')
            ->with('success', 'Komposisi produk berhasil diperbarui.');
    }

    public function destroy(KomposisiProduk $komposisiProduk)
    {
        $komposisiProduk->delete();

        return redirect()
            ->route('admin.komposisi-produk.index')
            ->with('success', 'Komposisi produk berhasil dihapus.');
    }
}