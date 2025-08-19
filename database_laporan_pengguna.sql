-- database_laporan_pengguna.sql

CREATE DATABASE IF NOT EXISTS db_bullying;
USE db_bullying;

-- Tabel laporan
CREATE TABLE IF NOT EXISTS laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isi_laporan TEXT NOT NULL,
    waktu_lapor DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('baru', 'diproses', 'selesai') DEFAULT 'baru'
);

