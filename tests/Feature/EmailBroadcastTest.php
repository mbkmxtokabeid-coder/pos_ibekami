<?php

namespace Tests\Feature;

use App\Mail\BroadcastMail;
use App\Models\CustomerEmail;
use App\Models\EmailBroadcast;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailBroadcastTest extends TestCase
{
    use DatabaseTransactions;

    private function createAdminUser(): User
    {
        return User::create([
            'nama' => 'Admin Test Broadcast',
            'email' => 'admin.broadcast.test.' . uniqid() . '@ibekami.test',
            'password' => Hash::make('password123'),
            'nomor_telepon' => '081234567890',
            'role' => 'Admin',
            'status' => 'Aktif',
        ]);
    }

    public function test_guest_cannot_access_email_broadcast(): void
    {
        $response = $this->get('/email-broadcast');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_email_broadcast_page_with_default_templates(): void
    {
        $user = $this->createAdminUser();

        $response = $this->actingAs($user)->get('/email-broadcast');

        $response->assertOk();
        $response->assertSee('Email Broadcast');
        $response->assertSee('Komposer Email Broadcast');
        $response->assertSee('Promo Spesial Pelanggan Ibekami');
    }

    public function test_admin_can_save_customer_email_and_fetch_customers(): void
    {
        $user = $this->createAdminUser();

        $res = $this->actingAs($user)->postJson('/email-broadcast/customers/save-email', [
            'customer_name' => 'Budi Test',
            'perusahaan' => 'PT Maju Bersama',
            'no_telepon' => '081122334455',
            'email' => 'budi.test@example.com',
        ]);

        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'budi.test@example.com');

        $this->assertDatabaseHas('customer_emails', [
            'customer_name' => 'Budi Test',
            'email' => 'budi.test@example.com',
        ]);

        $listRes = $this->actingAs($user)->getJson('/email-broadcast/customers');
        $listRes->assertOk()->assertJsonPath('success', true);
    }

    public function test_admin_can_preview_email_with_variable_substitution_and_sanitization(): void
    {
        $user = $this->createAdminUser();

        $res = $this->actingAs($user)->postJson('/email-broadcast/preview', [
            'subjek' => 'Halo {{nama_customer}} dari {{perusahaan}}',
            'isi_pesan' => '<p>Selamat datang <strong>{{nama_customer}}</strong>!</p><script>alert("xss")</script>',
            'sample_name' => 'Andi Wijaya',
            'sample_perusahaan' => 'CV Karya Mandiri',
        ]);

        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('subject', 'Halo Andi Wijaya dari CV Karya Mandiri');

        $html = $res->json('html');
        $this->assertStringContainsString('Andi Wijaya', $html);
        $this->assertStringContainsString('IBEKAMI POS', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    public function test_admin_can_crud_email_templates(): void
    {
        $user = $this->createAdminUser();

        // Create
        $createRes = $this->actingAs($user)->postJson('/email-broadcast/templates', [
            'nama_template' => 'Template Uji Coba',
            'kategori' => 'Promo',
            'subjek' => 'Subjek Uji {{nama_customer}}',
            'isi_pesan' => '<p>Isi pesan uji coba</p>',
        ]);
        $createRes->assertOk()->assertJsonPath('success', true);
        $templateId = $createRes->json('data.id');

        // Update
        $updateRes = $this->actingAs($user)->putJson("/email-broadcast/templates/{$templateId}", [
            'nama_template' => 'Template Uji Coba Edited',
            'kategori' => 'Pengumuman',
            'subjek' => 'Subjek Edited',
            'isi_pesan' => '<p>Isi pesan edited</p>',
        ]);
        $updateRes->assertOk()->assertJsonPath('data.nama_template', 'Template Uji Coba Edited');

        // Delete
        $deleteRes = $this->actingAs($user)->deleteJson("/email-broadcast/templates/{$templateId}");
        $deleteRes->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('email_templates', ['id' => $templateId]);
    }

    public function test_admin_can_send_broadcast_and_view_and_delete_history(): void
    {
        Mail::fake();
        $user = $this->createAdminUser();
        $template = EmailTemplate::first();

        $sendRes = $this->actingAs($user)->postJson('/email-broadcast/send', [
            'subjek' => 'Promo Spesial untuk {{nama_customer}}',
            'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>, ada promo menarik hari ini ({{tanggal}}).</p>',
            'template_id' => $template?->id,
            'recipients' => [
                ['email' => 'customer1@example.com', 'nama' => 'Siti Aminah', 'perusahaan' => 'PT Nusantara', 'source' => 'customer'],
                ['email' => 'manual1@example.com', 'nama' => '', 'perusahaan' => '', 'source' => 'manual'],
                ['email' => 'CUSTOMER1@example.com', 'nama' => 'Duplikat', 'perusahaan' => '', 'source' => 'manual'],
            ],
        ]);

        $sendRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'berhasil')
            ->assertJsonPath('broadcast.total_penerima', 2)
            ->assertJsonPath('broadcast.total_berhasil', 2)
            ->assertJsonPath('broadcast.total_gagal', 0);

        Mail::assertSent(BroadcastMail::class, 2);
        Mail::assertSent(BroadcastMail::class, function (BroadcastMail $mail) {
            return $mail->hasTo('customer1@example.com')
                && $mail->emailSubject === 'Promo Spesial untuk Siti Aminah';
        });

        $broadcastId = $sendRes->json('broadcast.id');

        // Detail history
        $detailRes = $this->actingAs($user)->getJson("/email-broadcast/history/{$broadcastId}");
        $detailRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_penerima', 2)
            ->assertJsonCount(2, 'data.recipients');

        // Delete history
        $delRes = $this->actingAs($user)->deleteJson("/email-broadcast/history/{$broadcastId}");
        $delRes->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('email_broadcasts', ['id' => $broadcastId]);
    }
}
