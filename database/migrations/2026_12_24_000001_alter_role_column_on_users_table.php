<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom `role` pada tabel `users` menjadi VARCHAR(50) agar mendukung
     * role dinamis seperti `Developer`, `Magang`, `AdminTKB`, dll. tanpa
     * terbatas oleh constraint ENUM lama.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'role')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin'");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(50)");
        }
    }

    /**
     * Biarkan rollback aman tanpa memotong data role baru (Developer/Magang/AdminTKB).
     */
    public function down(): void
    {
        // Tidak dikembalikan ke ENUM agar tidak menyebabkan data truncation.
    }
};
