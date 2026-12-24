<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DeveloperSeeder extends Seeder
{
    /**
     * Jalankan:
     *   php artisan db:seed --class=DeveloperSeeder
     *
     * Anda dapat mengatur kredensial lewat .env (opsional):
     *   DEV_SEED_NAME="Developer Ibekami"
     *   DEV_SEED_EMAIL="developer@ibekami.com"
     *   DEV_SEED_PASSWORD="password-kuat-anda"
     */
    public function run(): void
    {
        $name = env('DEV_SEED_NAME', 'Developer Ibekami');
        $email = env('DEV_SEED_EMAIL', 'developer@ibekami.local');
        $plainPassword = env('DEV_SEED_PASSWORD');
        $generated = false;

        if (empty($plainPassword)) {
            $plainPassword = Str::password(16, true, true, false, false);
            $generated = true;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = 'Developer';
            $user->status = 'Aktif';
            if (env('DEV_SEED_PASSWORD')) {
                $user->password = Hash::make($plainPassword);
            }
            $user->save();

            $this->command?->info("Akun Developer diperbarui: {$email} (role: Developer, status: Aktif)");
            return;
        }

        User::create([
            'nama' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'nomor_telepon' => '-',
            'role' => 'Developer',
            'status' => 'Aktif',
        ]);

        $this->command?->info("Akun Developer berhasil dibuat:");
        $this->command?->line("  Email    : {$email}");
        if ($generated) {
            $this->command?->warn("  Password : {$plainPassword} (harap segera ganti setelah login!)");
        } else {
            $this->command?->line("  Password : (sesuai DEV_SEED_PASSWORD di .env)");
        }
    }
}
