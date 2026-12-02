# Sistem E-Library Kampus (NIM: D121241059)

Aplikasi web sistem manajemen perpustakaan kampus berbasis **PHP 8 Native (Object-Oriented Programming)** dan basis data **MySQL/MariaDB Relasional 3NF**, dirancang tanpa dependensi framework eksternal untuk siap dijalankan langsung di lingkungan **XAMPP** atau **Laragon** dengan antarmuka **phpMyAdmin**.

---

## Identitas Parameter Proyek

Sesuai dengan ketentuan parameter unik penamaan berbasis NIM:
- **NIM Acuan**: `D121241059` *(dapat disesuaikan pada file `config/config.php`)*
- **Nama Basis Data**: `elibrary_D121241059`
- **Prefix Tabel**: `D121241059_`
- **Akun Utama Administrator**: `admin_D121241059`
- **Pola Format Kode Buku**: `BK-D121241059-001`
- **Namespace Session**: `elibrary_D121241059`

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
│   └── elibrary_nim.sql  # Skema 3NF DDL, DML, constraint FK & seed data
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

1. **`D121241059_users`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `username` (VARCHAR(50), UNIQUE)
   - `password` (VARCHAR(255))
   - `role` (ENUM('admin', 'petugas', 'mahasiswa'))
   - `nama_lengkap` (VARCHAR(100))
   - `created_at`, `updated_at` (DATETIME)

2. **`D121241059_anggota`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `user_id` (FK ke `users.id`, NULLABLE, UNIQUE)
   - `nim` (VARCHAR(20), UNIQUE)
   - `nama` (VARCHAR(100))
   - `jenis_kelamin` (ENUM('L', 'P'), NULLABLE)
   - `tanggal_lahir` (DATE, NULLABLE)
   - `email` (VARCHAR(100), UNIQUE)
   - `program_studi` (VARCHAR(80))
   - `no_telepon` (VARCHAR(20), NULLABLE)
   - `status_aktif` (ENUM('aktif', 'nonaktif'))
   - `created_at`, `updated_at` (DATETIME)

3. **`D121241059_kategori`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `nama_kategori` (VARCHAR(60), UNIQUE)
   - `deskripsi` (VARCHAR(255), NULLABLE)
   - `created_at` (DATETIME)

4. **`D121241059_buku`**:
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

5. **`D121241059_peminjaman`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `kode_transaksi` (VARCHAR(40), UNIQUE)
   - `anggota_id` (FK ke `anggota.id`)
   - `tanggal_pinjam` (DATE)
   - `tanggal_jatuh_tempo` (DATE)
   - `status` (ENUM('diajukan', 'disetujui', 'ditolak', 'dikembalikan'))
   - `petugas_id` (FK ke `users.id`, NULLABLE)
   - `catatan` (VARCHAR(255), NULLABLE)
   - `created_at`, `updated_at` (DATETIME)

6. **`D121241059_detail_peminjaman`**:
   - `id` (PK, INT AUTO_INCREMENT)
   - `peminjaman_id` (FK ke `peminjaman.id` ON DELETE CASCADE)
   - `buku_id` (FK ke `buku.id`)
   - `tanggal_kembali` (DATE, NULLABLE)
   - `denda` (DECIMAL(10,2))
   - `status_buku` (ENUM('diajukan', 'dipinjam', 'dikembalikan', 'ditolak'))

7. **`D121241059_log_aktivitas`**:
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
| **Administrator** | `admin_D121241059` | `password123` | Akses menyeluruh master data, sirkulasi & laporan |
| **Petugas Pustaka** | `petugas_D121241059` | `password123` | Pengelolaan buku, sirkulasi & laporan |
| **Mahasiswa 1** | `mhs_D121241059` | `password123` | Khairul Alam (NIM: D121241059) |
| **Mahasiswa 2** | `mhs_D121241001` | `password123` | Mohamad Alief Nauval Mohi (NIM: D121241001) |

---

## 💻 Panduan Instalasi & Menjalankan di XAMPP / Laragon

### A. Menggunakan XAMPP
1. Salin atau letakkan folder proyek ini ke dalam direktori:
   `C:\xampp\htdocs\elibrary`
2. Buka **XAMPP Control Panel**, lalu aktifkan modul **Apache** dan **MySQL** (klik tombol *Start*).
3. Buka browser dan buka **phpMyAdmin**:
   `http://localhost/phpmyadmin`
