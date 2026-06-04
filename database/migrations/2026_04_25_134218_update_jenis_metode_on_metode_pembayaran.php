<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE metode_pembayaran 
            MODIFY jenis_metode 
            ENUM('transfer_bank','ewallet','cash') NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE metode_pembayaran 
            MODIFY jenis_metode 
            ENUM('transfer_bank','ewallet') NOT NULL
        ");
    }
};
