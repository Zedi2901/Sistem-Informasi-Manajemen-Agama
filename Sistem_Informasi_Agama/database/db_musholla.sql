-- =====================================================
-- Database: db_musholla
-- Sistem Informasi Musholla
-- =====================================================
DROP DATABASE IF EXISTS db_musholla;
CREATE DATABASE db_musholla CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_musholla;

-- ============= USERS =============
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','pengurus') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============= JABATAN =============
CREATE TABLE jabatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jabatan VARCHAR(100) NOT NULL,
    deskripsi TEXT
) ENGINE=InnoDB;

-- ============= PENGURUS =============
CREATE TABLE pengurus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengurus VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20),
    jabatan_id INT,
    periode_jabatan VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============= JADWAL IMAM =============
CREATE TABLE jadwal_imam (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    waktu_sholat ENUM('Subuh','Dzuhur','Ashar','Maghrib','Isya') NOT NULL,
    imam_id INT,
    FOREIGN KEY (imam_id) REFERENCES pengurus(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============= JADWAL ADZAN =============
CREATE TABLE jadwal_adzan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    waktu_sholat ENUM('Subuh','Dzuhur','Ashar','Maghrib','Isya') NOT NULL,
    muadzin_id INT,
    jam_adzan TIME,
    FOREIGN KEY (muadzin_id) REFERENCES pengurus(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============= PENGAJIAN =============
CREATE TABLE pengajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tema_pengajian VARCHAR(150) NOT NULL,
    pemateri VARCHAR(100),
    tanggal DATE NOT NULL,
    waktu TIME,
    lokasi VARCHAR(150),
    deskripsi TEXT
) ENGINE=InnoDB;

-- ============= INFAQ =============
CREATE TABLE infaq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL DEFAULT 0,
    keterangan TEXT,
    petugas_input INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (petugas_input) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============= SEED DATA =============
-- Default password: admin123
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$7bCZ2gfa/YdcEtF6rrFSqOPAUPY4FbK6GDAolzRM6tgsw5/Lh1UG6', 'Administrator', 'admin');

INSERT INTO jabatan (nama_jabatan, deskripsi) VALUES
('Ketua', 'Ketua pengurus musholla'),
('Sekretaris', 'Sekretaris musholla'),
('Bendahara', 'Bendahara musholla'),
('Imam', 'Imam musholla'),
('Muadzin', 'Muadzin musholla');

INSERT INTO pengurus (nama_pengurus, alamat, no_hp, jabatan_id, periode_jabatan) VALUES
('Ust. Ahmad Fauzi', 'Jl. Melati No. 1', '081234567890', 1, '2024-2026'),
('Bpk. Hasan', 'Jl. Mawar No. 2', '081234567891', 2, '2024-2026'),
('Bpk. Yusuf', 'Jl. Anggrek No. 3', '081234567892', 3, '2024-2026'),
('Ust. Ibrahim', 'Jl. Kenanga No. 4', '081234567893', 4, '2024-2026'),
('Bpk. Umar', 'Jl. Cempaka No. 5', '081234567894', 5, '2024-2026');

INSERT INTO jadwal_imam (tanggal, waktu_sholat, imam_id) VALUES
(CURDATE(), 'Subuh', 4),
(CURDATE(), 'Dzuhur', 1),
(CURDATE(), 'Ashar', 4),
(CURDATE(), 'Maghrib', 1),
(CURDATE(), 'Isya', 4);

INSERT INTO jadwal_adzan (tanggal, waktu_sholat, muadzin_id, jam_adzan) VALUES
(CURDATE(), 'Subuh', 5, '04:30:00'),
(CURDATE(), 'Dzuhur', 5, '12:00:00'),
(CURDATE(), 'Ashar', 5, '15:15:00'),
(CURDATE(), 'Maghrib', 5, '18:00:00'),
(CURDATE(), 'Isya', 5, '19:15:00');

INSERT INTO pengajian (tema_pengajian, pemateri, tanggal, waktu, lokasi, deskripsi) VALUES
('Keutamaan Sholat Berjamaah', 'Ust. Ahmad Fauzi', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:30:00', 'Musholla Al-Ikhlas', 'Kajian rutin mingguan'),
('Tafsir Al-Quran', 'Ust. Ibrahim', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '20:00:00', 'Musholla Al-Ikhlas', 'Tafsir Surah Al-Baqarah');

INSERT INTO infaq (tanggal, jumlah, keterangan, petugas_input) VALUES
(CURDATE(), 500000, 'Infaq Jumat', 1),
(DATE_SUB(CURDATE(), INTERVAL 7 DAY), 450000, 'Infaq Jumat', 1),
(DATE_SUB(CURDATE(), INTERVAL 14 DAY), 600000, 'Infaq Jumat', 1);
