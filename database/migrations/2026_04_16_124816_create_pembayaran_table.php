<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('metode_pembayaran_id')->constrained('metode_pembayaran')->cascadeOnDelete();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->decimal('jumlah_bayar', 12, 2)->default(0);
            $table->string('nama_pengirim')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_verifikasi', ['menunggu_verifikasi', 'valid', 'ditolak'])->default('menunggu_verifikasi');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};