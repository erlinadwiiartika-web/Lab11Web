# Lab10Web (`lab10_php_oop`) - Praktikum 11: Autentikasi dan Manajemen Sesi PHP

**Identitas Mahasiswa:**
- **Nama:** Erlina Dwi Artika
- **NIM:** 312510039
- **Kelas:** I252A
- **Mata Kuliah:** Pemrograman Web

## Deskripsi Project
Kelanjutan dari base project Praktikum 10 (`lab10_php_oop`) dengan menambahkan fitur autentikasi pengguna (`register`, `login`, `logout`), manajemen sesi (`$_SESSION`), proteksi route perubahan data artikel dan kategori, halaman `dashboard`, halaman `profil`, serta otorisasi berbasis `role` (`user` dan `admin`).

## Struktur Direktori
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php              [BARU]
├── latihan/
│   ├── mobil.php
│   ├── latihan1_mahasiswa.php
│   ├── latihan2_form.php
│   ├── latihan3_db_test.php
│   └── latihan_pengayaan_produk.php
├── module/
│   ├── artikel/ (index.php, tambah.php, ubah.php, hapus.php)
│   ├── kategori/ (index.php, tambah.php, ubah.php, hapus.php)
│   ├── auth/                 [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/            [BARU]
│   │   └── index.php
│   ├── profil/               [BARU]
│   │   └── index.php
│   └── admin/                [BARU]
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Konfigurasi Database & Skema `users`
- **Database:** `latihan_oop` (sesuai `config.php`)
- **Skema Tabel `users`:**
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

## Daftar Route Aplikasi
- `/lab10_php_oop/artikel/index` : Daftar artikel (Publik)
- `/lab10_php_oop/artikel/tambah`, `ubah`, `hapus` : CRUD artikel (Wajib Login)
- `/lab10_php_oop/kategori/index` : Daftar kategori (Publik)
- `/lab10_php_oop/kategori/tambah`, `ubah`, `hapus` : CRUD kategori (Wajib Login)
- `/lab10_php_oop/auth/register` : Registrasi akun baru (`role` default `user`)
- `/lab10_php_oop/auth/login` : Login pengguna
- `/lab10_php_oop/auth/logout` : Logout & hapus session
- `/lab10_php_oop/dashboard/index` : Dashboard pengguna (Wajib Login)
- `/lab10_php_oop/profil/index` : Profil pengguna dari session (Wajib Login)
- `/lab10_php_oop/admin/kelola` : Kelola pengguna (Khusus Role `admin`)

## Akun Uji
- **User Biasa:** `erlina@example.com` (Role: `user`) — *Password disimpan sebagai hash Bcrypt (`$2y$...`).*
- **Admin:** `admin@example.com` (Role: `admin`) — *Diatur melalui phpMyAdmin: `UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';`*

## Langkah Menjalankan Aplikasi
1. Ekstrak folder `lab10_php_oop` ke dalam `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan **Apache** dan **MySQL**.
3. Import `database.sql` ke database `latihan_oop` melalui phpMyAdmin.
4. Buka `http://localhost/lab10_php_oop/auth/login`.
