-- ====================================================================
-- SISTEM E-LIBRARY KAMPUS
-- Parameter Khusus NIM: 220101001
-- Nama Basis Data: elibrary_220101001
-- Prefix Tabel: 220101001_
-- Standar Skema: Relasional 3NF (Third Normal Form)
-- ====================================================================

CREATE DATABASE IF NOT EXISTS `elibrary_220101001`
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `elibrary_220101001`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `220101001_log_aktivitas`;
DROP TABLE IF EXISTS `220101001_detail_peminjaman`;
DROP TABLE IF EXISTS `220101001_peminjaman`;
DROP TABLE IF EXISTS `220101001_buku`;
DROP TABLE IF EXISTS `220101001_kategori`;
DROP TABLE IF EXISTS `220101001_anggota`;
DROP TABLE IF EXISTS `220101001_users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------------------
-- 1. Tabel Users (Autentikasi & Akun Pengguna)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'petugas', 'mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 2. Tabel Anggota (Data Profil Anggota / Mahasiswa)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_anggota` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL UNIQUE,
    `nim` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `program_studi` VARCHAR(80) NOT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `status_aktif` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_anggota_nim` (`nim`),
    INDEX `idx_anggota_status` (`status_aktif`),
    CONSTRAINT `fk_anggota_users` 
        FOREIGN KEY (`user_id`) REFERENCES `220101001_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 3. Tabel Kategori (Klasifikasi Kategori Koleksi Buku)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_kategori` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(60) NOT NULL UNIQUE,
    `deskripsi` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 4. Tabel Buku (Koleksi Pustaka Kampus)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_buku` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_buku` VARCHAR(30) NOT NULL UNIQUE,
    `judul` VARCHAR(200) NOT NULL,
    `penulis` VARCHAR(100) NOT NULL,
    `penerbit` VARCHAR(100) NOT NULL,
    `tahun_terbit` SMALLINT UNSIGNED NOT NULL,
    `kategori_id` INT UNSIGNED NOT NULL,
    `stok` INT NOT NULL DEFAULT 0,
    `lokasi_rak` VARCHAR(30) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_buku_kode` (`kode_buku`),
    INDEX `idx_buku_judul` (`judul`),
    INDEX `idx_buku_penulis` (`penulis`),
    INDEX `idx_buku_kategori` (`kategori_id`),
    CONSTRAINT `fk_buku_kategori` 
        FOREIGN KEY (`kategori_id`) REFERENCES `220101001_kategori` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 5. Tabel Peminjaman (Header Transaksi Peminjaman)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_peminjaman` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_transaksi` VARCHAR(40) NOT NULL UNIQUE,
    `anggota_id` INT UNSIGNED NOT NULL,
    `tanggal_pinjam` DATE NOT NULL,
    `tanggal_jatuh_tempo` DATE NOT NULL,
    `status` ENUM('diajukan', 'disetujui', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'diajukan',
    `petugas_id` INT UNSIGNED NULL,
    `catatan` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_peminjaman_kode` (`kode_transaksi`),
    INDEX `idx_peminjaman_status` (`status`),
    INDEX `idx_peminjaman_tempo` (`tanggal_jatuh_tempo`),
    CONSTRAINT `fk_peminjaman_anggota` 
        FOREIGN KEY (`anggota_id`) REFERENCES `220101001_anggota` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_peminjaman_petugas` 
        FOREIGN KEY (`petugas_id`) REFERENCES `220101001_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 6. Tabel Detail Peminjaman (Item Buku & Data Pengembalian/Denda)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_detail_peminjaman` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `peminjaman_id` INT UNSIGNED NOT NULL,
    `buku_id` INT UNSIGNED NOT NULL,
    `tanggal_kembali` DATE NULL,
    `denda` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status_buku` ENUM('diajukan', 'dipinjam', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'diajukan',
    INDEX `idx_detail_pinjam` (`peminjaman_id`),
    INDEX `idx_detail_buku` (`buku_id`),
    CONSTRAINT `fk_detail_peminjaman` 
        FOREIGN KEY (`peminjaman_id`) REFERENCES `220101001_peminjaman` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_detail_buku` 
        FOREIGN KEY (`buku_id`) REFERENCES `220101001_buku` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 7. Tabel Log Aktivitas (Audit Trail Keamanan & Operasional)
-- --------------------------------------------------------------------
CREATE TABLE `220101001_log_aktivitas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL,
    `aktivitas` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_log_users` 
        FOREIGN KEY (`user_id`) REFERENCES `220101001_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================================
-- SEED DATA (DATA AWAL SISTEM)
-- Default Password untuk semua akun demo: password123
-- ====================================================================

-- 1. Insert Users (Admin, Petugas, Mahasiswa)
INSERT INTO `220101001_users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin_220101001', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'admin', 'Administrator Utama', NOW()),
(2, 'petugas_220101001', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'petugas', 'Budi Santoso, S.Kom', NOW()),
(3, 'mhs_220101001', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'Ahmad Rizky Pratama', NOW()),
(4, 'mhs_220101002', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'Siti Nurhaliza', NOW());

-- 2. Insert Data Anggota
INSERT INTO `220101001_anggota` (`id`, `user_id`, `nim`, `nama`, `email`, `program_studi`, `no_telepon`, `status_aktif`, `created_at`) VALUES
(1, 3, '220101001', 'Ahmad Rizky Pratama', 'rizky.220101001@kampus.ac.id', 'Teknik Informatika', '081234567890', 'aktif', NOW()),
(2, 4, '220101002', 'Siti Nurhaliza', 'siti.220101002@kampus.ac.id', 'Sistem Informasi', '082345678901', 'aktif', NOW()),
(3, NULL, '220101003', 'Dimas Anggara', 'dimas.220101003@kampus.ac.id', 'Teknik Komputer', '083456789012', 'aktif', NOW());

-- 3. Insert Data Kategori
INSERT INTO `220101001_kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Teknologi Informasi', 'Koleksi buku pemrograman, rekayasa web, dan arsitektur software', NOW()),
(2, 'Sistem Informasi', 'Koleksi manajemen basis data, analisis sistem, dan tata kelola TI', NOW()),
(3, 'Sains Data & AI', 'Koleksi machine learning, statistika data, dan kecerdasan buatan', NOW()),
(4, 'Keamanan Siber', 'Koleksi pertahanan jaringan, kriptografi, dan audit sistem', NOW()),
(5, 'Ilmu Dasar & Matematika', 'Koleksi kalkulus, matematika diskrit, dan logika komputasi', NOW());

-- 4. Insert Data Buku (Format Kode: BK-220101001-00X)
INSERT INTO `220101001_buku` (`id`, `kode_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `kategori_id`, `stok`, `lokasi_rak`, `created_at`) VALUES
(1, 'BK-220101001-001', 'Pemrograman Web Modern dengan PHP 8 dan MySQL', 'Dr. Ir. Hendra Gunawan', 'Informatika Press', 2023, 1, 5, 'RAK-A1-01', NOW()),
(2, 'BK-220101001-002', 'Rekayasa Perangkat Lunak Berorientasi Objek', 'Prof. Bambang Subroto', 'Graha Ilmu Pustaka', 2022, 1, 4, 'RAK-A1-02', NOW()),
(3, 'BK-220101001-003', 'Desain Basis Data Relasional & Normalisasi 3NF', 'Anita Wijaya, M.Kom', 'Andi Offset', 2021, 2, 3, 'RAK-B2-01', NOW()),
(4, 'BK-220101001-004', 'Keamanan Jaringan & Cyber Defense Hands-on', 'Rahmat Hidayat, S.T., M.T.', 'Elex Media Komputindo', 2024, 4, 2, 'RAK-C3-05', NOW()),
(5, 'BK-220101001-005', 'Algoritma, Struktur Data & Analisis Kompleksitas', 'Drs. Supriyanto, M.Cs', 'Penerbit ITB', 2020, 5, 6, 'RAK-D1-03', NOW());

