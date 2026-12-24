<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom `subject_id` pada `activity_logs` menjadi VARCHAR(64) agar mendukung
     * model ber-primary-key UUID seperti `Vendor` dan `Pembelian` (bukan hanya bigint).
     */
    public function up(): void
    {
        if (!Schema::hasTable('activity_logs') || !Schema::hasColumn('activity_logs', 'subject_id')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `activity_logs` MODIFY COLUMN `subject_id` VARCHAR(64) NULL DEFAULT NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE activity_logs ALTER COLUMN subject_id TYPE VARCHAR(64)");
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan ke BIGINT agar tidak memotong subject_id UUID yang sudah tersimpan.
    }
};
