<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_custom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->enum('jenis_custom', ['bunga', 'uang']);
            $table->string('jenis_bunga')->nullable();
            $table->integer('jumlah_bunga')->nullable();
            $table->decimal('nominal_uang', 12, 2)->nullable();
            $table->integer('jumlah_lembar_uang')->nullable();
            $table->string('warna_tema')->nullable();
            $table->string('warna_wrapping')->nullable();
            $table->string('ukuran_buket')->nullable();
            $table->text('aksesoris_tambahan')->nullable();
            $table->text('teks_kartu_ucapan')->nullable();
            $table->text('catatan_custom')->nullable();
            $table->decimal('estimasi_harga', 12, 2)->nullable();
            $table->decimal('harga_final', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_custom');
    }
};