<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_inbox_messages')) {
            Schema::create('email_inbox_messages', function (Blueprint $table) {
                $table->id();
                $table->string('message_uid', 120)->unique();
                $table->string('message_id', 255)->nullable()->index();
                $table->string('in_reply_to', 255)->nullable();
                $table->string('from_email', 180)->index();
                $table->string('from_name', 180)->nullable();
                $table->string('subjek', 255);
                $table->text('snippet')->nullable();
                $table->longText('body_text')->nullable();
                $table->longText('body_html')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->boolean('is_bounce')->default(false)->index();
                $table->timestamp('received_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_inbox_messages');
    }
};
