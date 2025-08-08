-- Tambah kolom yang missing ke tabel akomodasis
-- Jalankan satu per satu jika ada error "Duplicate column"

USE test;

-- Tambah kolom yang dibutuhkan untuk form akomodasi
ALTER TABLE akomodasis ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending';
ALTER TABLE akomodasis ADD COLUMN `jenis_penginapan` VARCHAR(50) NULL;
ALTER TABLE akomodasis ADD COLUMN `kamar_tersedia` INT NULL;
ALTER TABLE akomodasis ADD COLUMN `jenis_kendaraan` VARCHAR(50) NULL;
ALTER TABLE akomodasis ADD COLUMN `unit_tersedia` INT NULL;

-- Cek hasil
DESCRIBE akomodasis;
