<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('email_broadcasts') && !Schema::hasColumn('email_broadcasts', 'attachments')) {
            Schema::table('email_broadcasts', function (Blueprint $table) {
                $table->json('attachments')->nullable()->after('isi_pesan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('email_broadcasts') && Schema::hasColumn('email_broadcasts', 'attachments')) {
            Schema::table('email_broadcasts', function (Blueprint $table) {
                $table->dropColumn('attachments');
            });
        }
    }
};
