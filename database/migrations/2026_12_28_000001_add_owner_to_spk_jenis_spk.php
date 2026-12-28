<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('spk') && Schema::hasColumn('spk', 'jenis_spk')) {
            DB::statement("ALTER TABLE `spk` MODIFY COLUMN `jenis_spk` ENUM('Produksi', 'Pengrajin', 'Owner') NOT NULL DEFAULT 'Produksi'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('spk') && Schema::hasColumn('spk', 'jenis_spk')) {
            DB::statement("UPDATE `spk` SET `jenis_spk` = 'Produksi' WHERE `jenis_spk` = 'Owner'");
            DB::statement("ALTER TABLE `spk` MODIFY COLUMN `jenis_spk` ENUM('Produksi', 'Pengrajin') NOT NULL DEFAULT 'Produksi'");
        }
    }
};
