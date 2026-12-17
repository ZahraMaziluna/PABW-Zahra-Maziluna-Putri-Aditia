CREATE DATABASE IF NOT EXISTS kampus DEFAULT CHARACTER SET utf8mb4;
USE kampus;

CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  nim VARCHAR(10) NOT NULL,
  email VARCHAR(50) NOT NULL,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori_wisata (
  kategori_id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE,
  deskripsi VARCHAR(500) NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori_wisata (nama_kategori, deskripsi) VALUES
  ('Budaya & Sejarah', 'Cagar budaya, keraton, museum, dan situs bersejarah Kota Yogyakarta'),
  ('Kampung Wisata', 'Destinasi alternatif berbasis komunitas lokal dan kerajinan rakyat');
