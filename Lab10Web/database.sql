-- Skema Database Praktikum 11 (Integrasi Autentikasi & Manajemen Sesi)
CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel users sudah ada dari Praktikum 10, jalankan query berikut:
-- ALTER TABLE users
-- ADD COLUMN password_hash VARCHAR(255) NOT NULL,
-- ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATE DEFAULT (CURRENT_DATE)
);

-- Contoh pengubahan role menjadi admin melalui phpMyAdmin/SQL:
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
