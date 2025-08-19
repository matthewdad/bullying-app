-- database_bullying.sql
CREATE DATABASE IF NOT EXISTS db_bullying;
USE db_bullying;

CREATE TABLE Pengguna (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengguna VARCHAR(50) NOT NULL UNIQUE,
    kata_sandi VARCHAR(255) NOT NULL,
    peran ENUM('siswa', 'guru') NOT NULL
);

CREATE TABLE Kategori_Laporan (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE Laporan (
    id_laporan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_kategori INT,
    deskripsi TEXT NOT NULL,
    status ENUM('baru', 'diproses', 'selesai') DEFAULT 'baru',
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES Pengguna(id_user),
    FOREIGN KEY (id_kategori) REFERENCES Kategori_Laporan(id_kategori)
);

CREATE TABLE Tanggapan (
    id_tanggapan INT AUTO_INCREMENT PRIMARY KEY,
    id_laporan INT,
    id_user INT,
    pesan TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_laporan) REFERENCES Laporan(id_laporan),
    FOREIGN KEY (id_user) REFERENCES Pengguna(id_user)
);
