<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $kategoriProduk = KategoriProduk::latest()->paginate(10);

        return view('admin.kategori_produk.index', compact('kategoriProduk'));
    }

    public function create()
    {
        return view('admin.kategori_produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_produk,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nama_kategori']);

        KategoriProduk::create($validated);

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function show(KategoriProduk $kategori_produk)
    {
        return view('admin.kategori_produk.show', compact('kategori_produk'));
    }

   public function edit($id)
{
    $kategoriProduk = KategoriProduk::findOrFail($id);

    return view('admin.kategori_produk.edit', compact('kategoriProduk'));
}

    public function update(Request $request, KategoriProduk $kategori_produk)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_produk,nama_kategori,' . $kategori_produk->id,
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nama_kategori']);

        $kategori_produk->update($validated);

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil diupdate.');
    }

    public function destroy(KategoriProduk $kategori_produk)
    {
        $kategori_produk->delete();

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil dihapus.');
    }
}