-- 5. Insert Transaksi Peminjaman Demo
-- Peminjaman 1: Telah dikembalikan tepat waktu
INSERT INTO `220101001_peminjaman` (`id`, `kode_transaksi`, `anggota_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `petugas_id`, `catatan`, `created_at`) VALUES
(1, 'PJ-220101001-20261101-0001', 1, '2026-11-01', '2026-11-08', 'dikembalikan', 2, 'Selesai dikembalikan dalam kondisi prima', '2026-11-01 09:00:00');

INSERT INTO `220101001_detail_peminjaman` (`id`, `peminjaman_id`, `buku_id`, `tanggal_kembali`, `denda`, `status_buku`) VALUES
(1, 1, 1, '2026-11-07', 0.00, 'dikembalikan');

-- Peminjaman 2: Sedang dipinjam (aktif)
INSERT INTO `220101001_peminjaman` (`id`, `kode_transaksi`, `anggota_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `petugas_id`, `catatan`, `created_at`) VALUES
(2, 'PJ-220101001-20261125-0002', 2, '2026-11-25', '2026-12-02', 'disetujui', 2, 'Dipinjam untuk tugas akhir', '2026-11-25 10:30:00');

INSERT INTO `220101001_detail_peminjaman` (`id`, `peminjaman_id`, `buku_id`, `tanggal_kembali`, `denda`, `status_buku`) VALUES
(2, 2, 3, NULL, 0.00, 'dipinjam');

