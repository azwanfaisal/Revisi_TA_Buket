<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_custom', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_custom', 'referensi_bentuk')) {
                $table->string('referensi_bentuk')->nullable()->after('ukuran_buket');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_custom', function (Blueprint $table) {
            if (Schema::hasColumn('detail_custom', 'referensi_bentuk')) {
                $table->dropColumn('referensi_bentuk');
            }
        });
    }
};