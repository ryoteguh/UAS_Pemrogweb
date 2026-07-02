-- ============================================================
-- Setup Database untuk Project UAS AdminLTE
-- Jalankan query ini di phpMyAdmin atau MySQL CLI
-- ============================================================

-- 1. Buat database
CREATE DATABASE IF NOT EXISTS db_toko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_toko;

-- 2. Tabel users
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100),
    status        VARCHAR(20) DEFAULT 'aktif'
);

-- 3. Tabel barang (Data Master untuk Project UAS)
CREATE TABLE IF NOT EXISTS barang (
    id_barang    INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang  VARCHAR(20)  NOT NULL UNIQUE,
    nama_barang  VARCHAR(100) NOT NULL,
    kategori     VARCHAR(50),
    harga        DECIMAL(15,2) DEFAULT 0,
    stok         INT DEFAULT 0,
    keterangan   TEXT
);

-- 4. Data contoh: user admin (password: admin123)
INSERT INTO users (username, password, nama_lengkap, status) VALUES
('admin', 'admin123', 'Administrator', 'aktif'),
('user1', 'user123',  'User Pertama',  'aktif')
ON DUPLICATE KEY UPDATE username=username;

-- 5. Data contoh: barang
INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, keterangan) VALUES
('BRG001', 'Laptop ASUS VivoBook', 'Elektronik',  7500000, 10, 'Laptop RAM 8GB SSD 512GB'),
('BRG002', 'Mouse Logitech M235',  'Aksesoris',    250000, 50, 'Mouse wireless 2.4GHz'),
('BRG003', 'Keyboard Mechanical',  'Aksesoris',    450000, 30, 'Keyboard gaming RGB'),
('BRG004', 'Monitor LG 24"',       'Elektronik',  2200000, 15, 'Monitor Full HD IPS'),
('BRG005', 'Headset Gaming',       'Aksesoris',    350000, 25, 'Headset dengan mic')
ON DUPLICATE KEY UPDATE kode_barang=kode_barang;
