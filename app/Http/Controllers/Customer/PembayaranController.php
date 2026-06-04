<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function create($kodePesanan)
    {
        $pesanan = Pesanan::with(['pelanggan', 'detailCustom', 'detailItemCustom'])
            ->where('kode_pesanan', $kodePesanan)
            ->firstOrFail();
        
        // HAPUS VALIDASI USER_ID karena tabel pelanggan tidak memiliki kolom user_id
        // if ($pesanan->pelanggan->user_id != auth()->id()) {
        //     abort(403, 'Unauthorized action.');
        // }
        
        // Cek apakah sudah ada pembayaran sebelumnya
        $existingPayment = Pembayaran::where('pesanan_id', $pesanan->id)->first();
        
        // Cek status pesanan (apakah harga sudah final)
        $isHargaFinal = $this->checkHargaFinal($pesanan);
        
        $metode = MetodePembayaran::where('aktif', true)->get();
        
        return view('customer.pembayaran.create', compact('pesanan', 'metode', 'isHargaFinal', 'existingPayment'));
    }
    
    private function checkHargaFinal($pesanan)
    {
        if ($pesanan->jenis_layanan === 'custom_uang') {
            // Untuk custom uang, cek apakah biaya jasa sudah diisi admin (estimasi_harga > 0)
            // atau ongkir sudah diisi
            return ($pesanan->detailCustom && $pesanan->detailCustom->estimasi_harga > 0) || $pesanan->ongkir > 0;
        } else {
            // Untuk produk biasa, cek apakah ongkir sudah diisi admin
            return $pesanan->ongkir > 0;
        }
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id',
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $pesanan = Pesanan::findOrFail($request->pesanan_id);
        
        // HAPUS VALIDASI USER_ID
        // if ($pesanan->pelanggan->user_id != auth()->id()) {
        //     abort(403);
        // }
        
        // Cek apakah harga sudah final
        if (!$this->checkHargaFinal($pesanan)) {
            return back()->with('error', 'Harga pesanan belum ditentukan oleh admin. Silakan tunggu konfirmasi.');
        }
        
        // Cek apakah sudah pernah bayar
        if (Pembayaran::where('pesanan_id', $pesanan->id)->exists()) {
            return back()->with('error', 'Anda sudah melakukan pembayaran untuk pesanan ini.');
        }
        
        DB::beginTransaction();
        
        try {
            // Upload bukti pembayaran
            $buktiPath = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $buktiPath = $file->storeAs('bukti-pembayaran', $filename, 'public');
            }
            
            // Buat pembayaran
            $pembayaran = Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode_pembayaran_id' => $request->metode_pembayaran_id,
                'tanggal_bayar' => now(),
                'jumlah_bayar' => $request->jumlah_bayar,
                  'nama_pengirim' => null, // Atau tidak disertakan jika nullable
                'bukti_pembayaran' => $buktiPath,
                'status_verifikasi' => 'menunggu_verifikasi',
            ]);
            
            // Update status pesanan
            $pesanan->update([
                'status_pembayaran' => 'menunggu_verifikasi',
                'status_pesanan' => 'menunggu_verifikasi',
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('pesanan-saya.show', $pesanan->id)
                ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi dari admin.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}