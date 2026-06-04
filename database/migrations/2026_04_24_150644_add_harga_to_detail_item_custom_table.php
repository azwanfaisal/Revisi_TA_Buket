<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_item_custom', function (Blueprint $table) {
            $table->decimal('harga_item', 12, 2)->default(0)->after('jumlah_pakai');
            $table->decimal('subtotal_item', 12, 2)->default(0)->after('harga_item');
        });
    }

    public function down(): void
    {
        Schema::table('detail_item_custom', function (Blueprint $table) {
            $table->dropColumn(['harga_item', 'subtotal_item']);
        });
    }
};