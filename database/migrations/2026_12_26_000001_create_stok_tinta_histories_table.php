<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stok_tinta_histories')) {
            Schema::create('stok_tinta_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('barang_id')->index();
                $table->string('kode_barang', 100)->nullable();
                $table->string('nama_tinta', 255);
                $table->integer('stok_lama')->nullable();
                $table->integer('stok_baru')->default(0);
                $table->integer('selisih')->default(0);
                $table->string('satuan', 50)->default('Pcs');
                $table->decimal('harga_modal', 15, 2)->default(0);
                $table->decimal('harga_jual', 15, 2)->default(0);
                $table->string('action', 30)->default('updated'); // created | updated | deleted
                $table->string('keterangan', 255)->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('user_name', 150)->nullable();
                $table->string('user_role', 50)->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_tinta_histories');
    }
};
