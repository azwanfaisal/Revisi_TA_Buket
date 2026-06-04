<?php

namespace App\Http\Controllers;

use App\Models\ItemStok;
use Illuminate\Http\Request;

class ItemStokController extends Controller
{
    public function index()
    {
        $itemStok = ItemStok::latest()->paginate(10);

        return view('admin.item_stok.index', compact('itemStok'));
    }

    public function create()
    {
        return view('admin.item_stok.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'aktif' => 'required|boolean',
        ]);

        ItemStok::create($validated);

        return redirect()
            ->route('admin.item-stok.index')
            ->with('success', 'Item stok berhasil ditambahkan.');
    }

    public function edit(ItemStok $itemStok)
    {
        return view('admin.item_stok.edit', compact('itemStok'));
    }

    public function update(Request $request, ItemStok $itemStok)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'aktif' => 'required|boolean',
        ]);

        $itemStok->update($validated);

        return redirect()
            ->route('admin.item-stok.index')
            ->with('success', 'Item stok berhasil diperbarui.');
    }

    public function destroy(ItemStok $itemStok)
    {
        $itemStok->delete();

        return redirect()
            ->route('admin.item-stok.index')
            ->with('success', 'Item stok berhasil dihapus.');
    }
}