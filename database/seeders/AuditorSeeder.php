<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AuditorSeeder extends Seeder
{
    /**
     * Jalankan:
     *   php artisan db:seed --class=AuditorSeeder
     *
     * Kredensial opsional via .env:
     *   AUDITOR_SEED_NAME="Auditor Log Activity"
     *   AUDITOR_SEED_EMAIL="auditor@ibekami.local"
     *   AUDITOR_SEED_PASSWORD="password-anda"
     */
    public function run(): void
    {
        $name = env('AUDITOR_SEED_NAME', 'Auditor Log Activity');
        $email = env('AUDITOR_SEED_EMAIL', 'auditor@ibekami.local');
        $plainPassword = env('AUDITOR_SEED_PASSWORD', 'AuditorIbekami2026!');

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->nama = $name;
            $user->role = 'Auditor';
            $user->status = 'Aktif';
            if (env('AUDITOR_SEED_PASSWORD')) {
                $user->password = Hash::make($plainPassword);
            }
            $user->save();

            $this->command?->info("Akun Auditor diperbarui: {$email} (role: Auditor, status: Aktif)");
            return;
        }

        User::create([
            'nama' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'nomor_telepon' => '-',
            'role' => 'Auditor',
            'status' => 'Aktif',
        ]);

        $this->command?->info('Akun Auditor (Log Activity) berhasil dibuat:');
        $this->command?->line("  Email    : {$email}");
        $this->command?->line("  Password : {$plainPassword}");
    }
}
