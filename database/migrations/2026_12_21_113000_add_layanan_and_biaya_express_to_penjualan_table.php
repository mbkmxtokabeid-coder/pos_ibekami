<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan', 'layanan')) {
                $table->string('layanan', 20)->default('Reguler')->after('jenis_pembayaran');
            }
            if (!Schema::hasColumn('penjualan', 'biaya_express')) {
                $table->bigInteger('biaya_express')->default(0)->after('layanan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            if (Schema::hasColumn('penjualan', 'biaya_express')) {
                $table->dropColumn('biaya_express');
            }
            if (Schema::hasColumn('penjualan', 'layanan')) {
                $table->dropColumn('layanan');
            }
        });
    }
};
