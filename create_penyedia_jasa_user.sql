-- Query untuk membuat user menjadi penyedia jasa
-- Ganti 'email@example.com' dengan email user yang ingin dijadikan penyedia jasa

-- 1. Lihat semua user yang ada
SELECT id, name, email, status FROM users;

-- 2. Update user tertentu menjadi penyedia jasa
-- UPDATE users SET status = 'penyedia_jasa' WHERE email = 'email@example.com';

-- 3. Atau buat user baru langsung sebagai penyedia jasa
-- INSERT INTO users (name, email, email_verified_at, password, status, created_at, updated_at) 
-- VALUES ('Test Penyedia', 'penyedia@test.com', NOW(), '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penyedia_jasa', NOW(), NOW());
-- Password: password

-- 4. Cek hasil
SELECT id, name, email, status FROM users WHERE status = 'penyedia_jasa';
