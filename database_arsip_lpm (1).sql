-- Database Pusat Arsip Dokumen LPM IAIMA Jambi
-- Sesuai struktur tabel yang digunakan aplikasi arsip_lpm.
CREATE DATABASE IF NOT EXISTS arsip_lpm
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE arsip_lpm;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL DEFAULT 'Administrator',
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS documents (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(50) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  kategori VARCHAR(100) NOT NULL,
  tanggal DATE DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Tersimpan',
  file_pdf VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;


-- Akun admin awal: username admin, password admin123
INSERT INTO users (username, password, nama_lengkap)
VALUES ('admin', '$2y$12$OQIeP1oHr.5juvQyxCsnHuIOodyR1Qpp04QQKoYAiI0bGDsARyn82', 'Administrator LPM')
ON DUPLICATE KEY UPDATE username = VALUES(username);
