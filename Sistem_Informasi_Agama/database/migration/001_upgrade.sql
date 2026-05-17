-- =====================================================
-- Migration: upgrade ke v2 (multi-role, absensi QR, pengeluaran, activity log)
-- Jalankan SETELAH db_musholla.sql terpasang.
-- Aman dijalankan berulang (IF NOT EXISTS).
-- =====================================================
USE db_musholla;

-- 1) ROLES master
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_role VARCHAR(50) NOT NULL UNIQUE,
    deskripsi VARCHAR(255)
) ENGINE=InnoDB;

INSERT IGNORE INTO roles (id, nama_role, deskripsi) VALUES
 (1,'admin','Full akses seluruh sistem'),
 (2,'ketua','Ketua DKM — monitoring & laporan'),
 (3,'bendahara','Kelola keuangan'),
 (4,'sekretaris','Kelola kegiatan, pengajian, absensi');

-- 2) USERS upgrade
ALTER TABLE users
    MODIFY COLUMN role VARCHAR(30) NOT NULL DEFAULT 'admin',
    ADD COLUMN IF NOT EXISTS email VARCHAR(100) NULL AFTER nama_lengkap,
    ADD COLUMN IF NOT EXISTS no_hp VARCHAR(20) NULL AFTER email,
    ADD COLUMN IF NOT EXISTS foto VARCHAR(255) NULL AFTER no_hp,
    ADD COLUMN IF NOT EXISTS status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER role,
    ADD COLUMN IF NOT EXISTS last_login DATETIME NULL AFTER status,
    ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Seed contoh user multi-role (password default: admin123)
INSERT IGNORE INTO users (username, password, nama_lengkap, email, role, status) VALUES
 ('ketua',     '$2y$10$7bCZ2gfa/YdcEtF6rrFSqOPAUPY4FbK6GDAolzRM6tgsw5/Lh1UG6', 'Ketua DKM',       'ketua@musholla.id',     'ketua',     'aktif'),
 ('bendahara', '$2y$10$7bCZ2gfa/YdcEtF6rrFSqOPAUPY4FbK6GDAolzRM6tgsw5/Lh1UG6', 'Bendahara DKM',   'bendahara@musholla.id', 'bendahara', 'aktif'),
 ('sekretaris','$2y$10$7bCZ2gfa/YdcEtF6rrFSqOPAUPY4FbK6GDAolzRM6tgsw5/Lh1UG6', 'Sekretaris DKM',  'sekretaris@musholla.id','sekretaris','aktif');

-- 3) Activity log
CREATE TABLE IF NOT EXISTS user_activity_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    aksi VARCHAR(50) NOT NULL,
    modul VARCHAR(50) NULL,
    deskripsi VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id), INDEX (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4) PENGELUARAN
CREATE TABLE IF NOT EXISTS pengeluaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL DEFAULT 0,
    kategori VARCHAR(50) NULL,
    keterangan TEXT,
    petugas_input INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (petugas_input) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5) JAMAAH (registry sederhana, opsional. Absensi tetap bisa jalan tanpa registrasi)
CREATE TABLE IF NOT EXISTS jamaah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NULL,
    alamat VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6) Tambah kolom QR ke pengajian
ALTER TABLE pengajian
    ADD COLUMN IF NOT EXISTS qr_token VARCHAR(64) NULL UNIQUE AFTER deskripsi,
    ADD COLUMN IF NOT EXISTS status ENUM('open','closed') NOT NULL DEFAULT 'open' AFTER qr_token;

-- 7) ABSENSI pengajian (no_hp boleh kosong, status hadir/izin)
CREATE TABLE IF NOT EXISTS absensi_pengajian (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    pengajian_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NULL,
    status ENUM('hadir','izin') NOT NULL DEFAULT 'hadir',
    waktu_hadir DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45) NULL,
    UNIQUE KEY uniq_per_event (pengajian_id, nama, no_hp),
    INDEX (pengajian_id),
    FOREIGN KEY (pengajian_id) REFERENCES pengajian(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Generate qr_token untuk pengajian existing yang belum punya
UPDATE pengajian SET qr_token = SUBSTRING(MD5(CONCAT(id, RAND(), NOW())),1,32) WHERE qr_token IS NULL;
