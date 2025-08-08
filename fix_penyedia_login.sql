-- Fix Login Penyedia Jasa - Database: test
-- Jalankan script ini di phpMyAdmin atau mysql

USE test;

-- 1. Pastikan kolom status ada di tabel users
ALTER TABLE `users` 
ADD COLUMN `status` ENUM('user', 'admin', 'penyedia_jasa') NOT NULL DEFAULT 'user' 
AFTER `email_verified_at`;

-- 2. Hapus user test yang mungkin konflik
DELETE FROM users WHERE email IN ('penyedia@test.com', 'admin@test.com', 'user@test.com');

-- 3. Insert user penyedia jasa dengan password yang sudah ditest
-- Password: password123 (hash Laravel default)
INSERT INTO `users` (`name`, `email`, `password`, `status`, `email_verified_at`, `created_at`, `updated_at`) VALUES
('Penyedia Jasa Test', 'penyedia@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penyedia_jasa', NOW(), NOW(), NOW());

-- 4. Insert user admin dan user biasa juga
INSERT INTO `users` (`name`, `email`, `password`, `status`, `email_verified_at`, `created_at`, `updated_at`) VALUES
('Admin Test', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW(), NOW()),
('User Test', 'user@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NOW(), NOW(), NOW());

-- 5. Verifikasi data yang sudah diinsert
SELECT id, name, email, status FROM users WHERE status = 'penyedia_jasa';

-- 6. Tampilkan struktur tabel untuk memastikan
SHOW COLUMNS FROM users;
