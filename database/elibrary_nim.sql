-- ====================================================================
-- SISTEM E-LIBRARY KAMPUS
-- Parameter Khusus NIM: D121241059 (KHAIRUL ALAM)
-- Nama Basis Data: elibrary_D121241059
-- Prefix Tabel: D121241059_
-- Standar Skema: Relasional 3NF (Third Normal Form)
-- ====================================================================

CREATE DATABASE IF NOT EXISTS `elibrary_D121241059`
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `elibrary_D121241059`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `D121241059_log_aktivitas`;
DROP TABLE IF EXISTS `D121241059_detail_peminjaman`;
DROP TABLE IF EXISTS `D121241059_peminjaman`;
DROP TABLE IF EXISTS `D121241059_buku`;
DROP TABLE IF EXISTS `D121241059_kategori`;
DROP TABLE IF EXISTS `D121241059_anggota`;
DROP TABLE IF EXISTS `D121241059_users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------------------
-- 1. Tabel Users (Autentikasi & Akun Pengguna)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_users` (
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
CREATE TABLE `D121241059_anggota` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL UNIQUE,
    `nim` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NULL,
    `tanggal_lahir` DATE NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `program_studi` VARCHAR(80) NOT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `status_aktif` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_anggota_nim` (`nim`),
    INDEX `idx_anggota_status` (`status_aktif`),
    CONSTRAINT `fk_anggota_users` 
        FOREIGN KEY (`user_id`) REFERENCES `D121241059_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 3. Tabel Kategori (Klasifikasi Kategori Koleksi Buku)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_kategori` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(60) NOT NULL UNIQUE,
    `deskripsi` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 4. Tabel Buku (Koleksi Pustaka Kampus)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_buku` (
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
        FOREIGN KEY (`kategori_id`) REFERENCES `D121241059_kategori` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 5. Tabel Peminjaman (Header Transaksi Peminjaman)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_peminjaman` (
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
        FOREIGN KEY (`anggota_id`) REFERENCES `D121241059_anggota` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_peminjaman_petugas` 
        FOREIGN KEY (`petugas_id`) REFERENCES `D121241059_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 6. Tabel Detail Peminjaman (Item Buku & Data Pengembalian/Denda)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_detail_peminjaman` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `peminjaman_id` INT UNSIGNED NOT NULL,
    `buku_id` INT UNSIGNED NOT NULL,
    `tanggal_kembali` DATE NULL,
    `denda` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status_buku` ENUM('diajukan', 'dipinjam', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'diajukan',
    INDEX `idx_detail_pinjam` (`peminjaman_id`),
    INDEX `idx_detail_buku` (`buku_id`),
    CONSTRAINT `fk_detail_peminjaman` 
        FOREIGN KEY (`peminjaman_id`) REFERENCES `D121241059_peminjaman` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_detail_buku` 
        FOREIGN KEY (`buku_id`) REFERENCES `D121241059_buku` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 7. Tabel Log Aktivitas (Audit Trail Keamanan & Operasional)
-- --------------------------------------------------------------------
CREATE TABLE `D121241059_log_aktivitas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL,
    `aktivitas` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_log_users` 
        FOREIGN KEY (`user_id`) REFERENCES `D121241059_users` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================================
-- SEED DATA (DATA AWAL SISTEM - 115 MAHASISWA ANGKATAN 2024)
-- Default Password untuk semua akun demo: password123
-- ====================================================================

-- 1. Insert Users (Admin, Petugas, & 115 Mahasiswa)
INSERT INTO `D121241059_users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin_D121241059', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'admin', 'Administrator Utama', NOW()),
(2, 'petugas_D121241059', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'petugas', 'Budi Santoso, S.Kom', NOW()),
(3, 'mhs_D121241001', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MOHAMAD ALIEF NAUVAL MOHI', NOW()),
(4, 'mhs_D121241002', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NADYA KEZIA GOERGINA SHALLOM TOBAN', NOW()),
(5, 'mhs_D121241003', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'SITI NURAULIYA', NOW()),
(6, 'mhs_D121241004', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'HASRULLAH', NOW()),
(7, 'mhs_D121241005', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD UNGGUL PUTRA RIBIE', NOW()),
(8, 'mhs_D121241006', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ACHMAD RAFI KHAIRULLAH', NOW()),
(9, 'mhs_D121241007', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ALIA', NOW()),
(10, 'mhs_D121241008', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'DITA AYODYA AL MIRA', NOW()),
(11, 'mhs_D121241009', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'M. YUSUF IRAWAN AKSA', NOW()),
(12, 'mhs_D121241010', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'YITRO RAMBA BANDASO', NOW()),
(13, 'mhs_D121241011', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD FAJAR REZKI RAMADHAN', NOW()),
(14, 'mhs_D121241012', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. TSAQIF AUSAF', NOW()),
(15, 'mhs_D121241013', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AISHA AZQIFAH', NOW()),
(16, 'mhs_D121241014', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD NAZWAR', NOW()),
(17, 'mhs_D121241015', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AYSAR AFDHILLAH AKBAR', NOW()),
(18, 'mhs_D121241016', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'SITI NURFADILLAH KHAERINA', NOW()),
(19, 'mhs_D121241017', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. NADHIFTAMMA AYATILLA A.P.', NOW()),
(20, 'mhs_D121241018', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. REVAN ALMER ALPHARED', NOW()),
(21, 'mhs_D121241019', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD RANDY MUFLIH', NOW()),
(22, 'mhs_D121241020', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ADELIA FACHRANI', NOW()),
(23, 'mhs_D121241021', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. RIQBAL', NOW()),
(24, 'mhs_D121241022', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'KELVIN WIJAYA', NOW()),
(25, 'mhs_D121241023', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AHMAD NUR ALIM', NOW()),
(26, 'mhs_D121241024', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RAYA DEFINZA NUR', NOW()),
(27, 'mhs_D121241025', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NAYLA SYAFIQAH', NOW()),
(28, 'mhs_D121241026', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'PRISKALYANAWATI ALLORERUNG', NOW()),
(29, 'mhs_D121241027', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI ALLISYA MICHIKO REZKYSIA', NOW()),
(30, 'mhs_D121241028', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ACHMAD FACHRUL HIDAYAT', NOW()),
(31, 'mhs_D121241029', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. ZAYYAAN DZAKWAN YUSUF', NOW()),
(32, 'mhs_D121241030', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI ROSIQAH SALSABILA', NOW()),
(33, 'mhs_D121241031', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'A. TYAS NUR ATDA', NOW()),
(34, 'mhs_D121241032', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD AN''AMULLAH ABDUSSHABUUR', NOW()),
(35, 'mhs_D121241033', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RAJA AFRADDIAZ IRLUVNI DUSE', NOW()),
(36, 'mhs_D121241034', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'WAHDINI AWWALIAH', NOW()),
(37, 'mhs_D121241035', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NURUL FAUZIAH MUSTAFA', NOW()),
(38, 'mhs_D121241036', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AMIRAH DINAH AWLYANI', NOW()),
(39, 'mhs_D121241037', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH.NAUFAL AISY AFRAH BIDJA', NOW()),
(40, 'mhs_D121241038', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANNISA LATIFA ALQURAINI', NOW()),
(41, 'mhs_D121241039', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ZAKY AHMAD GHUFRAN AZUZ', NOW()),
(42, 'mhs_D121241040', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUTIARA', NOW()),
(43, 'mhs_D121241041', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MOH. ALHAJI PUTRA LEDE', NOW()),
(44, 'mhs_D121241042', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NANDA RIZKY AULIA', NOW()),
(45, 'mhs_D121241043', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'IMTYAS QANITA RAHMAN', NOW()),
(46, 'mhs_D121241044', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'HENIEL PUTRI TANGKO RAMBA PADANG', NOW()),
(47, 'mhs_D121241045', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AHMAD NAUFALDY HASAN', NOW()),
(48, 'mhs_D121241046', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AKHMAD ZAKI HASRUL', NOW()),
(49, 'mhs_D121241047', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'REYVANDI PANCA RAGLY', NOW()),
(50, 'mhs_D121241048', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RIFKI NAUFAL RAFIUDDIN', NOW()),
(51, 'mhs_D121241049', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'WINNY GRACIA TANDIPADA', NOW()),
(52, 'mhs_D121241050', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AULIA DWINATASHA LUBIS', NOW()),
(53, 'mhs_D121241051', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. FAUZAN DWI RIYAN', NOW()),
(54, 'mhs_D121241052', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ELOK HUMAIRO', NOW()),
(55, 'mhs_D121241053', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI RAIHAN FAYAD SUBHAN', NOW()),
(56, 'mhs_D121241054', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD RHIZA ARRAZI', NOW()),
(57, 'mhs_D121241055', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'FAQIH DIEN AHMAD', NOW()),
(58, 'mhs_D121241056', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ADIN RAFI FAHREZI', NOW()),
(59, 'mhs_D121241057', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD AL ABRAR MACHZAN', NOW()),
(60, 'mhs_D121241058', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'M. WILDAN HUMAIDI S. BUDI', NOW()),
(61, 'mhs_D121241059', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'KHAIRUL ALAM', NOW()),
(62, 'mhs_D121241060', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD FADHIL RAZAK', NOW()),
(63, 'mhs_D121241061', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH. IMAM FADHIL AMSIR', NOW()),
(64, 'mhs_D121241062', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'EFRAIM IMANUEL PARASAK', NOW()),
(65, 'mhs_D121241063', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUTHIAH ANNISA MASRI', NOW()),
(66, 'mhs_D121241064', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'REINHEART SILALONG ALINAN', NOW()),
(67, 'mhs_D121241065', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'GABRIEL IMANUEL KOLE', NOW()),
(68, 'mhs_D121241066', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AZIZAH SYAHRUNIATUL MUBARAQ', NOW()),
(69, 'mhs_D121241067', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AHMAD DZAKY', NOW()),
(70, 'mhs_D121241068', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD ZAKY SYAHFADIL ASSHIDIQ', NOW()),
(71, 'mhs_D121241069', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RYANDI PUTRA ANGGARA', NOW()),
(72, 'mhs_D121241070', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'I KOMANG DUWIPA', NOW()),
(73, 'mhs_D121241071', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'GABRIEL TAN', NOW()),
(74, 'mhs_D121241072', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NABILA AZZAHRA', NOW()),
(75, 'mhs_D121241073', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'CHELSEA ELYSIA CHANDEAN', NOW()),
(76, 'mhs_D121241074', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AINUN JARIAH', NOW()),
(77, 'mhs_D121241075', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ISYRAQ AWWAL UTHORID', NOW()),
(78, 'mhs_D121241076', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AMAR RAFII ANSARIADI', NOW()),
(79, 'mhs_D121241077', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUH YUSUF MA''RUF', NOW()),
(80, 'mhs_D121241078', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANNISA AYU ANGGRAINI', NOW()),
(81, 'mhs_D121241079', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ZILFANY NUR A''ATHIFAH', NOW()),
(82, 'mhs_D121241080', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI NURUL ALIYAH HARIS', NOW()),
(83, 'mhs_D121241081', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'TRI DARUL NURUL PRATIWI', NOW()),
(84, 'mhs_D121241082', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ZALSABILA TUN NURAODIAH NURDIN', NOW()),
(85, 'mhs_D121241083', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NADIAH ALYA KHIRANI', NOW()),
(86, 'mhs_D121241084', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD IHLASUL AMAL', NOW()),
(87, 'mhs_D121241085', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI SUCI KHAIRUNNISA', NOW()),
(88, 'mhs_D121241086', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'INTAN', NOW()),
(89, 'mhs_D121241087', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'SABRUN RIFQI AHMAD', NOW()),
(90, 'mhs_D121241088', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI MUH. DAFFA'' DERMAWAN', NOW()),
(91, 'mhs_D121241089', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NICKY CRUZ LAEMPASA', NOW()),
(92, 'mhs_D121241090', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'BOY STEVEN BENAYA ARITONANG', NOW()),
(93, 'mhs_D121241091', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDIKA FAUZAN SUNARKO', NOW()),
(94, 'mhs_D121241092', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANISA SRI REJEKI POBELA', NOW()),
(95, 'mhs_D121241093', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'WILCKY VARIEL SUANDA', NOW()),
(96, 'mhs_D121241094', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'FAIZ FATHAN AVERILL', NOW()),
(97, 'mhs_D121241095', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'GRACIA AURELYA', NOW()),
(98, 'mhs_D121241096', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ZAKY SAFRAN ABIYYU FARRAS', NOW()),
(99, 'mhs_D121241097', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD ALIF NAUFAL FATIN', NOW()),
(100, 'mhs_D121241098', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'GIZALDA RISQIA KIRANI SUBEHANG', NOW()),
(101, 'mhs_D121241099', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'NAHDAH FAUZIAH CHAIDIR', NOW()),
(102, 'mhs_D121241100', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI HABIBULLAH MASNAWY', NOW()),
(103, 'mhs_D121241101', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AHMAD ALI KHATIB', NOW()),
(104, 'mhs_D121241102', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MOHAMAD IRYAWAN FIKRIANSYAH', NOW()),
(105, 'mhs_D121241103', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RIFALDI', NOW()),
(106, 'mhs_D121241104', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANISAH RAIHANAH AMAR', NOW()),
(107, 'mhs_D121241105', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD NUR ICHSAN PUTRA ADNAN', NOW()),
(108, 'mhs_D121241106', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'ANDI MUHAMMAD NAUFAL AFIF ERZA', NOW()),
(109, 'mhs_D121241107', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AHMAD FAIZUR RAHMAN', NOW()),
(110, 'mhs_D121241108', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'CRISTIKO ESTERANTO', NOW()),
(111, 'mhs_D121241109', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'MUHAMMAD FAIQ FADHLUL AZIZ', NOW()),
(112, 'mhs_D121241110', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'HANZALAHNUR SOLIKHIN', NOW()),
(113, 'mhs_D121241111', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'RAFEYFAH NAJMI ASYLAH', NOW()),
(114, 'mhs_D121241112', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'OKI WENDA', NOW()),
(115, 'mhs_D121241113', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'YONES DUMUPA', NOW()),
(116, 'mhs_D121241114', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'OMI NAOMI AUWE', NOW()),
(117, 'mhs_D121241115', '$2y$10$KE5XUOz7bnx1v/BcAbE3EeqPEl111xofPAQRD0ddCDXPgiRA7tkFW', 'mahasiswa', 'AIKAM WANDIKBO', NOW());

-- 2. Insert Data 115 Anggota (D121241001 - D121241115)
INSERT INTO `D121241059_anggota` (`id`, `user_id`, `nim`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `email`, `program_studi`, `no_telepon`, `status_aktif`, `created_at`) VALUES
(1, 3, 'D121241001', 'MOHAMAD ALIEF NAUVAL MOHI', 'L', '2006-11-12', 'd121241001@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(2, 4, 'D121241002', 'NADYA KEZIA GOERGINA SHALLOM TOBAN', 'P', '2005-07-16', 'd121241002@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(3, 5, 'D121241003', 'SITI NURAULIYA', 'P', '2005-08-15', 'd121241003@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(4, 6, 'D121241004', 'HASRULLAH', 'L', '2005-06-15', 'd121241004@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(5, 7, 'D121241005', 'MUHAMMAD UNGGUL PUTRA RIBIE', 'L', '2006-08-31', 'd121241005@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(6, 8, 'D121241006', 'ACHMAD RAFI KHAIRULLAH', 'L', '2006-06-13', 'd121241006@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(7, 9, 'D121241007', 'ALIA', 'P', NULL, 'd121241007@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(8, 10, 'D121241008', 'DITA AYODYA AL MIRA', 'P', '2005-12-26', 'd121241008@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(9, 11, 'D121241009', 'M. YUSUF IRAWAN AKSA', 'L', '2006-01-12', 'd121241009@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(10, 12, 'D121241010', 'YITRO RAMBA BANDASO', 'L', '2006-04-18', 'd121241010@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(11, 13, 'D121241011', 'MUHAMMAD FAJAR REZKI RAMADHAN', 'L', '2005-06-07', 'd121241011@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(12, 14, 'D121241012', 'MUH. TSAQIF AUSAF', 'L', '2005-01-29', 'd121241012@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(13, 15, 'D121241013', 'AISHA AZQIFAH', 'P', '2006-07-02', 'd121241013@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(14, 16, 'D121241014', 'MUHAMMAD NAZWAR', 'L', '2005-11-15', 'd121241014@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(15, 17, 'D121241015', 'AYSAR AFDHILLAH AKBAR', 'L', '2006-09-13', 'd121241015@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(16, 18, 'D121241016', 'SITI NURFADILLAH KHAERINA', 'P', '2005-02-01', 'd121241016@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(17, 19, 'D121241017', 'MUH. NADHIFTAMMA AYATILLA A.P.', 'L', '2006-08-07', 'd121241017@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(18, 20, 'D121241018', 'MUH. REVAN ALMER ALPHARED', 'L', '2006-04-03', 'd121241018@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(19, 21, 'D121241019', 'MUHAMMAD RANDY MUFLIH', 'L', NULL, 'd121241019@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(20, 22, 'D121241020', 'ADELIA FACHRANI', 'P', '2005-12-25', 'd121241020@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(21, 23, 'D121241021', 'MUH. RIQBAL', 'L', '2006-07-17', 'd121241021@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(22, 24, 'D121241022', 'KELVIN WIJAYA', 'L', '2005-12-14', 'd121241022@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(23, 25, 'D121241023', 'AHMAD NUR ALIM', 'L', '2006-01-22', 'd121241023@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(24, 26, 'D121241024', 'RAYA DEFINZA NUR', 'L', '2007-07-18', 'd121241024@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(25, 27, 'D121241025', 'NAYLA SYAFIQAH', 'P', '2006-01-15', 'd121241025@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(26, 28, 'D121241026', 'PRISKALYANAWATI ALLORERUNG', 'P', '2007-04-20', 'd121241026@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(27, 29, 'D121241027', 'ANDI ALLISYA MICHIKO REZKYSIA', 'P', '2007-02-01', 'd121241027@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(28, 30, 'D121241028', 'ACHMAD FACHRUL HIDAYAT', 'L', '2005-06-17', 'd121241028@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(29, 31, 'D121241029', 'MUH. ZAYYAAN DZAKWAN YUSUF', 'L', '2004-11-24', 'd121241029@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(30, 32, 'D121241030', 'ANDI ROSIQAH SALSABILA', 'P', '2005-01-08', 'd121241030@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(31, 33, 'D121241031', 'A. TYAS NUR ATDA', 'P', NULL, 'd121241031@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(32, 34, 'D121241032', 'MUHAMMAD AN''AMULLAH ABDUSSHABUUR', 'L', '2006-03-29', 'd121241032@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(33, 35, 'D121241033', 'RAJA AFRADDIAZ IRLUVNI DUSE', 'L', '2006-07-04', 'd121241033@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(34, 36, 'D121241034', 'WAHDINI AWWALIAH', 'P', '2005-09-14', 'd121241034@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(35, 37, 'D121241035', 'NURUL FAUZIAH MUSTAFA', 'P', '2007-02-20', 'd121241035@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(36, 38, 'D121241036', 'AMIRAH DINAH AWLYANI', 'P', '2006-03-04', 'd121241036@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(37, 39, 'D121241037', 'MUH.NAUFAL AISY AFRAH BIDJA', 'L', '2007-03-31', 'd121241037@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(38, 40, 'D121241038', 'ANNISA LATIFA ALQURAINI', 'P', '2006-03-12', 'd121241038@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(39, 41, 'D121241039', 'ZAKY AHMAD GHUFRAN AZUZ', 'L', NULL, 'd121241039@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(40, 42, 'D121241040', 'MUTIARA', 'P', '2006-01-04', 'd121241040@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(41, 43, 'D121241041', 'MOH. ALHAJI PUTRA LEDE', 'L', '2006-01-23', 'd121241041@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(42, 44, 'D121241042', 'NANDA RIZKY AULIA', 'P', NULL, 'd121241042@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(43, 45, 'D121241043', 'IMTYAS QANITA RAHMAN', 'P', '2005-09-25', 'd121241043@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(44, 46, 'D121241044', 'HENIEL PUTRI TANGKO RAMBA PADANG', 'P', '2006-03-05', 'd121241044@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(45, 47, 'D121241045', 'AHMAD NAUFALDY HASAN', 'L', '2006-07-24', 'd121241045@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(46, 48, 'D121241046', 'AKHMAD ZAKI HASRUL', 'L', '2005-12-13', 'd121241046@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(47, 49, 'D121241047', 'REYVANDI PANCA RAGLY', 'L', '2006-05-21', 'd121241047@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(48, 50, 'D121241048', 'RIFKI NAUFAL RAFIUDDIN', 'L', NULL, 'd121241048@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(49, 51, 'D121241049', 'WINNY GRACIA TANDIPADA', 'P', '2006-06-14', 'd121241049@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(50, 52, 'D121241050', 'AULIA DWINATASHA LUBIS', 'P', '2006-03-12', 'd121241050@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(51, 53, 'D121241051', 'MUH. FAUZAN DWI RIYAN', 'L', '2007-03-13', 'd121241051@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(52, 54, 'D121241052', 'ELOK HUMAIRO', 'P', '2005-03-20', 'd121241052@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(53, 55, 'D121241053', 'ANDI RAIHAN FAYAD SUBHAN', 'L', '2006-02-16', 'd121241053@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(54, 56, 'D121241054', 'MUHAMMAD RHIZA ARRAZI', 'L', '2006-04-04', 'd121241054@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(55, 57, 'D121241055', 'FAQIH DIEN AHMAD', 'L', NULL, 'd121241055@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(56, 58, 'D121241056', 'ADIN RAFI FAHREZI', 'L', '2006-06-06', 'd121241056@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(57, 59, 'D121241057', 'MUHAMMAD AL ABRAR MACHZAN', 'L', NULL, 'd121241057@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(58, 60, 'D121241058', 'M. WILDAN HUMAIDI S. BUDI', 'L', '2006-05-07', 'd121241058@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(59, 61, 'D121241059', 'KHAIRUL ALAM', 'L', '2006-08-01', 'd121241059@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(60, 62, 'D121241060', 'MUHAMMAD FADHIL RAZAK', 'L', '2006-07-07', 'd121241060@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(61, 63, 'D121241061', 'MUH. IMAM FADHIL AMSIR', 'L', '2006-09-28', 'd121241061@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(62, 64, 'D121241062', 'EFRAIM IMANUEL PARASAK', 'L', '2006-09-18', 'd121241062@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(63, 65, 'D121241063', 'MUTHIAH ANNISA MASRI', 'P', '2006-04-28', 'd121241063@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(64, 66, 'D121241064', 'REINHEART SILALONG ALINAN', 'L', '2006-06-15', 'd121241064@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(65, 67, 'D121241065', 'GABRIEL IMANUEL KOLE', 'L', '2006-10-31', 'd121241065@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(66, 68, 'D121241066', 'AZIZAH SYAHRUNIATUL MUBARAQ', 'P', '2007-01-05', 'd121241066@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(67, 69, 'D121241067', 'AHMAD DZAKY', 'L', '2006-05-26', 'd121241067@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(68, 70, 'D121241068', 'MUHAMMAD ZAKY SYAHFADIL ASSHIDIQ', 'L', '2006-01-10', 'd121241068@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(69, 71, 'D121241069', 'RYANDI PUTRA ANGGARA', 'L', '2006-05-29', 'd121241069@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(70, 72, 'D121241070', 'I KOMANG DUWIPA', 'L', '2006-09-02', 'd121241070@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(71, 73, 'D121241071', 'GABRIEL TAN', 'L', '2006-01-05', 'd121241071@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(72, 74, 'D121241072', 'NABILA AZZAHRA', 'P', '2006-04-17', 'd121241072@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(73, 75, 'D121241073', 'CHELSEA ELYSIA CHANDEAN', 'P', '2006-04-30', 'd121241073@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(74, 76, 'D121241074', 'AINUN JARIAH', 'P', '2005-02-28', 'd121241074@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(75, 77, 'D121241075', 'ISYRAQ AWWAL UTHORID', 'L', NULL, 'd121241075@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(76, 78, 'D121241076', 'AMAR RAFII ANSARIADI', 'L', '2006-09-30', 'd121241076@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(77, 79, 'D121241077', 'MUH YUSUF MA''RUF', 'L', '2007-03-10', 'd121241077@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(78, 80, 'D121241078', 'ANNISA AYU ANGGRAINI', 'P', '2006-07-31', 'd121241078@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(79, 81, 'D121241079', 'ZILFANY NUR A''ATHIFAH', 'P', '2006-01-06', 'd121241079@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(80, 82, 'D121241080', 'ANDI NURUL ALIYAH HARIS', 'P', '2006-02-05', 'd121241080@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(81, 83, 'D121241081', 'TRI DARUL NURUL PRATIWI', 'P', '2005-05-30', 'd121241081@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(82, 84, 'D121241082', 'ZALSABILA TUN NURAODIAH NURDIN', 'P', '2006-03-06', 'd121241082@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(83, 85, 'D121241083', 'NADIAH ALYA KHIRANI', 'P', '2006-09-17', 'd121241083@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(84, 86, 'D121241084', 'MUHAMMAD IHLASUL AMAL', 'L', '2006-04-11', 'd121241084@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(85, 87, 'D121241085', 'ANDI SUCI KHAIRUNNISA', 'P', '2006-07-30', 'd121241085@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(86, 88, 'D121241086', 'INTAN', 'P', '2006-07-04', 'd121241086@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(87, 89, 'D121241087', 'SABRUN RIFQI AHMAD', 'L', '2006-09-17', 'd121241087@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(88, 90, 'D121241088', 'ANDI MUH. DAFFA'' DERMAWAN', 'L', '2006-11-03', 'd121241088@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(89, 91, 'D121241089', 'NICKY CRUZ LAEMPASA', 'L', '2006-12-29', 'd121241089@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(90, 92, 'D121241090', 'BOY STEVEN BENAYA ARITONANG', 'L', '2006-10-10', 'd121241090@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(91, 93, 'D121241091', 'ANDIKA FAUZAN SUNARKO', 'L', '2006-06-23', 'd121241091@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(92, 94, 'D121241092', 'ANISA SRI REJEKI POBELA', 'P', '2007-01-10', 'd121241092@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(93, 95, 'D121241093', 'WILCKY VARIEL SUANDA', 'L', NULL, 'd121241093@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(94, 96, 'D121241094', 'FAIZ FATHAN AVERILL', 'L', '2006-04-12', 'd121241094@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(95, 97, 'D121241095', 'GRACIA AURELYA', 'P', NULL, 'd121241095@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(96, 98, 'D121241096', 'ZAKY SAFRAN ABIYYU FARRAS', 'L', NULL, 'd121241096@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(97, 99, 'D121241097', 'MUHAMMAD ALIF NAUFAL FATIN', 'L', '2005-12-05', 'd121241097@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(98, 100, 'D121241098', 'GIZALDA RISQIA KIRANI SUBEHANG', 'P', '2006-05-08', 'd121241098@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(99, 101, 'D121241099', 'NAHDAH FAUZIAH CHAIDIR', 'P', '2006-06-05', 'd121241099@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(100, 102, 'D121241100', 'ANDI HABIBULLAH MASNAWY', 'L', '2005-06-04', 'd121241100@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(101, 103, 'D121241101', 'AHMAD ALI KHATIB', 'L', '2006-09-13', 'd121241101@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(102, 104, 'D121241102', 'MOHAMAD IRYAWAN FIKRIANSYAH', 'L', '2005-12-12', 'd121241102@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(103, 105, 'D121241103', 'RIFALDI', 'L', '2006-04-26', 'd121241103@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(104, 106, 'D121241104', 'ANISAH RAIHANAH AMAR', 'P', '2006-05-31', 'd121241104@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(105, 107, 'D121241105', 'MUHAMMAD NUR ICHSAN PUTRA ADNAN', 'L', '2006-05-31', 'd121241105@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(106, 108, 'D121241106', 'ANDI MUHAMMAD NAUFAL AFIF ERZA', 'L', NULL, 'd121241106@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(107, 109, 'D121241107', 'AHMAD FAIZUR RAHMAN', 'L', '2005-04-01', 'd121241107@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(108, 110, 'D121241108', 'CRISTIKO ESTERANTO', 'L', '2006-05-14', 'd121241108@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(109, 111, 'D121241109', 'MUHAMMAD FAIQ FADHLUL AZIZ', 'L', '2006-03-13', 'd121241109@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(110, 112, 'D121241110', 'HANZALAHNUR SOLIKHIN', 'L', '2006-09-15', 'd121241110@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(111, 113, 'D121241111', 'RAFEYFAH NAJMI ASYLAH', 'P', '2006-05-09', 'd121241111@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(112, 114, 'D121241112', 'OKI WENDA', 'L', NULL, 'd121241112@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(113, 115, 'D121241113', 'YONES DUMUPA', 'L', NULL, 'd121241113@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(114, 116, 'D121241114', 'OMI NAOMI AUWE', 'P', NULL, 'd121241114@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW()),
(115, 117, 'D121241115', 'AIKAM WANDIKBO', 'L', NULL, 'd121241115@student.unhas.ac.id', 'Teknik Informatika', NULL, 'aktif', NOW());

-- 3. Insert Data Kategori
INSERT INTO `D121241059_kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Teknologi Informasi', 'Koleksi buku pemrograman, rekayasa web, dan arsitektur software', NOW()),
(2, 'Sistem Informasi', 'Koleksi manajemen basis data, analisis sistem, dan tata kelola TI', NOW()),
(3, 'Sains Data & AI', 'Koleksi machine learning, statistika data, dan kecerdasan buatan', NOW()),
(4, 'Keamanan Siber', 'Koleksi pertahanan jaringan, kriptografi, dan audit sistem', NOW()),
(5, 'Ilmu Dasar & Matematika', 'Koleksi kalkulus, matematika diskrit, dan logika komputasi', NOW());

-- 4. Insert Data Buku (Format Kode: BK-D121241059-00X)
INSERT INTO `D121241059_buku` (`id`, `kode_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `kategori_id`, `stok`, `lokasi_rak`, `created_at`) VALUES
(1, 'BK-D121241059-001', 'Pemrograman Web Modern dengan PHP 8 dan MySQL', 'Dr. Ir. Hendra Gunawan', 'Informatika Press', 2023, 1, 5, 'RAK-A1-01', NOW()),
(2, 'BK-D121241059-002', 'Rekayasa Perangkat Lunak Berorientasi Objek', 'Prof. Bambang Subroto', 'Graha Ilmu Pustaka', 2022, 1, 4, 'RAK-A1-02', NOW()),
(3, 'BK-D121241059-003', 'Desain Basis Data Relasional & Normalisasi 3NF', 'Anita Wijaya, M.Kom', 'Andi Offset', 2021, 2, 3, 'RAK-B2-01', NOW()),
(4, 'BK-D121241059-004', 'Keamanan Jaringan & Cyber Defense Hands-on', 'Rahmat Hidayat, S.T., M.T.', 'Elex Media Komputindo', 2024, 4, 2, 'RAK-C3-05', NOW()),
(5, 'BK-D121241059-005', 'Algoritma, Struktur Data & Analisis Kompleksitas', 'Drs. Supriyanto, M.Cs', 'Penerbit ITB', 2020, 5, 6, 'RAK-D1-03', NOW());

-- 5. Insert Transaksi Peminjaman Demo
INSERT INTO `D121241059_peminjaman` (`id`, `kode_transaksi`, `anggota_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `petugas_id`, `catatan`, `created_at`) VALUES
(1, 'PJ-D121241059-20261101-0001', 59, '2026-11-01', '2026-11-08', 'dikembalikan', 2, 'Selesai dikembalikan dalam kondisi prima', '2026-11-01 09:00:00'),
(2, 'PJ-D121241059-20261125-0002', 1, '2026-11-25', '2026-12-02', 'disetujui', 2, 'Dipinjam untuk tugas akhir', '2026-11-25 10:30:00'),
(3, 'PJ-D121241059-20261130-0003', 59, '2026-11-30', '2026-12-07', 'diajukan', NULL, 'Peminjaman untuk modul praktikum web', '2026-11-30 08:15:00');

INSERT INTO `D121241059_detail_peminjaman` (`id`, `peminjaman_id`, `buku_id`, `tanggal_kembali`, `denda`, `status_buku`) VALUES
(1, 1, 1, '2026-11-07', 0.00, 'dikembalikan'),
(2, 2, 3, NULL, 0.00, 'dipinjam'),
(3, 3, 2, NULL, 0.00, 'diajukan');

-- 6. Insert Log Aktivitas Awal
INSERT INTO `D121241059_log_aktivitas` (`id`, `user_id`, `aktivitas`, `ip_address`, `created_at`) VALUES
(1, 1, 'Inisialisasi sistem database elibrary_D121241059', '127.0.0.1', NOW()),
(2, 2, 'Persetujuan transaksi peminjaman PJ-D121241059-20261125-0002', '127.0.0.1', NOW());
