-- Import file ini lewat phpMyAdmin (menu Import), atau jalankan isinya di tab SQL.
CREATE DATABASE IF NOT EXISTS db_toko CHARACTER SET utf8mb4;
USE db_toko;

CREATE TABLE IF NOT EXISTS users (
    id_user  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama     VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS produk (
    id_produk   INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20)  NOT NULL UNIQUE,
    nama_produk VARCHAR(100) NOT NULL,
    harga       INT UNSIGNED NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Login: username admin, password admin123
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$ThpTxE.aCoBeHB7KyrpatuWnOteRHLuidXtMNAvfhSygI0weHBJ0.', 'Muhammad Cakra Rizki');

INSERT INTO produk (kode_produk, nama_produk, harga) VALUES
('BRS-001', 'Beras Premium 5 kg', 68000),
('MYK-001', 'Minyak Goreng 2 L', 38000),
('GLA-001', 'Gula Pasir 1 kg', 17500),
('TLR-001', 'Telur Ayam 1 kg', 29000),
('KPI-001', 'Kopi Bubuk 200 g', 24000);
