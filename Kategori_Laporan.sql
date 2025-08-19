-- Buat tabel kategori (kalau belum ada)
CREATE TABLE IF NOT EXISTS Kategori_Laporan (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Hapus isi lama (supaya tidak dobel)
TRUNCATE TABLE Kategori_Laporan;

-- Masukkan kategori default
INSERT INTO Kategori_Laporan (nama) VALUES 
('Verbal'),
('Nonverbal'),
('Keduanya');
