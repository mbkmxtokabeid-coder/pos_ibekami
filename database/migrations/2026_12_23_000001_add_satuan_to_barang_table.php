<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('barang') && !Schema::hasColumn('barang', 'satuan')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->string('satuan', 50)->default('Pcs')->after('stok');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('barang') && Schema::hasColumn('barang', 'satuan')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->dropColumn('satuan');
            });
        }
    }
};
