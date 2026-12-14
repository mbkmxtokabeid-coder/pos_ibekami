<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `pembelian` MODIFY COLUMN `status` ENUM('Lunas', 'Belum Lunas', 'Pending') NOT NULL DEFAULT 'Belum Lunas'");
    }

    public function down(): void
    {
        DB::table('pembelian')->where('status', 'Pending')->update(['status' => 'Belum Lunas']);
        DB::statement("ALTER TABLE `pembelian` MODIFY COLUMN `status` ENUM('Lunas', 'Belum Lunas') NOT NULL DEFAULT 'Belum Lunas'");
    }
};
