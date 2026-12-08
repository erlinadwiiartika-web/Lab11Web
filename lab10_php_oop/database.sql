CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NULL,
    status ENUM('Draft', 'Publish') DEFAULT 'Publish',
    tag VARCHAR(150) NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT INTO kategori (nama_kategori) VALUES ('Pemrograman'), ('Teknologi'), ('Tutorial');
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES 
('Pengenalan PHP OOP', 1, 'Publish', 'PHP, OOP', 'Object-Oriented Programming (OOP) memudahkan pengelolaan kode skala besar.'),
('Membangun Framework Modular', 3, 'Publish', 'MVC, Routing', 'Struktur modular memisahkan logika bisnis, tampilan, dan akses database.');
