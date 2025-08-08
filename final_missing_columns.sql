-- Script untuk tambah hanya kolom yang benar-benar missing
-- Berdasarkan error sebelumnya, yang missing adalah kamar_tersedia

USE test;

-- Cek struktur tabel dulu
DESCRIBE akomodasis;

-- Tambah hanya kolom yang missing berdasarkan error
-- Error: Unknown column 'kamar_tersedia'
ALTER TABLE akomodasis ADD COLUMN `kamar_tersedia` INT NULL;

-- Cek apakah unit_tersedia juga missing
ALTER TABLE akomodasis ADD COLUMN `unit_tersedia` INT NULL;

-- Cek hasil akhir
DESCRIBE akomodasis;
