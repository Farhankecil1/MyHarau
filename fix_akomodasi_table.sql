-- SQL untuk menambahkan field ke tabel akomodasis yang sudah ada
-- Database: test (TIDAK DROP TABEL)

USE test;

-- Cek struktur tabel saat ini
DESCRIBE akomodasis;

-- Tambah field user_id (untuk menghubungkan dengan penyedia jasa)
ALTER TABLE akomodasis 
ADD COLUMN `user_id` bigint(20) UNSIGNED NULL AFTER `id`;

-- Tambah field status untuk approval admin
ALTER TABLE akomodasis 
ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending';

-- Tambah field khusus penginapan
ALTER TABLE akomodasis 
ADD COLUMN `jenis_penginapan` VARCHAR(50) NULL;

ALTER TABLE akomodasis 
ADD COLUMN `kamar_tersedia` INT NULL;

-- Tambah field khusus kendaraan
ALTER TABLE akomodasis 
ADD COLUMN `jenis_kendaraan` VARCHAR(50) NULL;

ALTER TABLE akomodasis 
ADD COLUMN `unit_tersedia` INT NULL;

-- Tambah foreign key constraint
ALTER TABLE akomodasis 
ADD CONSTRAINT `fk_akomodasis_user_id` 
FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- Tambah index untuk performa
CREATE INDEX IF NOT EXISTS idx_akomodasi_user_id ON akomodasis(user_id);
CREATE INDEX IF NOT EXISTS idx_akomodasi_status ON akomodasis(status);

-- Verifikasi struktur setelah update
DESCRIBE akomodasis;

-- Update data yang sudah ada (set user_id untuk testing)
UPDATE akomodasis SET user_id = (SELECT id FROM users WHERE email = 'penyedia@test.com' LIMIT 1) WHERE user_id IS NULL;

SELECT * FROM akomodasis LIMIT 5;
