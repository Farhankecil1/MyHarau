-- Script untuk tambah kolom yang belum ada saja
-- Skip kolom yang sudah ada

USE test;

-- Cek struktur tabel dulu
DESCRIBE akomodasis;

-- Tambah kolom satu per satu (skip jika sudah ada)

-- 1. Tambah jenis_penginapan jika belum ada
ALTER TABLE akomodasis ADD COLUMN `jenis_penginapan` VARCHAR(50) NULL;

-- 2. Tambah kamar_tersedia jika belum ada
ALTER TABLE akomodasis ADD COLUMN `kamar_tersedia` INT NULL;

-- 3. Tambah jenis_kendaraan jika belum ada
ALTER TABLE akomodasis ADD COLUMN `jenis_kendaraan` VARCHAR(50) NULL;

-- 4. Tambah unit_tersedia jika belum ada
ALTER TABLE akomodasis ADD COLUMN `unit_tersedia` INT NULL;

-- Cek hasil akhir
DESCRIBE akomodasis;
