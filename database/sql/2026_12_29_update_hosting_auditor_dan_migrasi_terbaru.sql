-- ============================================================================
-- SQL Update Hosting POS Ibekami (29 Des 2026)
-- Aman dijalankan di phpMyAdmin (MySQL 8 / MariaDB 10+) secara berulang (idempotent).
--
-- Cakupan:
--   1. Role baru "Auditor" (khusus Log Activity) + 1 akun default Auditor
--   2. Migrasi terbaru tim (26-28 Des 2026):
--      - Tabel stok_tinta_histories (Track Record Stok Tinta)
--      - Tambah opsi 'Owner' pada kolom spk.jenis_spk
--      - Tambah kolom spk.deskripsi (LONGTEXT NULL)
--
-- Catatan:
--   Fitur Customer Purchase Analytics & Urutan Sisa Belum Dibayar TIDAK
--   membutuhkan perubahan struktur tabel/kolom baru.
-- ============================================================================

-- 1. Pastikan kolom users.role menggunakan VARCHAR(50) agar mendukung role Developer & Auditor
ALTER TABLE `users`
    MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin';

-- 2. Tambah 1 akun khusus role Auditor untuk melihat Log Activity
--    Email    : auditor@ibekami.local
--    Password : AuditorIbekami2026!  (harap segera ganti setelah login via halaman Profile)
INSERT INTO `users` (`nama`, `email`, `password`, `nomor_telepon`, `role`, `status`, `created_at`, `updated_at`)
SELECT
    'Auditor Log Activity',
    'auditor@ibekami.local',
    '$2y$10$XROE.h42yrWwGWRolTsG.e6xosCsyv2ZdatNYqaCNFhi4QAkgWhcu',
    '-',
    'Auditor',
    'Aktif',
    NOW(),
    NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM `users` WHERE `email` = 'auditor@ibekami.local'
);

-- 3. Tabel stok_tinta_histories (Migrasi 2026_12_26_000001)
CREATE TABLE IF NOT EXISTS `stok_tinta_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `barang_id` BIGINT UNSIGNED NOT NULL,
    `kode_barang` VARCHAR(100) NULL DEFAULT NULL,
    `nama_tinta` VARCHAR(255) NOT NULL,
    `stok_lama` INT NULL DEFAULT NULL,
    `stok_baru` INT NOT NULL DEFAULT 0,
    `selisih` INT NOT NULL DEFAULT 0,
    `satuan` VARCHAR(50) NOT NULL DEFAULT 'Pcs',
    `harga_modal` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    `harga_jual` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    `action` VARCHAR(30) NOT NULL DEFAULT 'updated',
    `keterangan` VARCHAR(255) NULL DEFAULT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `user_name` VARCHAR(150) NULL DEFAULT NULL,
    `user_role` VARCHAR(50) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `stok_tinta_histories_barang_id_index` (`barang_id`),
    KEY `stok_tinta_histories_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Pastikan kolom spk.jenis_spk ada dan mendukung opsi 'Owner' (Migrasi 2026_12_28_000001)
SET @jenis_spk_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'spk'
      AND COLUMN_NAME = 'jenis_spk'
);
SET @sql_jenis_spk := IF(
    @jenis_spk_exists > 0,
    'ALTER TABLE `spk` MODIFY COLUMN `jenis_spk` ENUM(''Produksi'', ''Pengrajin'', ''Owner'') NOT NULL DEFAULT ''Produksi''',
    'ALTER TABLE `spk` ADD COLUMN `jenis_spk` ENUM(''Produksi'', ''Pengrajin'', ''Owner'') NOT NULL DEFAULT ''Produksi'''
);
PREPARE stmt_jenis_spk FROM @sql_jenis_spk;
EXECUTE stmt_jenis_spk;
DEALLOCATE PREPARE stmt_jenis_spk;

-- 5. Tambah kolom spk.deskripsi jika belum ada (Migrasi 2026_12_28_000002)
SET @col_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'spk'
      AND COLUMN_NAME = 'deskripsi'
);
SET @sql_add_deskripsi := IF(
    @col_exists = 0,
    'ALTER TABLE `spk` ADD COLUMN `deskripsi` LONGTEXT NULL AFTER `lain`',
    'SELECT ''Kolom spk.deskripsi sudah ada'' AS info'
);
PREPARE stmt_add_deskripsi FROM @sql_add_deskripsi;
EXECUTE stmt_add_deskripsi;
DEALLOCATE PREPARE stmt_add_deskripsi;
