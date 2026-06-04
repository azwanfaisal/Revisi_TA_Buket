<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::table('detail_custom', function (Blueprint $table) {
        $table->string('foto_referensi')->nullable()->after('ukuran_buket');
    });
}

public function down(): void
{
    Schema::table('detail_custom', function (Blueprint $table) {
        $table->dropColumn('foto_referensi');
    });
}
};
