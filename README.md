# Sistem E-Library Kampus (NIM: 220101001)

Aplikasi web sistem manajemen perpustakaan kampus berbasis **PHP 8 Native (Object-Oriented Programming)** dan basis data **MySQL/MariaDB Relasional 3NF**, dirancang tanpa dependensi framework eksternal untuk siap dijalankan langsung di lingkungan **XAMPP** atau **Laragon** dengan antarmuka **phpMyAdmin**.

---

## Identitas Parameter Proyek

Sesuai dengan ketentuan parameter unik penamaan berbasis NIM:
- **NIM Acuan**: `220101001` *(dapat disesuaikan pada file `config/config.php`)*
- **Nama Basis Data**: `elibrary_220101001`
- **Prefix Tabel**: `220101001_`
- **Akun Utama Administrator**: `admin_220101001`
- **Pola Format Kode Buku**: `BK-220101001-001`
- **Namespace Session**: `elibrary_220101001`

---

## Fitur Utama Sistem

1. **Autentikasi & Keamanan Berlapis**:
   - Sistem login multi-peran (*Role-Based Access Control*): `admin`, `petugas`, dan `mahasiswa`.
   - Regenerasi ID Sesi (`session_regenerate_id(true)`) setelah login untuk memitigasi *Session Fixation*.
   - Cookie sesi aman dengan konfigurasi flag `httponly=true`, `samesite=Lax`, dan namespace isolasi sesi.
   - Hash kata sandi terstandarisasi menggunakan algoritma `password_hash()` dan verifikasi `password_verify()`.
   - Perlindungan menyeluruh dari *Cross-Site Request Forgery* (CSRF) pada seluruh form `POST` dengan verifikasi `hash_equals()`.
   - Pencegahan *SQL Injection* 100% menggunakan PDO Prepared Statements tanpa konkatenasi string SQL.
   - Pencegahan *Cross-Site Scripting* (XSS) melalui sanitasi output `htmlspecialchars()` di setiap antarmuka.

2. **Manajemen Koleksi Buku**:
   - Operasi CRUD (Create, Read, Update, Delete) lengkap: kode buku otomatis, judul, penulis, penerbit, tahun terbit, kategori, jumlah stok, dan lokasi rak.
   - Pencarian cerdas *multi-field* (judul, kode, penulis) dan filter klasifikasi kategori buku.
   - Halaman detail buku untuk mahasiswa dan petugas.

3. **Manajemen Kategori Buku**:
   - Operasi CRUD kategori koleksi.
   - *Integrity constraint check*: kategori yang sedang digunakan oleh buku dilindungi dari penghapusan.

4. **Manajemen Anggota Mahasiswa**:
   - Operasi CRUD data anggota: NIM, nama lengkap, email, program studi, kontak, dan status keaktifan.
   - Pembuatan akun pengguna otomatis (`mhs_[NIM]`) saat pendaftaran anggota baru berlangsung.

5. **Sirkulasi Peminjaman & Pengembalian Terkelola**:
   - Mahasiswa dapat mengajukan peminjaman buku melalui katalog.
   - Petugas/Admin memverifikasi pengajuan dengan opsi menyetujui atau menolak.
   - **Transaksi Basis Data Atomik (`PDO::beginTransaction`, `commit`, `rollBack`)**:
     - Saat peminjaman disetujui, stok buku berkurang secara transaksional.
     - Saat buku dikembalikan, stok buku bertambah kembali secara transaksional.
   - Perhitungan otomatis keterlambatan dan nominal denda (Rp 1.000 / hari keterlambatan) jika melewati tanggal jatuh tempo.
   - Riwayat sirkulasi personal untuk masing-masing mahasiswa.

6. **Pusat Laporan Terpadu (JOIN Queries)**:
   - **Laporan Koleksi Buku**: relasi JOIN tabel buku dan kategori.
   - **Laporan Anggota**: rekap data mahasiswa aktif dan akun terkait.
   - **Laporan Transaksi Sirkulasi**: relasi JOIN multi-tabel (`peminjaman`, `anggota`, `detail_peminjaman`, `buku`, dan `users`).
   - **Laporan Keterlambatan & Denda**: query perhitungan selisih tanggal (`DATEDIFF`) dan total denda.
   - Fitur cetak ramah cetak (*print-friendly stylesheet*).

