# Implementasi Fitur Penyedia Jasa - Skerisip

## Deskripsi
Implementasi sistem multi-user dengan status: `user`, `admin`, dan `penyedia_jasa`. Fitur ini memungkinkan penyedia jasa untuk mendaftar, login, dan mengelola jasa mereka melalui dashboard khusus.

## Struktur Database

### 1. Update Tabel Users
```sql
ALTER TABLE `users` 
ADD COLUMN `status` ENUM('user', 'admin', 'penyedia_jasa') NOT NULL DEFAULT 'user' AFTER `role_id`;
```

### 2. Tabel Jasa Penyedia
```sql
CREATE TABLE `jasa_penyedia` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_jasa` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `fasilitas` text DEFAULT NULL,
  `syarat_ketentuan` text DEFAULT NULL,
  `status_verifikasi` ENUM('pending', 'disetujui', 'ditolak') NOT NULL DEFAULT 'pending',
  `keterangan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
);
```

### 3. Tabel Foto Jasa
```sql
CREATE TABLE `jasa_foto` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jasa_id` bigint(20) UNSIGNED NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(500) NOT NULL,
  `is_primary` boolean DEFAULT FALSE,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`jasa_id`) REFERENCES `jasa_penyedia` (`id`) ON DELETE CASCADE
);
```

## Fitur yang Diimplementasikan

### 1. Sistem Autentikasi Penyedia Jasa
- **Login**: `/penyedia-jasa/login`
- **Register**: `/penyedia-jasa/register`
- **Logout**: `/penyedia-jasa/logout`

### 2. Dashboard Penyedia Jasa
- **URL**: `/penyedia-jasa/dashboard`
- **Fitur**: 
  - Statistik jasa (total, pending, disetujui, ditolak)
  - Quick actions
  - Welcome message
  - Informasi dan tips

### 3. Manajemen Jasa
- **List Jasa**: `/penyedia-jasa/jasa`
- **Tambah Jasa**: `/penyedia-jasa/jasa/create`
- **Detail Jasa**: `/penyedia-jasa/jasa/{id}`
- **Edit Jasa**: `/penyedia-jasa/jasa/{id}/edit`
- **Hapus Jasa**: `/penyedia-jasa/jasa/{id}` (DELETE)

### 4. Upload Multiple Foto
- Support upload 1-5 foto per jasa
- Foto pertama otomatis menjadi foto utama
- Validasi ukuran maksimal 2MB per foto
- Format yang didukung: JPEG, PNG, JPG, GIF

## Struktur File

### Controllers
```
app/Http/Controllers/PenyediaJasa/
├── AuthController.php          # Autentikasi penyedia jasa
├── DashboardController.php     # Dashboard penyedia jasa
└── JasaController.php          # CRUD jasa
```

### Models
```
app/Models/
├── JasaPenyedia.php           # Model jasa penyedia
├── JasaFoto.php               # Model foto jasa
└── User.php                   # Updated dengan relationship
```

### Middleware
```
app/Http/Middleware/
└── PenyediaJasaMiddleware.php # Middleware akses penyedia jasa
```

### Views
```
resources/views/penyedia-jasa/
├── layouts/
│   ├── app.blade.php          # Layout dashboard
│   └── auth.blade.php         # Layout autentikasi
├── auth/
│   ├── login.blade.php        # Halaman login
│   └── register.blade.php     # Halaman register
├── jasa/
│   ├── index.blade.php        # List jasa
│   ├── create.blade.php       # Form tambah jasa
│   ├── show.blade.php         # Detail jasa
│   └── edit.blade.php         # Form edit jasa
└── dashboard.blade.php        # Dashboard utama
```

### Migrations
```
database/migrations/
└── 2025_07_20_000001_create_penyedia_jasa_tables.php
```

## Cara Instalasi

### 1. Jalankan Migration
```bash
php artisan migrate
```

### 2. Jalankan Seeder (Opsional)
```bash
php artisan db:seed --class=PenyediaJasaSeeder
```

### 3. Setup Storage Link
```bash
php artisan storage:link
```

### 4. Set Permissions untuk Storage
```bash
chmod -R 775 storage/
chmod -R 775 public/storage/
```

## Akun Test

### Admin
- **Email**: admin@test.com
- **Password**: password123
- **Status**: admin

### User
- **Email**: user@test.com
- **Password**: password123
- **Status**: user

### Penyedia Jasa
- **Email**: penyedia@test.com
- **Password**: password123
- **Status**: penyedia_jasa

## Validasi dan Keamanan

### 1. Middleware
- `penyedia_jasa`: Memastikan hanya user dengan status penyedia_jasa yang bisa akses
- `auth`: Memastikan user sudah login

### 2. Validasi Form
- Nama jasa: Required, max 255 karakter
- Kategori: Required, dalam pilihan yang ditentukan
- Deskripsi: Required, text
- Harga: Required, numeric, minimal 0
- Alamat: Required, max 255 karakter
- Telepon: Required, max 20 karakter
- Email: Required, format email valid
- Foto: Required saat create, maksimal 5 foto, ukuran maksimal 2MB per foto

### 3. File Upload Security
- Validasi tipe file (hanya gambar)
- Validasi ukuran file
- File disimpan dengan nama unik
- Path file di-sanitize

## Status Verifikasi Jasa

### 1. Pending
- Status default saat jasa baru dibuat
- Menunggu verifikasi admin
- Bisa diedit oleh penyedia jasa

### 2. Disetujui
- Jasa telah diverifikasi dan disetujui admin
- Tidak bisa diedit oleh penyedia jasa
- Tampil untuk publik

### 3. Ditolak
- Jasa ditolak oleh admin
- Bisa diedit oleh penyedia jasa
- Admin bisa memberikan keterangan penolakan

## Catatan Penting

1. **Multi-user System**: Sistem menggunakan field `status` pada tabel users untuk membedakan role
2. **Auto Registration**: User baru yang mendaftar otomatis mendapat status `user`
3. **File Storage**: Foto jasa disimpan di `storage/app/public/jasa_penyedia/`
4. **Responsive Design**: Semua halaman responsive menggunakan Bootstrap 5
5. **DataTables**: List jasa menggunakan DataTables untuk pagination dan pencarian
6. **Validation**: Semua form memiliki client-side dan server-side validation

## Next Steps (Untuk Nomor 2)

Setelah implementasi penyedia jasa selesai, langkah selanjutnya adalah:

1. **Update Dashboard Admin**: 
   - Hapus fitur tambah submission
   - Tambah fitur verifikasi jasa penyedia (approve/reject)
   - Tampilkan list jasa yang menunggu verifikasi

2. **Admin Jasa Controller**: 
   - Controller untuk admin mengelola verifikasi jasa
   - Fungsi approve, reject dengan keterangan
   - View list jasa yang perlu diverifikasi

3. **Notification System**: 
   - Notifikasi untuk penyedia jasa saat jasa diverifikasi
   - Email notification (opsional)
