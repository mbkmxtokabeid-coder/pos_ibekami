<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan', 'pengantaran')) {
                $table->string('pengantaran', 30)->default('Ambil di Tempat')->after('biaya_express');
            }
            if (!Schema::hasColumn('penjualan', 'ongkir')) {
                $table->bigInteger('ongkir')->default(0)->after('pengantaran');
            }
            if (!Schema::hasColumn('penjualan', 'alamat_pengiriman')) {
                $table->text('alamat_pengiriman')->nullable()->after('ongkir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            if (Schema::hasColumn('penjualan', 'alamat_pengiriman')) {
                $table->dropColumn('alamat_pengiriman');
            }
            if (Schema::hasColumn('penjualan', 'ongkir')) {
                $table->dropColumn('ongkir');
            }
            if (Schema::hasColumn('penjualan', 'pengantaran')) {
                $table->dropColumn('pengantaran');
            }
        });
    }
};