---

##  Struktur Arsitektur Direktori

```text
├── assets/
│   ├── css/
│   │   └── style.css            # Desain antarmuka modern & print style
│   └── js/
│       └── app.js              # Interaktivitas minimal, alert auto-dismiss & dialog konfirmasi
├── config/
│   ├── config.php              # Konstanta NIM, URL, konfigurasi session & helper
│   └── database.php            # Koneksi database helper
├── database/
│   └── elibrary_220101001.sql  # Skema 3NF DDL, DML, constraint FK & seed data
├── includes/
│   ├── header.php              # Header global, navigasi atas & flash message
│   ├── sidebar.php             # Navigasi samping dinamis sesuai role pengguna
│   └── footer.php              # Penutup layout & pemuatan skrip
├── public/
│   ├── anggota/                # Modul CRUD Data Anggota
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── buku/                   # Modul CRUD & Katalog Buku
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── detail.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── kategori/               # Modul CRUD Kategori Buku
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── laporan/                # Modul Pelaporan & Print
│   │   ├── anggota.php
│   │   ├── buku.php
│   │   ├── index.php
│   │   ├── keterlambatan.php
│   │   └── peminjaman.php
│   ├── peminjaman/             # Modul Sirkulasi Pinjam & Kembali
│   │   ├── ajukan.php
│   │   ├── index.php
│   │   ├── kembalikan.php
│   │   ├── riwayat.php
│   │   ├── setujui.php
│   │   └── tolak.php
│   ├── dashboard.php           # Dashboard statistik sesuai role
│   ├── index.php               # Pintu masuk (redirect login/dashboard)
│   ├── login.php               # Form otentikasi login
│   └── logout.php              # Pembersihan sesi login
├── src/
│   ├── Anggota.php             # Model & Repository Anggota
│   ├── Auth.php                # Layanan Otentikasi & Otorisasi
│   ├── Buku.php                # Model & Repository Koleksi Buku
│   ├── Csrf.php                # Generator & Validator Token CSRF
│   ├── Database.php            # Singleton Database Connection Wrapper
│   ├── Kategori.php            # Model & Repository Kategori
│   ├── Peminjaman.php          # Service Transaksi Sirkulasi & Pelaporan
│   └── Validator.php           # Komponen Validasi Input Sisi Server
└── README.md
```

---

## Skema Basis Data (Bentuk Normal Ketiga / 3NF)

Seluruh entitas dirancang terbebas dari anomali pembaruan (*update, insertion, deletion anomalies*) dengan pemenuhan 1NF, 2NF, dan 3NF:

1. **`220101001_users`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `username` (VARCHAR(50), UNIQUE)
   - `password` (VARCHAR(255))
   - `role` (ENUM('admin', 'petugas', 'mahasiswa'))
   - `nama_lengkap` (VARCHAR(100))
   - `created_at`, `updated_at` (DATETIME)

2. **`220101001_anggota`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `user_id` (FK ke `users.id`, NULLABLE, UNIQUE)
   - `nim` (VARCHAR(20), UNIQUE)
   - `nama` (VARCHAR(100))
   - `email` (VARCHAR(100), UNIQUE)
   - `program_studi` (VARCHAR(80))
   - `no_telepon` (VARCHAR(20), NULLABLE)
   - `status_aktif` (ENUM('aktif', 'nonaktif'))
   - `created_at`, `updated_at` (DATETIME)

3. **`220101001_kategori`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `nama_kategori` (VARCHAR(60), UNIQUE)
   - `deskripsi` (VARCHAR(255), NULLABLE)
   - `created_at` (DATETIME)

4. **`220101001_buku`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `kode_buku` (VARCHAR(30), UNIQUE)
   - `judul` (VARCHAR(200))
   - `penulis` (VARCHAR(100))
   - `penerbit` (VARCHAR(100))
   - `tahun_terbit` (SMALLINT UNSIGNED)
   - `kategori_id` (FK ke `kategori.id`)
   - `stok` (INT)
   - `lokasi_rak` (VARCHAR(30))
   - `created_at`, `updated_at` (DATETIME)

