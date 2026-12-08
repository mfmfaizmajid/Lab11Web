[README.md](https://github.com/user-attachments/files/36040604/README.md)
# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

- **Nama:** Mohamad Faiz Majid
- **NIM:** 312510338
- **Mata Kuliah:** Pemrograman Web
- **Program Studi:** S1 Teknik Informatika

---

## 1. Deskripsi Singkat
Proyek ini merupakan pengembangan lanjutan dari base project **Praktikum 10 (PHP OOP dan Framework Modular - `Lab10Web`)** dengan menambahkan fitur autentikasi (registrasi, login, logout), manajemen sesi PHP (`$_SESSION`), proteksi route pada front controller, halaman profil, serta pembatasan hak akses berbasis role (`Auth::requireRole('admin')`).

---

## 2. Struktur Direktori Proyek

```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php                  [UPDATED - session_start & proteksi route]
├── class/
│   ├── Database.php           [UPDATED - findUserByEmail & registerUser]
│   ├── Form.php
│   └── Auth.php               [BARU - check, user, requireLogin, requireRole]
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php         [DILINDUNGI LOGIN]
│   │   ├── ubah.php           [DILINDUNGI LOGIN]
│   │   └── hapus.php          [DILINDUNGI LOGIN]
│   ├── auth/                  [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/             [BARU]
│   │   └── index.php
│   ├── profil/                [BARU - Tugas Pengembangan]
│   │   └── index.php
│   └── admin/                 [BARU - Pengayaan Role Admin]
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php            [UPDATED - menu dinamis sesuai status login & role]
    └── footer.php
```

---

## 3. Konfigurasi Database & Perubahan Skema `users`

1. Pastikan file `config.php` sesuai dengan konfigurasi MySQL/MariaDB lokal:
   ```php
   $config = [
       'host' => 'localhost',
       'username' => 'root',
       'password' => '',
       'db_name' => 'latihan1'
   ];
   ```
2. Jalankan perintah SQL berikut pada database `latihan1` (atau import `database.sql`):
   ```sql
   ALTER TABLE users
   ADD COLUMN password_hash VARCHAR(255) NOT NULL,
   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
   ```
3. Struktur kolom tabel `users`:
   - `id` (`INT`, Primary Key, Auto Increment)
   - `nama` (`VARCHAR(100)`, Not Null)
   - `email` (`VARCHAR(100)`, Not Null, Unique)
   - `password_hash` (`VARCHAR(255)`, Not Null)
   - `role` (`VARCHAR(20)`, Not Null, Default `'user'`)

---

## 4. Daftar Route Aplikasi

| Route URL | File Modul | Akses / Proteksi | Keterangan |
| :--- | :--- | :--- | :--- |
| `/artikel/index` | `module/artikel/index.php` | Publik | Menampilkan daftar artikel |
| `/artikel/tambah` | `module/artikel/tambah.php` | Login (`Auth::requireLogin`) | Menambah artikel baru |
| `/artikel/ubah` | `module/artikel/ubah.php` | Login (`Auth::requireLogin`) | Mengubah data artikel |
| `/artikel/hapus` | `module/artikel/hapus.php` | Login (`Auth::requireLogin`) | Menghapus artikel |
| `/auth/register` | `module/auth/register.php` | Publik | Registrasi akun baru (`role = 'user'`) |
| `/auth/login` | `module/auth/login.php` | Publik | Autentikasi dan pembuatan sesi |
| `/auth/logout` | `module/auth/logout.php` | Publik / Login | Menghapus sesi dan cookie |
| `/dashboard/index` | `module/dashboard/index.php` | Login (`Auth::requireLogin`) | Halaman utama setelah login |
| `/profil/index` | `module/profil/index.php` | Login (`Auth::requireLogin`) | Menampilkan profil dari session |
| `/admin/kelola` | `module/admin/kelola.php` | Admin (`Auth::requireRole('admin')`) | Kelola daftar pengguna khusus admin |

---

## 5. Akun Uji (Tanpa Password Asli)

| Nama | Email | Role | Keterangan |
| :--- | :--- | :--- | :--- |
| Administrator | `admin@example.com` | `admin` | Diubah via query `UPDATE users SET role='admin'` |
| Mohamad Faiz Majid | `faiz.majid@example.com` | `user` | Didaftarkan melalui halaman `/auth/register` |

---

## 6. Langkah Menjalankan Aplikasi

1. Salin folder `Lab10Web` ke direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. Aktifkan layanan **Apache** (pastikan `mod_rewrite` aktif) dan **MySQL**.
3. Buat database `latihan1` di phpMyAdmin dan import file `database.sql`.
4. Buka browser dan akses `http://localhost/Lab10Web/auth/register` untuk mendaftarkan akun baru.
5. Login melalui `http://localhost/Lab10Web/auth/login` dan uji seluruh skenario route.
6. <img width="960" height="560" alt="01_struktur_direktori" src="https://github.com/user-attachments/assets/8a689b53-8f69-49a6-b921-06476ed6c99f" />
<img width="960" height="560" alt="03_hash_password_database" src="https://github.com/user-attachments/assets/df0d9de2-4e98-4669-8be8-c70abbe82a2e" />
<img width="960" height="560" alt="02_registrasi" src="https://github.com/user-attachments/assets/8aa28338-0f68-4962-9e96-227991fa3dfb" />
<img width="960" height="560" alt="07_pengujian_role_403" src="https://github.com/user-attachments/assets/d56482be-7160-4aa2-83c5-63a50a2ed0a4" />
<img width="960" height="560" alt="06_logout_dan_akses_tanpa_login" src="https://github.com/user-attachments/assets/e6435b17-8eb4-4e42-98c1-f7706f60068f" />
<img width="960" height="560" alt="05_dashboard" src="https://github.com/user-attachments/assets/de093446-3bea-4b1c-ba40-624fdc663d0f" />
<img width="960" height="560" alt="04_login" src="https://github.com/user-attachments/assets/8f9a988d-c591-4283-802f-2d62721d349e" />



