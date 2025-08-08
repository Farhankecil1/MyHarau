-- Script untuk cek dan tambah kolom yang belum ada di tabel akomodasis
USE test;

-- Cek struktur tabel saat ini
DESCRIBE akomodasis;

-- Tambah kolom yang belum ada satu per satu
-- Skip jika error "Duplicate column name"

-- 1. Tambah status jika belum ada
ALTER TABLE akomodasis ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending';

-- 2. Tambah jenis_penginapan jika belum ada
ALTER TABLE akomodasis ADD COLUMN `jenis_penginapan` VARCHAR(50) NULL;

-- 3. Tambah kamar_tersedia jika belum ada
ALTER TABLE akomodasis ADD COLUMN `kamar_tersedia` INT NULL;

-- 4. Tambah jenis_kendaraan jika belum ada
ALTER TABLE akomodasis ADD COLUMN `jenis_kendaraan` VARCHAR(50) NULL;

-- 5. Tambah unit_tersedia jika belum ada
ALTER TABLE akomodasis ADD COLUMN `unit_tersedia` INT NULL;

-- 6. Cek apakah foreign key sudah ada, jika belum tambahkan
-- ALTER TABLE akomodasis ADD CONSTRAINT `fk_akomodasis_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- 7. Cek hasil akhir
DESCRIBE akomodasis;
