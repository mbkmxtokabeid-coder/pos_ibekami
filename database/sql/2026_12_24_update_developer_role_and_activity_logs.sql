-- ============================================================================
-- Migration SQL Update (2026-12-24)
-- Proyek : Ibekami Invoice System
-- Tujuan :
--   1. Mengubah kolom `users`.`role` menjadi VARCHAR(50) NOT NULL DEFAULT 'Admin'
--      agar mendukung role `Developer`, `Magang`, `AdminTKB`, dll.
--   2. Mengubah kolom `activity_logs`.`subject_id` menjadi VARCHAR(64) NULL
--      agar mendukung pencatatan log untuk model ber-UUID (`Vendor`, `Pembelian`).
--   3. Mencatat kedua migrasi ke tabel `migrations` (aman / idempotent).
--
-- Aman dijalankan ulang di phpMyAdmin / MySQL 5.7+ / MariaDB 10.3+.
-- ============================================================================

-- 1. Ubah kolom `role` pada tabel `users`
ALTER TABLE `users`
    MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin';

-- 2. Ubah kolom `subject_id` pada tabel `activity_logs`
ALTER TABLE `activity_logs`
    MODIFY COLUMN `subject_id` VARCHAR(64) NULL DEFAULT NULL;

-- 3. Catat migrasi ke tabel `migrations` (tanpa duplikat)
SET @next_batch := (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_24_000001_alter_role_column_on_users_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_24_000001_alter_role_column_on_users_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_24_000002_alter_subject_id_on_activity_logs_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_24_000002_alter_subject_id_on_activity_logs_table'
);

-- ============================================================================
-- 4. (OPSIONAL) Buat / Update akun Developer awal
--    Lebih disarankan lewat terminal:
--      php artisan db:seed --class=DeveloperSeeder
--    Atau hapus tanda komentar (--) di bawah setelah mengganti email & hash bcrypt.
--    Cara membuat hash bcrypt di terminal Laravel:
--      php -r "echo password_hash('PasswordKuatAnda', PASSWORD_BCRYPT) . PHP_EOL;"
-- ============================================================================

-- INSERT INTO `users` (`nama`, `email`, `password`, `nomor_telepon`, `role`, `status`, `created_at`, `updated_at`)
-- SELECT 'Developer Ibekami', 'developer@ibekami.com', '$2y$10$GANTI_DENGAN_HASH_BCRYPT_PASSWORD_ANDA', '-', 'Developer', 'Aktif', NOW(), NOW()
-- WHERE NOT EXISTS (
--     SELECT 1 FROM `users` WHERE `email` = 'developer@ibekami.com'
-- );

-- Jika akun email tersebut sudah ada dan hanya ingin dinaikkan ke role Developer:
-- UPDATE `users` SET `role` = 'Developer', `status` = 'Aktif', `updated_at` = NOW()
-- WHERE `email` = 'developer@ibekami.com';

-- ============================================================================
-- 5. (OPSIONAL) Cek hasil perubahan setelah import
-- ============================================================================
-- SHOW COLUMNS FROM `users` WHERE Field = 'role';
-- SHOW COLUMNS FROM `activity_logs` WHERE Field = 'subject_id';
-- SELECT * FROM `migrations` WHERE `migration` LIKE '2026_12_24_%';