5. **`220101001_peminjaman`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `kode_transaksi` (VARCHAR(40), UNIQUE)
   - `anggota_id` (FK ke `anggota.id`)
   - `tanggal_pinjam` (DATE)
   - `tanggal_jatuh_tempo` (DATE)
   - `status` (ENUM('diajukan', 'disetujui', 'ditolak', 'dikembalikan'))
   - `petugas_id` (FK ke `users.id`, NULLABLE)
   - `catatan` (VARCHAR(255), NULLABLE)
   - `created_at`, `updated_at` (DATETIME)

6. **`220101001_detail_peminjaman`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `peminjaman_id` (FK ke `peminjaman.id` ON DELETE CASCADE)
   - `buku_id` (FK ke `buku.id`)
   - `tanggal_kembali` (DATE, NULLABLE)
   - `denda` (DECIMAL(10,2))
   - `status_buku` (ENUM('diajukan', 'dipinjam', 'dikembalikan', 'ditolak'))

7. **`220101001_log_aktivitas`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `user_id` (FK ke `users.id`, NULLABLE)
   - `aktivitas` (VARCHAR(255))
   - `ip_address` (VARCHAR(45))
   - `created_at` (DATETIME)

---

## Akun Demo Terdaftar

Semua akun demo menggunakan kata sandi bawaan: **`password123`**

| Peran (Role) | Username | Password | Deskripsi Pengguna |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin_220101001` | `password123` | Akses menyeluruh master data, sirkulasi & laporan |
| **Petugas Pustaka** | `petugas_220101001` | `password123` | Pengelolaan buku, sirkulasi & laporan |
| **Mahasiswa 1** | `mhs_220101001` | `password123` | Ahmad Rizky Pratama (NIM: 220101001) |
| **Mahasiswa 2** | `mhs_220101002` | `password123` | Siti Nurhaliza (NIM: 220101002) |

---

## 💻 Panduan Instalasi & Menjalankan di XAMPP / Laragon

### A. Menggunakan XAMPP
1. Salin atau letakkan folder proyek ini ke dalam direktori:
   `C:\xampp\htdocs\elibrary`
2. Buka **XAMPP Control Panel**, lalu aktifkan modul **Apache** dan **MySQL** (klik tombol *Start*).
3. Buka browser dan buka **phpMyAdmin**:
   `http://localhost/phpmyadmin`
4. Pilih tab **Import** (atau buat database baru bernama `elibrary_220101001` lalu pilih Import).
5. Pilih file SQL:
   `C:\xampp\htdocs\elibrary\database\elibrary_220101001.sql`
   kemudian klik tombol **Import / Go**.
6. Akses aplikasi melalui browser:
   `http://localhost/elibrary/public/`

### B. Menggunakan Laragon
1. Letakkan folder proyek pada direktori:
   `C:\laragon\www\elibrary`
2. Klik tombol **Start All** pada aplikasi Laragon.
3. Buka **Database / HeidiSQL / phpMyAdmin** dari menu Laragon.
4. Buka tab execute SQL dan jalankan skrip dari file `database/elibrary_220101001.sql`.
5. Akses melalui browser pada alamat:
   `http://elibrary.test/public/` atau `http://localhost/elibrary/public/`

---

## Aspek Keamanan & Kepatuhan Standar

1. **PSR-1 & PSR-12**: Struktur kelas rapi, indentasi 4 spasi standar, kurung kurawal terstandar, dan `declare(strict_types=1);` aktif di seluruh file PHP.
2. **XSS Protection**: Seluruh teks dinamis di antarmuka disanitasi menggunakan helper `e()` yang mengeksekusi `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.
3. **CSRF Protection**: Form `POST` menyematkan token terenkripsi acak yang diverifikasi menggunakan perbandingan waktu konstan `hash_equals()`.
4. **Prepared Statements**: Akses basis data murni memanfaatkan `PDO::prepare()` dan `execute()` dengan tipe data eksplisit.
5. **Database Transaction**: Perubahan status peminjaman, pemotongan stok buku, dan pemulihan stok saat pengembalian dieksekusi di dalam blok `beginTransaction()` dan dilindungi mekanisme *rollback* apabila terjadi anomali.
