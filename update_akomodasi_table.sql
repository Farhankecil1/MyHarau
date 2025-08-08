-- SQL untuk update tabel akomodasi sesuai kebutuhan penyedia jasa
-- Database: test

USE test;

-- Backup tabel lama jika ada
-- RENAME TABLE akomodasis TO akomodasis_backup;

-- Drop dan recreate tabel akomodasis dengan struktur baru
DROP TABLE IF EXISTS akomodasis;

CREATE TABLE `akomodasis` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_akomodasi` varchar(255) NOT NULL,
  `kategori` enum('Hotel','Homestay','Villa','Penginapan','Guest House') NOT NULL,
  `deskripsi` text NOT NULL,
  `alamat` text NOT NULL,
  `harga_per_malam` decimal(12,2) NOT NULL,
  `fasilitas` text DEFAULT NULL,
  `kontak_person` varchar(255) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `email_kontak` varchar(255) NOT NULL,
  `kapasitas_tamu` int(11) NOT NULL,
  `jumlah_kamar` int(11) NOT NULL,
  `foto_utama` varchar(500) DEFAULT NULL,
  `foto_tambahan` json DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `kategori` (`kategori`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data untuk testing
INSERT INTO `akomodasis` (`user_id`, `nama_akomodasi`, `kategori`, `deskripsi`, `alamat`, `harga_per_malam`, `fasilitas`, `kontak_person`, `nomor_telepon`, `email_kontak`, `kapasitas_tamu`, `jumlah_kamar`, `status`, `created_at`, `updated_at`) VALUES
((SELECT id FROM users WHERE email = 'penyedia@test.com' LIMIT 1), 'Villa Bunga Melati', 'Villa', 'Villa nyaman dengan pemandangan gunung yang indah. Cocok untuk keluarga dan liburan bersama.', 'Jl. Bunga Melati No. 123, Harau, Lima Puluh Kota, Sumatera Barat', 750000.00, 'WiFi gratis, AC, TV, Kamar mandi dalam, Dapur lengkap, Parkir luas, Teras, View gunung', 'Budi Santoso', '081234567890', 'penyedia@test.com', 6, 3, 'pending', NOW(), NOW());

-- Create indexes for better performance
CREATE INDEX idx_akomodasi_status ON akomodasis(status);
CREATE INDEX idx_akomodasi_kategori ON akomodasis(kategori);
CREATE INDEX idx_akomodasi_user_id ON akomodasis(user_id);
CREATE INDEX idx_akomodasi_harga ON akomodasis(harga_per_malam);
