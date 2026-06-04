<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananSayaController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan paginate() bukan get()
        $pesanan = Pesanan::with(['pelanggan', 'detailCustom'])
            ->whereHas('pelanggan', function ($query) {
                $query->where('no_hp', Auth::user()->no_hp)
                    ->orWhere('email', Auth::user()->email);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);  // ← Gunakan paginate(10)
        
        return view('customer.pesanan_saya.index', compact('pesanan'));
    }
    
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'pelanggan', 
            'detailPesanan', 
            'detailItemCustom.itemStok', 
            'detailCustom', 
            'pembayaran.metodePembayaran'
        ])->findOrFail($id);
        
        return view('customer.pesanan_saya.show', compact('pesanan'));
    }
}