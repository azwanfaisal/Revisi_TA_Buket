<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        $produkTerbaru = Produk::where('aktif', true)
            ->latest()
            ->take(6)
            ->get();

        return view('customer.beranda', compact('produkTerbaru'));
    }
}