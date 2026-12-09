<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('spb', 'tanggal_spb')) {
            Schema::table('spb', function (Blueprint $table) {
                $table->date('tanggal_spb')->nullable()->after('nama_penandatangan');
            });
        }

        // Backfill data SPB lama dengan tanggal created_at
        DB::table('spb')
            ->whereNull('tanggal_spb')
            ->whereNotNull('created_at')
            ->update(['tanggal_spb' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('spb', 'tanggal_spb')) {
            Schema::table('spb', function (Blueprint $table) {
                $table->dropColumn('tanggal_spb');
            });
        }
    }
};
