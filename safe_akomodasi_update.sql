-- Script aman untuk update tabel akomodasis
-- Jalankan satu per satu, skip jika ada error "column already exists"

USE test;

-- 1. Tambah user_id
ALTER TABLE akomodasis ADD COLUMN `user_id` bigint(20) UNSIGNED NULL AFTER `id`;

-- 2. Tambah status
ALTER TABLE akomodasis ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending';

-- 3. Tambah jenis_penginapan
ALTER TABLE akomodasis ADD COLUMN `jenis_penginapan` VARCHAR(50) NULL;

-- 4. Tambah kamar_tersedia
ALTER TABLE akomodasis ADD COLUMN `kamar_tersedia` INT NULL;

-- 5. Tambah jenis_kendaraan
ALTER TABLE akomodasis ADD COLUMN `jenis_kendaraan` VARCHAR(50) NULL;

-- 6. Tambah unit_tersedia
ALTER TABLE akomodasis ADD COLUMN `unit_tersedia` INT NULL;

-- 7. Tambah foreign key (jalankan terakhir)
ALTER TABLE akomodasis ADD CONSTRAINT `fk_akomodasis_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- 8. Cek hasil
DESCRIBE akomodasis;
