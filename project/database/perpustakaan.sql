-- Database: db_perpustakaan
CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

-- Hapus tabel jika sudah ada (urutan memperhatikan foreign key)
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS kategori;

-- 1. Tabel Kategori Buku
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    rak VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 2. Tabel Buku (FK -> kategori.id)
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun_terbit INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    kategori_id INT NOT NULL,
    CONSTRAINT fk_buku_kategori
        FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Tabel Anggota Perpustakaan
CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL
) ENGINE=InnoDB;

-- 4. Tabel Peminjaman (FK -> anggota.id, FK -> buku.id)
CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anggota_id INT NOT NULL,
    buku_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('Dipinjam', 'Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
    CONSTRAINT fk_peminjaman_anggota
        FOREIGN KEY (anggota_id) REFERENCES anggota(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_peminjaman_buku
        FOREIGN KEY (buku_id) REFERENCES buku(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Seed Data Kategori
INSERT INTO kategori (nama_kategori, rak) VALUES
('Pemrograman & Teknologi', 'Rak A-01'),
('Fiksi & Sastra', 'Rak B-02'),
('Sains & Matematika', 'Rak C-01'),
('Sejarah & Budaya', 'Rak D-03');

-- Seed Data Buku
INSERT INTO buku (judul, penulis, tahun_terbit, stok, kategori_id) VALUES
('Clean Code', 'Robert C. Martin', 2008, 5, 1),
('Laskar Pelangi', 'Andrea Hirata', 2005, 8, 2),
('A Brief History of Time', 'Stephen Hawking', 1988, 4, 3),
('Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 6, 2),
('Design Patterns', 'Erich Gamma', 1994, 3, 1);

-- Seed Data Anggota
INSERT INTO anggota (nama, email, telepon, alamat) VALUES
('Rina Kusuma', 'rina.kusuma@email.com', '081234567890', 'Jl. Merdeka No. 12, Bandung'),
('Budi Santoso', 'budi.santoso@email.com', '082198765432', 'Jl. Setiabudi No. 45, Bandung'),
('Siti Aminah', 'siti.aminah@email.com', '085611223344', 'Jl. Dago No. 88, Bandung'),
('Dimas Pratama', 'dimas.pratama@email.com', '087755667788', 'Jl. Riau No. 21, Bandung');

-- Seed Data Peminjaman
INSERT INTO peminjaman (anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status) VALUES
(1, 1, '2026-12-01', NULL, 'Dipinjam'),
(2, 2, '2026-11-25', '2026-12-02', 'Dikembalikan'),
(3, 3, '2026-12-04', NULL, 'Dipinjam'),
(4, 4, '2026-12-06', NULL, 'Dipinjam');
