-- Buat database
CREATE DATABASE IF NOT EXISTS db_penyewaan_buku;
USE db_penyewaan_buku;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel buku (dengan kolom gambar)
CREATE TABLE IF NOT EXISTS buku (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100),
    tahun INT(4),
    stok INT(11) DEFAULT 1,
    harga_sewa_per_hari INT(11) DEFAULT 5000,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    buku_id INT(11) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    tanggal_pengembalian_aktual DATE,
    total_harga INT(11),
    denda INT(11) DEFAULT 0,
    status ENUM('pending', 'disetujui', 'dikembalikan') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
);

-- Insert data admin (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert data user biasa (password: user123)
INSERT INTO users (username, email, password, role) VALUES
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Insert contoh data buku
INSERT INTO buku (judul, pengarang, penerbit, tahun, stok, harga_sewa_per_hari, gambar) VALUES
('Pemrograman PHP Dasar', 'Andi Wijaya', 'Penerbit Buku', 2024, 5, 5000, NULL),
('Belajar MySQL', 'Budi Santoso', 'Penerbit Buku', 2023, 3, 5000, NULL),
('Web Programming', 'Citra Dewi', 'Penerbit Buku', 2024, 4, 5000, NULL),
('JavaScript untuk Pemula', 'Dian Sastro', 'Penerbit Buku', 2023, 6, 5000, NULL),
('Laravel Framework', 'Eko Prasetyo', 'Penerbit Buku', 2024, 2, 5000, NULL);