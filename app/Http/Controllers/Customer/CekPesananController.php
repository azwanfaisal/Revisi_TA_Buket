<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class CekPesananController extends Controller
{
   public function index()
{
    return view('customer.cek_pesanan.index');
}

public function show(Request $request)
{
    $request->validate([
        'kode_pesanan' => 'required|string',
    ]);

    $pesanan = Pesanan::with('pelanggan')
        ->where('kode_pesanan', $request->kode_pesanan)
        ->first();

    return view('customer.cek_pesanan.show', compact('pesanan'));
}
}