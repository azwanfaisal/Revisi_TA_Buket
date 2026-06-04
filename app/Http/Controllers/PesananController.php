<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPesanan;
use App\Models\DetailCustom;
use App\Models\DetailItemCustom;
use App\Models\ItemStok;
use App\Models\KomposisiProduk;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('pelanggan')->latest()->paginate(10);
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $produk = Produk::where('aktif', true)->orderBy('nama_produk')->get();
        $itemStok = ItemStok::where('aktif', true)->orderBy('nama_item')->get();
        return view('admin.pesanan.create', compact('produk', 'itemStok'));
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nama_pelanggan' => 'required',
            'no_hp' => 'required',
            'jenis_pesanan' => 'required|in:online,offline',
            'jenis_layanan' => 'required|in:produk_biasa,custom_uang',
            'nominal_uang' => 'required_if:jenis_layanan,custom_uang|numeric|min:1000',
            'jumlah_lembar_uang' => 'required_if:jenis_layanan,custom_uang|integer|min:1',
            'foto_referensi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // =====================
            // SIMPAN PELANGGAN
            // =====================
            $pelanggan = Pelanggan::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'alamat' => $request->alamat,
            ]);

            $subtotal = 0;

            // =====================
            // PRODUK BIASA
            // =====================
            if ($request->jenis_layanan == 'produk_biasa' && $request->produk_id) {
                foreach ($request->produk_id as $i => $id) {
                    $produk = Produk::findOrFail($id);
                    $qty = $request->jumlah[$i];
                    $subtotal += $produk->harga * $qty;
                    
                    // =====================
                    // KURANGI STOK DARI KOMPOSISI PRODUK
                    // =====================
                    $komposisi = KomposisiProduk::where('produk_id', $produk->id)->get();
                    
                    foreach ($komposisi as $komp) {
                        $itemStok = ItemStok::findOrFail($komp->item_stok_id);
                        $totalPengurangan = $komp->jumlah_pakai * $qty;
                        
                        if ($itemStok->stok < $totalPengurangan) {
                            throw new \Exception('Stok tidak cukup untuk item: ' . $itemStok->nama_item);
                        }
                        
                        $itemStok->decrement('stok', $totalPengurangan);
                        
                        // Catat riwayat stok
                        RiwayatStok::create([
                            'item_stok_id' => $itemStok->id,
                            'jenis_perubahan' => 'keluar',
                            'jumlah' => $totalPengurangan,
                            'keterangan' => 'Pesanan produk: ' . $produk->nama_produk . ' (Qty: ' . $qty . ')',
                        ]);
                    }
                }
            }

            // =====================
            // CUSTOM UANG
            // =====================
            if ($request->jenis_layanan == 'custom_uang') {
                $totalUang = $request->nominal_uang * $request->jumlah_lembar_uang;
                $subtotal += $totalUang;

                if ($request->item_stok_id) {
                    foreach ($request->item_stok_id as $i => $id) {
                        $item = ItemStok::findOrFail($id);
                        $qty = $request->jumlah_pakai[$i];
                        $subtotal += $item->harga_jual * $qty;
                    }
                }
            }

            $ongkir = $request->ongkir ?? 0;

            // =====================
            // SIMPAN PESANAN
            // =====================
            $pesanan = Pesanan::create([
                'kode_pesanan' => $this->generateKodePesanan(),
                'pelanggan_id' => $pelanggan->id,
                'tanggal_pesan' => now(),
                'jenis_pesanan' => $request->jenis_pesanan,
                'jenis_layanan' => $request->jenis_layanan,
                'status_pembayaran' => 'belum_bayar',
                'status_pesanan' => 'menunggu_pembayaran',
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total_harga' => $subtotal + $ongkir,
                'tanggal_ambil' => $request->tanggal_ambil,
                'tanggal_kirim' => $request->tanggal_kirim,
                'alamat_pengiriman' => $request->alamat_pengiriman ?? $request->alamat,
                'catatan_pesanan' => $request->catatan_pesanan,
            ]);

            // =====================
            // DETAIL PRODUK
            // =====================
            if ($request->jenis_layanan == 'produk_biasa' && $request->produk_id) {
                foreach ($request->produk_id as $i => $id) {
                    $produk = Produk::findOrFail($id);
                    $qty = $request->jumlah[$i];

                    DetailPesanan::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $produk->harga,
                        'jumlah' => $qty,
                        'subtotal' => $produk->harga * $qty,
                    ]);
                }
            }

            // =====================
            // DETAIL CUSTOM UANG
            // =====================
            if ($request->jenis_layanan == 'custom_uang') {
                
                // =====================
                // UPLOAD FOTO REFERENSI
                // =====================
              $fotoReferensiPath = null;

if ($request->hasFile('foto_referensi')) {

    $file = $request->file('foto_referensi');

    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    $fotoReferensiPath = $file->storeAs(
        'referensi-bentuk',
        $filename,
        'public'
    );
}

                // simpan custom uang dengan foto_referensi
                DetailCustom::create([
                    'pesanan_id' => $pesanan->id,
                    'jenis_custom' => 'uang',
                    'nominal_uang' => $request->nominal_uang,
                    'jumlah_lembar_uang' => $request->jumlah_lembar_uang,
                    'warna_tema' => $request->warna_tema,
                    'warna_wrapping' => $request->warna_wrapping,
                    'ukuran_buket' => $request->ukuran_buket,
                    'foto_referensi' => $fotoReferensiPath,
                    'referensi_bentuk' => $request->referensi_bentuk,
                    'aksesoris_tambahan' => $request->aksesoris_tambahan,
                    'teks_kartu_ucapan' => $request->teks_kartu_ucapan,
                    'catatan_custom' => $request->catatan_custom,
                    'estimasi_harga' => $request->harga_final ?? 0,
                    'harga_final' => $request->harga_final ?? 0,
                ]);

                // item tambahan
                if ($request->item_stok_id) {
                    foreach ($request->item_stok_id as $i => $id) {
                        $item = ItemStok::findOrFail($id);
                        $qty = $request->jumlah_pakai[$i];

                        if ($item->stok < $qty) {
                            throw new \Exception('Stok tidak cukup: ' . $item->nama_item);
                        }

                        DetailItemCustom::create([
                            'pesanan_id' => $pesanan->id,
                            'item_stok_id' => $item->id,
                            'jumlah_pakai' => $qty,
                            'harga_item' => $item->harga_jual,
                            'subtotal_item' => $item->harga_jual * $qty,
                        ]);

                        $item->decrement('stok', $qty);

                        RiwayatStok::create([
                            'item_stok_id' => $item->id,
                            'jenis_perubahan' => 'keluar',
                            'jumlah' => $qty,
                            'keterangan' => 'Custom uang',
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.pembayaran.create', $pesanan->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(
            'pelanggan',
            'detailPesanan',
            'detailItemCustom.itemStok',
            'detailCustom'
        );
        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('admin.pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function itemCustom(Pesanan $pesanan)
    {
        $itemStok = ItemStok::where('aktif', true)->get();
        $pesanan->load('detailItemCustom.itemStok', 'pelanggan');
        return view('admin.pesanan.item_custom', compact('pesanan', 'itemStok'));
    }

    public function storeItemCustom(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'item_stok_id' => 'required|exists:item_stok,id',
            'jumlah_pakai' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $item = ItemStok::findOrFail($request->item_stok_id);

            if ($item->stok < $request->jumlah_pakai) {
                return back()->withErrors(['jumlah_pakai' => 'Stok tidak cukup']);
            }

            $subtotal = $item->harga_jual * $request->jumlah_pakai;

            DetailItemCustom::create([
                'pesanan_id' => $pesanan->id,
                'item_stok_id' => $item->id,
                'jumlah_pakai' => $request->jumlah_pakai,
                'harga_item' => $item->harga_jual,
                'subtotal_item' => $subtotal,
            ]);

            $item->decrement('stok', $request->jumlah_pakai);

            RiwayatStok::create([
                'item_stok_id' => $item->id,
                'jenis_perubahan' => 'keluar',
                'jumlah' => $request->jumlah_pakai,
                'keterangan' => 'Pesanan ' . $pesanan->kode_pesanan,
            ]);

            $totalItem = $pesanan->detailItemCustom()->sum('subtotal_item');
            $pesanan->update([
                'subtotal' => $totalItem,
                'total_harga' => $totalItem + $pesanan->ongkir,
            ]);

            DB::commit();
            return back()->with('success', 'Item custom berhasil ditambahkan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroyItemCustom(DetailItemCustom $detailItemCustom)
    {
        $pesanan = $detailItemCustom->pesanan;
        
        DB::beginTransaction();
        
        try {
            $item = $detailItemCustom->itemStok;
            $item->increment('stok', $detailItemCustom->jumlah_pakai);
            
            RiwayatStok::where('item_stok_id', $item->id)
                ->where('keterangan', 'like', '%' . $pesanan->kode_pesanan . '%')
                ->delete();
            
            $detailItemCustom->delete();
            
            $totalItem = $pesanan->detailItemCustom()->sum('subtotal_item');
            $pesanan->update([
                'subtotal' => $totalItem,
                'total_harga' => $totalItem + $pesanan->ongkir,
            ]);
            
            DB::commit();
            return back()->with('success', 'Item custom berhasil dihapus');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function setHarga(Request $request, Pesanan $pesanan)
    {
        // Validasi berdasarkan jenis layanan
        if ($pesanan->jenis_layanan === 'custom_uang') {
            $request->validate([
                'biaya_jasa' => 'required|numeric|min:0',
                'ongkir' => 'required|numeric|min:0',
            ]);
        } else {
            $request->validate([
                'ongkir' => 'required|numeric|min:0',
            ]);
        }

        // Hitung ulang total berdasarkan jenis layanan
        if ($pesanan->jenis_layanan === 'custom_uang') {
            $totalUang = ($pesanan->detailCustom->nominal_uang ?? 0) * ($pesanan->detailCustom->jumlah_lembar_uang ?? 0);
            $totalItemCustom = $pesanan->detailItemCustom->sum('subtotal_item');
            $biayaJasa = $request->biaya_jasa;
            $ongkir = $request->ongkir;
            
            $subtotal = $totalUang + $totalItemCustom;
            $totalSemua = $subtotal + $biayaJasa + $ongkir;

            if ($pesanan->detailCustom) {
                $pesanan->detailCustom->update([
                    'estimasi_harga' => $biayaJasa,
                    'harga_final' => $biayaJasa,
                ]);
            }
            
            $pesanan->update([
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total_harga' => $totalSemua,
                'status_pesanan' => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',
            ]);
        } else {
            $ongkir = $request->ongkir;
            $totalSemua = $pesanan->subtotal + $ongkir;

            $pesanan->update([
                'ongkir' => $ongkir,
                'total_harga' => $totalSemua,
                'status_pesanan' => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',
            ]);
        }

        return back()->with('success', 'Harga berhasil ditentukan. Total: Rp ' . number_format($totalSemua, 0, ',', '.'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status_pesanan' => 'required|in:menunggu_pembayaran,menunggu_verifikasi,diproses,siap_diambil,siap_dikirim,dikirim,selesai,dibatalkan',
        ]);

        $pesanan->update(['status_pesanan' => $request->status_pesanan]);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePembayaranStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,menunggu_verifikasi,lunas,ditolak',
        ]);

        $pesanan->update(['status_pembayaran' => $request->status_pembayaran]);
        return back()->with('success', 'Status pembayaran berhasil diupdate');
    }

    public function cetakStruk(Pesanan $pesanan)
    {
        $pesanan->load([
            'pelanggan', 
            'detailPesanan', 
            'detailItemCustom.itemStok', 
            'detailCustom', 
            'pembayaran.metodePembayaran'
        ]);
        
        return view('admin.pesanan.cetak-struk', compact('pesanan'));
    }

   private function generateKodePesanan()
{
    $tanggal = now()->format('dmY');
    $no = Pesanan::whereDate('created_at', now())->count() + 1;
    return 'PSN-' . $tanggal . '-' . $no;
}
}