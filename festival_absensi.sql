-- festival_absensi.sql
-- Struktur database untuk sistem absensi QR kamu
-- Versi update: 24 Oktober 2025

CREATE DATABASE IF NOT EXISTS festival_absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE festival_absensi;

-- -------------------------
-- 1. TABEL PESERTA
-- -------------------------
CREATE TABLE IF NOT EXISTS peserta (
  id INT AUTO_INCREMENT PRIMARY KEY,
  qr_code VARCHAR(255) NOT NULL,
  nama_sekolah VARCHAR(255) NOT NULL,
  nama_pembina VARCHAR(255),
  kategori VARCHAR(100),
  jumlah_peserta INT DEFAULT 0,
  asal VARCHAR(255),
  liaison_officer VARCHAR(255),
  status_hadir TINYINT(1) DEFAULT 0,
  attendance_time DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- 2. TABEL DONATUR
-- -------------------------
CREATE TABLE IF NOT EXISTS donatur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_urut VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(255) NOT NULL,
  kategori VARCHAR(100) DEFAULT NULL,
  qr_code VARCHAR(255) DEFAULT NULL,
  status_hadir TINYINT(1) DEFAULT 0,
  attendance_time DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- 3. OPSIONAL: USER ADMIN
-- -------------------------
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambahkan admin default (bisa login di panel admin)
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$KqJ9RSc/9H5tFQ6XQp2s6uI7IM1Wea3G8I1HD2fX2fQ7TkxM8Xy9m'); 
-- password = admin123 (bisa diubah nanti)

-- -------------------------
-- 4. INDEX & RELATION (kalau perlu di future)
-- -------------------------
ALTER TABLE donatur ADD INDEX idx_no_urut (no_urut);
ALTER TABLE peserta ADD INDEX idx_qr_code (qr_code);
