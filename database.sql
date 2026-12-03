CREATE DATABASE IF NOT EXISTS db_latihan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_latihan;

-- Tabel utama dari Lab9Web
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (id, nama, email) VALUES
(1, 'Rina Marlina', 'rina@example.com'),
(2, 'Budi Santoso', 'budi@example.com');

-- Tabel tambahan untuk Modul Artikel & Kategori (Pengayaan Praktikum 10)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    keterangan TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO kategori (id, nama_kategori, keterangan) VALUES
(1, 'Pemrograman Web', 'Artikel seputar PHP, HTML, CSS, dan JavaScript'),
(2, 'Basis Data', 'Materi MySQL, SQL Query, dan Desain Database');

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NULL,
    judul VARCHAR(200) NOT NULL,
    status ENUM('Draft', 'Published') DEFAULT 'Published',
    tag VARCHAR(150) NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT IGNORE INTO artikel (id, kategori_id, judul, status, tag, isi) VALUES
(1, 1, 'Pengenalan PHP OOP dan Framework Modular', 'Published', 'PHP, OOP, MVC', 'Object-Oriented Programming mempermudah pengelolaan kode aplikasi skala menengah hingga besar dengan memisahkan class library, template, dan modul.');
