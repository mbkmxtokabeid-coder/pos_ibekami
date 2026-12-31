<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('penjualan', 'email')) {
            Schema::table('penjualan', function (Blueprint $table) {
                $table->string('email', 255)->nullable()->after('no_telepon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penjualan', 'email')) {
            Schema::table('penjualan', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }
    }
};
