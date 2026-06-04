<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\ItemStok;
use App\Models\DetailCustom;
use App\Models\DetailItemCustom;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CustomBuketController extends Controller
{
    public function create()
    {
        $itemStok = ItemStok::where('aktif', true)
            ->where('stok', '>', 0)
            ->orderBy('nama_item')
            ->get();

        return view('customer.custom.create', compact('itemStok'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'required|string',

            // Detail custom uang
            'nominal_uang' => 'required|numeric|min:0',
            'jumlah_lembar_uang' => 'required|integer|min:1',

            // Pilihan desain
            'warna_tema' => 'nullable|string|max:100',
            'warna_wrapping' => 'nullable|string|max:100',
            'ukuran_buket' => 'nullable|string|max:100',
            'aksesoris_tambahan' => 'nullable|string',
            'teks_kartu_ucapan' => 'nullable|string',
            'catatan_custom' => 'nullable|string',

            // Foto referensi
            'foto_referensi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Item tambahan
            'item_stok_id' => 'nullable|array',
            'item_stok_id.*' => 'exists:item_stok,id',
            'jumlah_pakai' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            // 1. Buat atau cari pelanggan
            $pelanggan = Pelanggan::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'no_hp' => $request->no_hp,
                'email' => $request->email ?? $user?->email,
                'alamat' => $request->alamat,
            ]);

            // 2. Hitung total nilai uang
            $totalUang = $request->nominal_uang * $request->jumlah_lembar_uang;
            
            // 3. Hitung subtotal dari item tambahan
            $subtotalItem = 0;
            $itemDetails = [];

            if ($request->has('item_stok_id') && !empty($request->item_stok_id)) {
                foreach ($request->item_stok_id as $itemId) {
                    $item = ItemStok::findOrFail($itemId);
                    $qty = $request->jumlah_pakai[$itemId] ?? 1;

                    if ($item->stok < $qty) {
                        throw new \Exception('Stok tidak cukup untuk item: ' . $item->nama_item);
                    }

                    $subtotalItem += $item->harga_jual * $qty;
                    $itemDetails[] = [
                        'item' => $item,
                        'qty' => $qty
                    ];
                }
            }

            // Subtotal = nilai uang + item tambahan
            $subtotal = $totalUang + $subtotalItem;

            // 4. Generate kode pesanan
            $kodePesanan = $this->generateKodePesanan();

            // 5. Upload foto referensi
            $fotoReferensiPath = null;
            if ($request->hasFile('foto_referensi')) {
                $file = $request->file('foto_referensi');
                if ($file && $file->isValid()) {
                    $folderPath = storage_path('app/public/referensi-bentuk');
                    if (!file_exists($folderPath)) {
                        mkdir($folderPath, 0777, true);
                    }
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $fotoReferensiPath = $file->storeAs('referensi-bentuk', $filename, 'public');
                }
            }

            // 6. Buat pesanan
            $pesanan = Pesanan::create([
                'kode_pesanan' => $kodePesanan,
                'pelanggan_id' => $pelanggan->id,
                'tanggal_pesan' => now(),

                'jenis_pesanan' => 'online',
                'jenis_layanan' => 'custom_uang', // Fixed untuk custom uang

                'status_pesanan' => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',

                'subtotal' => $subtotal,
                'ongkir' => 0, // Akan ditentukan admin
                'total_harga' => $subtotal, // Akan diupdate admin

                'alamat_pengiriman' => $request->alamat,
                'catatan_pesanan' => $request->catatan_custom,
            ]);

            // 7. Buat detail custom
            DetailCustom::create([
                'pesanan_id' => $pesanan->id,
                'jenis_custom' => 'uang',

                'nominal_uang' => $request->nominal_uang,
                'jumlah_lembar_uang' => $request->jumlah_lembar_uang,

                'warna_tema' => $request->warna_tema,
                'warna_wrapping' => $request->warna_wrapping,
                'ukuran_buket' => $request->ukuran_buket,
                'foto_referensi' => $fotoReferensiPath,
                'aksesoris_tambahan' => $request->aksesoris_tambahan,
                'teks_kartu_ucapan' => $request->teks_kartu_ucapan,
                'catatan_custom' => $request->catatan_custom,

                // Biaya jasa akan diisi admin
                'estimasi_harga' => 0,
                'harga_final' => 0,
            ]);

            // 8. Buat detail item custom (item tambahan)
            foreach ($itemDetails as $detail) {
                $item = $detail['item'];
                $qty = $detail['qty'];

                DetailItemCustom::create([
                    'pesanan_id' => $pesanan->id,
                    'item_stok_id' => $item->id,
                    'jumlah_pakai' => $qty,
                    'harga_item' => $item->harga_jual,
                    'subtotal_item' => $item->harga_jual * $qty,
                ]);

                // Kurangi stok
                $item->decrement('stok', $qty);

                // Catat riwayat stok
                RiwayatStok::create([
                    'item_stok_id' => $item->id,
                    'jenis_perubahan' => 'keluar',
                    'jumlah' => $qty,
                    'keterangan' => 'Custom uang pelanggan: ' . $pesanan->kode_pesanan,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pesanan-saya.show', $pesanan->id)
                ->with('success', 'Custom buket uang berhasil dibuat! Admin akan segera mengirimkan konfirmasi harga melalui WhatsApp.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->withErrors([
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function generateKodePesanan()
    {
        $tanggal = now()->format('Ymd');
        $no = Pesanan::whereDate('created_at', today())->count() + 1;
        $random = rand(100, 999);

        return 'CSTM-' . $tanggal . '-' . str_pad($no, 3, '0', STR_PAD_LEFT) . '-' . $random;
    }
}