<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('email_templates')) {
            Schema::create('email_templates', function (Blueprint $table) {
                $table->id();
                $table->string('nama_template', 150);
                $table->string('kategori', 60)->default('Umum');
                $table->string('subjek', 255);
                $table->longText('isi_pesan');
                $table->boolean('is_default')->default(false);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('customer_emails')) {
            Schema::create('customer_emails', function (Blueprint $table) {
                $table->id();
                $table->string('customer_key', 255)->unique();
                $table->string('customer_name', 180);
                $table->string('perusahaan', 180)->nullable();
                $table->string('no_telepon', 60)->nullable();
                $table->string('email', 180)->index();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_broadcasts')) {
            Schema::create('email_broadcasts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('sender_name', 150);
                $table->unsignedBigInteger('template_id')->nullable();
                $table->string('template_name', 150)->nullable();
                $table->string('subjek', 255);
                $table->longText('isi_pesan');
                $table->unsignedInteger('total_penerima')->default(0);
                $table->unsignedInteger('total_berhasil')->default(0);
                $table->unsignedInteger('total_gagal')->default(0);
                $table->string('status', 30)->default('diproses')->index();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_broadcast_recipients')) {
            Schema::create('email_broadcast_recipients', function (Blueprint $table) {
                $table->id();
                $table->foreignId('broadcast_id')->constrained('email_broadcasts')->cascadeOnDelete();
                $table->string('email', 180)->index();
                $table->string('nama_penerima', 180)->nullable();
                $table->string('perusahaan', 180)->nullable();
                $table->string('source', 30)->default('manual'); // customer | manual
                $table->string('status', 20)->default('gagal')->index(); // berhasil | gagal
                $table->text('error_message')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        // Seed default templates if table is empty
        if (Schema::hasTable('email_templates') && DB::table('email_templates')->count() === 0) {
            $now = now();
            DB::table('email_templates')->insert([
                [
                    'nama_template' => 'Promo Spesial Pelanggan Ibekami',
                    'kategori' => 'Promo',
                    'subjek' => 'Penawaran Spesial dari Ibekami untuk {{nama_customer}}!',
                    'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Terima kasih telah mempercayakan kebutuhan cetak, akrilik, dan produksi kreatif Anda kepada <strong>Ibekami</strong>.</p><p>Khusus bulan ini, kami menghadirkan <strong>penawaran spesial &amp; diskon menarik</strong> untuk pemesanan produk unggulan kami. Jangan lewatkan kesempatan ini untuk memenuhi kebutuhan bisnis dan instansi Anda dengan kualitas terbaik dan pengerjaan cepat.</p><p>Hubungi tim admin kami untuk informasi katalog terbaru dan penawaran harga khusus.</p><p>Salam hangat,<br><strong>Tim Ibekami</strong></p>',
                    'is_default' => true,
                    'created_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_template' => 'Pengumuman Layanan & Produk Baru',
                    'kategori' => 'Pengumuman',
                    'subjek' => 'Informasi Terbaru dari Ibekami — {{tanggal}}',
                    'isi_pesan' => '<p>Yth. <strong>{{nama_customer}}</strong>,</p><p>Kami ingin menginformasikan pembaruan layanan terbaru dari <strong>Ibekami</strong> untuk semakin mendukung kebutuhan produksi dan cetak Anda.</p><ul><li>Layanan pengerjaan Express untuk kebutuhan mendesak</li><li>Pilihan material akrilik, UV print, dan laser cutting terbaru</li><li>Dukungan pengiriman langsung ke lokasi Anda</li></ul><p>Jika Anda memiliki pertanyaan atau ingin berkonsultasi mengenai pesanan berikutnya, silakan balas email ini atau hubungi admin kami.</p><p>Hormat kami,<br><strong>Manajemen Ibekami</strong></p>',
                    'is_default' => true,
                    'created_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_template' => 'Follow Up Pesanan & Kepuasan Pelanggan',
                    'kategori' => 'Follow Up',
                    'subjek' => 'Bagaimana Pengalaman Pesanan Anda di Ibekami, {{nama_customer}}?',
                    'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Semoga Anda dalam keadaan sehat dan sukses selalu. Kami ingin menanyakan kabar serta memastikan hasil pesanan Anda sebelumnya di <strong>Ibekami</strong> telah sesuai dengan harapan.</p><p>Masukan dan saran dari Anda sangat berarti bagi kami untuk terus meningkatkan kualitas produk dan pelayanan.</p><p>Apabila ada kebutuhan cetak atau produksi lainnya dalam waktu dekat, tim kami siap membantu kapan saja.</p><p>Terima kasih,<br><strong>Customer Care Ibekami</strong></p>',
                    'is_default' => true,
                    'created_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_template' => 'Ucapan Terima Kasih & Apresiasi',
                    'kategori' => 'Apresiasi',
                    'subjek' => 'Terima Kasih Telah Menjadi Pelanggan Setia Ibekami!',
                    'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Kami dari seluruh tim <strong>Ibekami — Ikhtiar Berkah</strong> mengucapkan terima kasih sebesar-besarnya atas kepercayaan dan kerja sama yang telah terjalin selama ini.</p><p>Kepercayaan Anda menjadi semangat bagi kami untuk terus menghadirkan produk ekonomi kreatif asli Medan dengan kualitas terbaik.</p><p>Sampai jumpa di pesanan berikutnya!</p><p>Salam hangat,<br><strong>Keluarga Besar Ibekami</strong></p>',
                    'is_default' => true,
                    'created_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_broadcast_recipients');
        Schema::dropIfExists('email_broadcasts');
        Schema::dropIfExists('customer_emails');
        Schema::dropIfExists('email_templates');
    }
};
