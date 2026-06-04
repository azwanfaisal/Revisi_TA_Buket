<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\ItemStok;
use App\Models\KomposisiProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
  public function index()
{
    
    $produk = Produk::with('kategoriProduk')->orderBy('id', 'asc')->paginate(10);

    return view('admin.produk.index', compact('produk'));
}

    public function create()
    {
        $kategoriProduk = KategoriProduk::orderBy('nama_kategori')->get();
        $itemStok = ItemStok::where('aktif', true)->orderBy('nama_item')->get();

        return view('admin.produk.create', compact('kategoriProduk', 'itemStok'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'nama_produk' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:produk,slug',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis_produk' => 'required|in:siap_jual,custom',
            'bisa_custom' => 'required|boolean',
            'aktif' => 'required|boolean',

            'item_stok_id' => 'nullable|array',
            'item_stok_id.*' => 'nullable|exists:item_stok,id',
            'jumlah_pakai' => 'nullable|array',
            'jumlah_pakai.*' => 'nullable|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $validated['kode_produk'] = $this->generateKodeProduk();

            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($request->nama_produk);
            }

            if ($request->hasFile('foto')) {
                $validated['foto'] = $request->file('foto')->store('produk', 'public');
            }

            $produk = Produk::create($validated);

            if ($request->item_stok_id) {
                foreach ($request->item_stok_id as $index => $itemId) {
                    if ($itemId && isset($request->jumlah_pakai[$index])) {
                        KomposisiProduk::create([
                            'produk_id' => $produk->id,
                            'item_stok_id' => $itemId,
                            'jumlah_pakai' => $request->jumlah_pakai[$index],
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.produk.index')
                ->with('success', 'Produk dan komposisi berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function show(Produk $produk)
    {
        $produk->load([
            'kategoriProduk',
            'komposisiProduk.itemStok'
        ]);

        $hpp = 0;

        foreach ($produk->komposisiProduk as $komposisi) {
            $hargaBeli = $komposisi->itemStok->harga_beli ?? 0;
            $jumlahPakai = $komposisi->jumlah_pakai ?? 0;

            $hpp += $hargaBeli * $jumlahPakai;
        }

        $profit = $produk->harga - $hpp;

        $margin = $produk->harga > 0
            ? ($profit / $produk->harga) * 100
            : 0;

        return view('admin.produk.show', compact('produk', 'hpp', 'profit', 'margin'));
    }

    public function edit(Produk $produk)
    {
        $kategoriProduk = KategoriProduk::orderBy('nama_kategori')->get();
        $itemStok = ItemStok::where('aktif', true)->orderBy('nama_item')->get();

        $produk->load('komposisiProduk.itemStok');

        return view('admin.produk.edit', compact('produk', 'kategoriProduk', 'itemStok'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'nama_produk' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:produk,slug,' . $produk->id,
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis_produk' => 'required|in:siap_jual,custom',
            'bisa_custom' => 'required|boolean',
            'aktif' => 'required|boolean',

            'item_stok_id' => 'nullable|array',
            'item_stok_id.*' => 'nullable|exists:item_stok,id',
            'jumlah_pakai' => 'nullable|array',
            'jumlah_pakai.*' => 'nullable|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($request->nama_produk);
            }

            if ($request->hasFile('foto')) {
                if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                    Storage::disk('public')->delete($produk->foto);
                }

                $validated['foto'] = $request->file('foto')->store('produk', 'public');
            }

            $produk->update($validated);

            $produk->komposisiProduk()->delete();

            if ($request->item_stok_id) {
                foreach ($request->item_stok_id as $index => $itemId) {
                    if ($itemId && isset($request->jumlah_pakai[$index])) {
                        KomposisiProduk::create([
                            'produk_id' => $produk->id,
                            'item_stok_id' => $itemId,
                            'jumlah_pakai' => $request->jumlah_pakai[$index],
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.produk.index')
                ->with('success', 'Produk dan komposisi berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function generateKodeProduk()
    {
        $lastProduk = Produk::latest('id')->first();
        $number = $lastProduk ? $lastProduk->id + 1 : 1;

        return 'PRD-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    
}