4. Pilih tab **Import** (atau buat database baru bernama `elibrary_D121241059` lalu pilih Import).
5. Pilih file SQL:
   `C:\xampp\htdocs\elibrary\database\elibrary_nim.sql`
   kemudian klik tombol **Import / Go**.
6. Akses aplikasi melalui browser:
   `http://localhost/elibrary/public/`

### B. Menggunakan Laragon
1. Letakkan folder proyek pada direktori:
   `C:\laragon\www\elibrary`
2. Klik tombol **Start All** pada aplikasi Laragon.
3. Buka **Database / HeidiSQL / phpMyAdmin** dari menu Laragon.
4. Buka tab execute SQL dan jalankan skrip dari file `database/elibrary_nim.sql`.
5. Akses melalui browser pada alamat:
   `http://elibrary.test/public/` atau `http://localhost/elibrary/public/`

---

## Aspek Keamanan & Kepatuhan Standar

1. **PSR-1 & PSR-12**: Struktur kelas rapi, indentasi 4 spasi standar, kurung kurawal terstandar, dan `declare(strict_types=1);` aktif di seluruh file PHP.
2. **XSS Protection**: Seluruh teks dinamis di antarmuka disanitasi menggunakan helper `e()` yang mengeksekusi `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.
3. **CSRF Protection**: Form `POST` menyematkan token terenkripsi acak yang diverifikasi menggunakan perbandingan waktu konstan `hash_equals()`.
4. **Prepared Statements**: Akses basis data murni memanfaatkan `PDO::prepare()` dan `execute()` dengan tipe data eksplisit.
5. **Database Transaction**: Perubahan status peminjaman, pemotongan stok buku, dan pemulihan stok saat pengembalian dieksekusi di dalam blok `beginTransaction()` dan dilindungi mekanisme *rollback* apabila terjadi anomali.


---

## ❓ Jawaban Pertanyaan Konseptual (Modul 5, 6, dan 7)

Bagian ini menjawab sembilan pertanyaan konseptual dari ketiga modul beserta keterangan topik pembahasan dan keterkaitannya langsung dengan implementasi pada proyek **Sistem E-Library Kampus**.

---

### 📘 Modul 5: Arsitektur Server, Keamanan Web, dan OOP PHP

#### Q1. Protokol PHP-FPM *(Membahas tentang cara kerja FastCGI Process Manager dalam mengeksekusi skrip PHP)*
- **Penjelasan Konsep**:
  **PHP-FPM (*FastCGI Process Manager*)** adalah implementasi alternatif *FastCGI* untuk PHP yang bertugas mengelola sekumpulan proses pekerja (*worker pool*) secara persisten di memori. Berbeda dengan arsitektur CGI tradisional yang harus membuat proses baru untuk setiap permintaan HTTP, atau `mod_php` yang tertanam langsung di dalam proses Apache, PHP-FPM berjalan sebagai layanan (*daemon*) terpisah. Web server (seperti Nginx atau Apache dengan `mod_proxy_fcgi`) menerima permintaan HTTP dari klien, lalu meneruskan permintaan file `.php` ke PHP-FPM melalui protokol biner **FastCGI** (via *TCP socket* seperti `127.0.0.1:9000` atau *Unix domain socket*).
- **Kaitan dengan Proyek E-Library**:
  Ketika pengguna mengakses halaman seperti `public/dashboard.php` atau `public/buku/index.php`, web server tidak mengeksekusi kode PHP secara mentah sebagai teks, melainkan meneruskannya ke *worker* PHP (baik melalui PHP-FPM di Nginx/Laragon maupun modul handler PHP di XAMPP). Karena *worker* tetap siap di memori, proses *bootstrap* `config/config.php`, inisialisasi sesi, dan eksekusi kelas OOP di `src/` berlangsung jauh lebih cepat dan efisien di bawah beban banyak pengguna (misalnya banyak mahasiswa mengakses katalog secara bersamaan).

#### Q2. Keamanan CSRF *(Membahas tentang ancaman Cross-Site Request Forgery dan mekanisme mitigasinya)*
- **Penjelasan Konsep**:
  **CSRF (*Cross-Site Request Forgery*)** adalah serangan siber yang memaksa peramban pengguna yang sedang terautentikasi untuk mengirimkan permintaan HTTP berbahaya (seperti `POST` untuk menghapus data atau mengubah status transaksi) ke aplikasi web tanpa sepengetahuan pengguna tersebut. Karena peramban secara otomatis menyertakan *session cookie* pada setiap permintaan ke domain tujuan, server tidak dapat membedakan permintaan sah dengan permintaan palsu dari situs eksternal tanpa validasi tambahan.
- **Kaitan dengan Proyek E-Library**:
  Proyek ini mencegah CSRF secara menyeluruh melalui kelas `src/Csrf.php`:
  1. Setiap sesi menghasilkan token acak kriptografis 64 karakter heksadesimal menggunakan `bin2hex(random_bytes(32))`.
  2. Seluruh form `POST` (login, CRUD buku/anggota/kategori, pengajuan, persetujuan, penolakan, dan pengembalian buku) menyematkan `Csrf::field()`.
  3. Saat server menerima `POST`, `Csrf::verifyOrDie()` membandingkan token kiriman dengan token sesi menggunakan fungsi waktu konstan `hash_equals()` (mencegah *timing attack*) dan menghentikan eksekusi dengan HTTP `403 Forbidden` jika tidak cocok. Selain itu, cookie sesi diset dengan `samesite => 'Lax'` pada `config/config.php` sebagai lapisan pertahanan tambahan.

#### Q3. Enkapsulasi OOP *(Membahas tentang prinsip penyembunyian data dan pembatasan akses dalam Pemrograman Berorientasi Objek)*
- **Penjelasan Konsep**:
  **Enkapsulasi (*Encapsulation*)** adalah prinsip OOP yang membungkus data (*properties*) dan perilaku (*methods*) ke dalam satu unit kelas (*class*), serta membatasi akses langsung dari luar kelas menggunakan *access modifier* (`private`, `protected`, `public`). Tujuannya adalah menjaga integritas data internal agar hanya dapat dimodifikasi melalui metode publik yang terkontrol.
- **Kaitan dengan Proyek E-Library**:
  - Pada `src/Database.php`, properti `$instance` dan `$connection` dideklarasikan sebagai `private` dengan konstruktor `private function __construct()` (*Singleton Pattern*). Hal ini memastikan tidak ada kode eksternal yang dapat menimpa atau membuat koneksi PDO liar secara langsung; semua modul wajib memanggil `Database::getInstance()->getConnection()`.
  - Pada `src/Buku.php`, `src/Anggota.php`, `src/Kategori.php`, dan `src/Peminjaman.php`, koneksi `$db` dan nama tabel ber-prefix (`$table`, `$tableDetail`, dll.) bersifat `private`. Halaman di `public/` cukup memanggil method publik seperti `$pinjamModel->setujui($id, $petugasId)` tanpa perlu mengetahui detail struktur kueri maupun kunci baris SQL di dalamnya.
  - Pada `src/Validator.php`, *constructor property promotion* (`private array $data, private ?PDO $db = null`) dan array `$errors` bersifat `private`, sehingga hasil validasi hanya bisa dibaca melalui `getErrors()` dan `getFirstError()`.

---

### 📗 Modul 6: Transaksi Basis Data, Integritas Referensial, dan Normalisasi

#### Q1. Transaksi ACID *(Membahas tentang jaminan keandalan transaksi basis data: Atomicity, Consistency, Isolation, Durability)*
- **Penjelasan Konsep**:
  **ACID** adalah empat properti utama yang menjamin keandalan eksekusi transaksi pada sistem basis data relasional (seperti InnoDB di MySQL/MariaDB):
  - **Atomicity**: Seluruh rangkaian operasi dalam satu transaksi bersifat *all-or-nothing* (berhasil semua atau batal semua via `ROLLBACK`).
  - **Consistency**: Transaksi membawa basis data dari satu keadaan valid ke keadaan valid lainnya sesuai aturan/constraint.
  - **Isolation**: Transaksi yang berjalan bersamaan tidak saling mengganggu atau membaca data setengah matang.
  - **Durability**: Setelah transaksi di-`COMMIT`, perubahan tersimpan permanen meski sistem mengalami kegagalan daya.
- **Kaitan dengan Proyek E-Library**:
  Diimplementasikan pada `src/Peminjaman.php` (metode `ajukan()`, `setujui()`, `tolak()`, dan `kembalikan()`) serta `src/Anggota.php` (`create()`, `update()`). Contohnya pada `Peminjaman::setujui()`:
  1. Memulai transaksi dengan `$this->db->beginTransaction()`.
  2. Menggunakan klausa `SELECT ... FOR UPDATE` pada tabel `D121241059_peminjaman` dan `D121241059_buku` untuk mengunci baris (*row-level locking*) agar dua petugas tidak dapat menyetujui peminjaman buku terakhir secara bersamaan (*Isolation*).
  3. Mengurangi stok buku dan mengubah status peminjaman. Jika stok ternyata habis di tengah proses, blok `catch` memanggil `$this->db->rollBack()` sehingga stok dan status tetap konsisten (*Atomicity & Consistency*).

#### Q2. Aturan CASCADE *(Membahas tentang perilaku integritas referensial Foreign Key saat data induk diubah atau dihapus)*
- **Penjelasan Konsep**:
  Aturan **CASCADE** pada *Foreign Key* (`ON DELETE CASCADE` atau `ON UPDATE CASCADE`) menentukan bagaimana basis data secara otomatis merambatkan perubahan dari tabel induk (*parent*) ke tabel anak (*child*). Sebagai perbandingan, `ON DELETE RESTRICT` menolak penghapusan induk jika masih ada data anak, dan `ON DELETE SET NULL` mengubah referensi anak menjadi `NULL`.
- **Kaitan dengan Proyek E-Library**:
  Pada `database/elibrary_nim.sql`, aturan ini diterapkan secara selektif sesuai kebutuhan bisnis perpustakaan:
  - **`ON DELETE CASCADE` pada `D121241059_detail_peminjaman` (`fk_detail_peminjaman`)**: Jika satu header transaksi peminjaman dihapus, seluruh baris detail bukunya ikut terhapus otomatis agar tidak ada *orphan record*.
  - **`ON UPDATE CASCADE` pada seluruh Foreign Key**: Jika `id` pada tabel induk berubah, kolom referensi di tabel anak ikut menyesuaikan otomatis.
  - **`ON DELETE RESTRICT` pada `fk_buku_kategori`, `fk_peminjaman_anggota`, dan `fk_detail_buku`**: Sengaja *tidak* menggunakan `CASCADE` untuk penghapusan, agar buku yang masih tercatat dalam riwayat peminjaman atau kategori yang masih memiliki buku tidak terhapus secara tidak sengaja dan merusak riwayat audit.

#### Q3. Struktur 3NF *(Membahas tentang Normalisasi Bentuk Ketiga untuk menghilangkan redundansi dan anomali data)*
- **Penjelasan Konsep**:
  **3NF (*Third Normal Form*)** adalah tahapan normalisasi basis data yang mensyaratkan bahwa:
  1. Tabel sudah memenuhi **1NF** (setiap kolom bernilai atomik, tidak ada *repeating groups*).
  2. Tabel sudah memenuhi **2NF** (tidak ada ketergantungan parsial terhadap sebagian *composite primary key*).
  3. Tabel tidak memiliki **ketergantungan transitif** (*transitive dependency*), yaitu atribut non-kunci tidak boleh bergantung pada atribut non-kunci lainnya, melainkan hanya bergantung penuh pada *Primary Key*.
- **Kaitan dengan Proyek E-Library**:
  Skema `elibrary_D121241059` dirancang memenuhi 3NF:
  - Nama dan deskripsi kategori tidak disimpan berulang di tabel `D121241059_buku`, melainkan dipisah ke tabel `D121241059_kategori` dan direferensikan lewat `kategori_id`.
  - Data profil mahasiswa (NIM, prodi, email) dipisah dari kredensial autentikasi (`D121241059_users`) ke tabel `D121241059_anggota`.
  - Transaksi sirkulasi dipisah menjadi header (`D121241059_peminjaman`) dan item (`D121241059_detail_peminjaman`) sehingga tidak ada data peminjam atau judul buku yang diulang-ulang pada setiap baris transaksi.

---

### 📙 Modul 7: Kueri Aman, SQL Injection, dan Operasi JOIN

#### Q1. Prepared vs Concatenation *(Membahas tentang perbandingan Prepared Statements dan penggabungan string SQL langsung)*
- **Penjelasan Konsep**:
  - **String Concatenation** menggabungkan input pengguna langsung ke dalam string perintah SQL (contoh buruk: `"SELECT * FROM users WHERE username = '" . $_POST['username'] . "'"`). Basis data tidak dapat membedakan mana instruksi SQL dan mana data masukan.
  - **Prepared Statements** memisahkan struktur kueri SQL dari datanya. Templat kueri dengan *placeholder* (`:username` atau `?`) dikirim dan dikompilasi terlebih dahulu oleh mesin SQL, baru kemudian nilai parameter dikirim secara terpisah (*parameter binding*).
- **Kaitan dengan Proyek E-Library**:
  Seluruh kueri dinamis dalam proyek ini wajib menggunakan PDO *Prepared Statements* dengan `PDO::ATTR_EMULATE_PREPARES => false` (pada `src/Database.php`). Contohnya pada `Buku::getAll()` (`src/Buku.php`), kata kunci pencarian diikat melalui `$stmt->execute(['search' => "%{$search}%"])`. Selain aman, *prepared statements* juga meningkatkan efisiensi karena *execution plan* kueri dapat digunakan ulang oleh MySQL.

#### Q2. Dampak SQL Injection *(Membahas tentang risiko dan konsekuensi serangan injeksi SQL terhadap aplikasi web)*
- **Penjelasan Konsep**:
  **SQL Injection (SQLi)** terjadi ketika penyerang menyisipkan sintaks SQL berbahaya melalui input aplikasi (form login, kolom pencarian, atau parameter URL `GET`) sehingga mengubah logika asli kueri basis data.
- **Dampak & Kaitannya dengan Proyek E-Library**:
  Jika aplikasi tidak menggunakan *prepared statements*, dampak fatal yang dapat terjadi pada sistem E-Library antara lain:
  1. **Bypass Autentikasi**: Penyerang masuk ke akun `admin_D121241059` tanpa mengetahui kata sandi menggunakan payload seperti `' OR '1'='1`.
  2. **Pencurian Data Sensitif**: Mengekspos seluruh daftar mahasiswa (`D121241059_anggota`), email, nomor telepon, dan *password hash* (`D121241059_users`) melalui teknik *UNION-based SQLi*.
  3. **Manipulasi Data Bisnis**: Mengubah nilai `stok` buku, menghapus catatan `denda` keterlambatan, atau memanipulasi status peminjaman menjadi `disetujui` secara ilegal.
  4. **Penghancuran Basis Data**: Menjalankan perintah destruktif seperti `DROP TABLE` jika multi-query diizinkan.
  Proyek E-Library memitigasi seluruh risiko ini dengan memaksa penggunaan PDO *Prepared Statements* di seluruh kelas model dan melakukan validasi tipe data ketat (`(int)$_GET['id']`, `Validator.php`, dan `declare(strict_types=1);`).

#### Q3. LEFT vs INNER JOIN *(Membahas tentang perbedaan perilaku penggabungan tabel dalam mengambil data relasional)*
- **Penjelasan Konsep**:
  - **`INNER JOIN`**: Hanya mengembalikan baris data yang memiliki pasangan cocok (*matching key*) di **kedua** tabel yang digabungkan. Jika salah satu sisi tidak memiliki pasangan, baris tersebut tidak akan muncul di hasil kueri.
  - **`LEFT JOIN` (`LEFT OUTER JOIN`)**: Mengembalikan **seluruh** baris dari tabel sebelah kiri (*left table*), ditambah baris yang cocok dari tabel sebelah kanan. Jika tidak ada pasangan di tabel kanan, kolom dari tabel kanan akan diisi nilai `NULL`.
- **Kaitan dengan Proyek E-Library**:
  Keduanya digunakan secara tepat guna di dalam proyek:
  - **`INNER JOIN`** digunakan pada `Peminjaman::getAll()` (`src/Peminjaman.php`) untuk menggabungkan `peminjaman` -> `anggota` -> `detail_peminjaman` -> `buku`, karena setiap transaksi peminjaman yang sah pasti memiliki anggota dan buku yang dipinjam.
  - **`LEFT JOIN`** digunakan pada:
    1. `Peminjaman::getAll()` saat menggabungkan `peminjaman` dengan `D121241059_users` (`LEFT JOIN ... ON p.petugas_id = u.id`), karena transaksi berstatus `'diajukan'` belum memiliki `petugas_id` (`NULL`). Jika memakai `INNER JOIN`, pengajuan baru dari mahasiswa tidak akan pernah tampil!
    2. `Anggota::getAll()` (`LEFT JOIN D121241059_users u ON a.user_id = u.id`), karena ada data anggota seperti `Dimas Anggara` (seed data) yang `user_id`-nya `NULL` sehingga tetap harus muncul di daftar anggota.
    3. `Auth::login()` (`LEFT JOIN D121241059_anggota a ON a.user_id = u.id`), karena akun `admin` dan `petugas` tidak memiliki baris di tabel `anggota`.