-- Peminjaman 3: Baru diajukan oleh mahasiswa (menunggu persetujuan admin)
INSERT INTO `220101001_peminjaman` (`id`, `kode_transaksi`, `anggota_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `petugas_id`, `catatan`, `created_at`) VALUES
(3, 'PJ-220101001-20261130-0003', 1, '2026-11-30', '2026-12-07', 'diajukan', NULL, 'Peminjaman untuk modul praktikum web', '2026-11-30 08:15:00');

INSERT INTO `220101001_detail_peminjaman` (`id`, `peminjaman_id`, `buku_id`, `tanggal_kembali`, `denda`, `status_buku`) VALUES
(3, 3, 2, NULL, 0.00, 'diajukan');

-- 6. Insert Log Aktivitas Awal
INSERT INTO `220101001_log_aktivitas` (`id`, `user_id`, `aktivitas`, `ip_address`, `created_at`) VALUES
(1, 1, 'Inisialisasi sistem database elibrary_220101001', '127.0.0.1', NOW()),
(2, 2, 'Persetujuan transaksi peminjaman PJ-220101001-20261125-0002', '127.0.0.1', NOW());

-- ====================================================================
-- CONTOH QUERY JOIN PADA APLIKASI
-- ====================================================================

-- 1. Query JOIN: Laporan Buku Lengkap beserta Kategorinya
-- SELECT b.id, b.kode_buku, b.judul, b.penulis, b.penerbit, b.tahun_terbit, k.nama_kategori, b.stok, b.lokasi_rak
-- FROM 220101001_buku b
-- INNER JOIN 220101001_kategori k ON b.kategori_id = k.id
-- ORDER BY b.judul ASC;

-- 2. Query JOIN: Laporan Transaksi Peminjaman Komprehensif
-- SELECT p.kode_transaksi, a.nim, a.nama AS nama_mahasiswa, a.program_studi,
--        b.kode_buku, b.judul AS judul_buku, p.tanggal_pinjam, p.tanggal_jatuh_tempo,
--        p.status, u.nama_lengkap AS disetujui_oleh
-- FROM 220101001_peminjaman p
-- INNER JOIN 220101001_anggota a ON p.anggota_id = a.id
-- INNER JOIN 220101001_detail_peminjaman dp ON dp.peminjaman_id = p.id
-- INNER JOIN 220101001_buku b ON dp.buku_id = b.id
-- LEFT JOIN 220101001_users u ON p.petugas_id = u.id
-- ORDER BY p.id DESC;
