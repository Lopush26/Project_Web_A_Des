<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Peminjaman
{
    private PDO $db;
    private string $table;
    private string $tableDetail;
    private string $tableBuku;
    private string $tableAnggota;
    private string $tableUsers;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
        $this->table = DB_PREFIX . 'peminjaman';
        $this->tableDetail = DB_PREFIX . 'detail_peminjaman';
        $this->tableBuku = DB_PREFIX . 'buku';
        $this->tableAnggota = DB_PREFIX . 'anggota';
        $this->tableUsers = DB_PREFIX . 'users';
    }

    /**
     * Mahasiswa mengajukan peminjaman buku
     * Status awal: 'diajukan'
     */
    public function ajukan(int $anggotaId, int $bukuId, string $tanggalPinjam, ?string $catatan = null): string
    {
        $this->db->beginTransaction();

        try {
            // Cek status keaktifan anggota
            $stmtAnggota = $this->db->prepare("SELECT status_aktif FROM {$this->tableAnggota} WHERE id = :id");
            $stmtAnggota->execute(['id' => $anggotaId]);
            $statusAnggota = $stmtAnggota->fetchColumn();

            if ($statusAnggota !== 'aktif') {
                throw new Exception("Status keanggotaan Anda tidak aktif. Tidak dapat meminjam buku.");
            }

            // Cek ketersediaan stok buku
            $stmtBuku = $this->db->prepare("SELECT stok, judul FROM {$this->tableBuku} WHERE id = :id FOR UPDATE");
            $stmtBuku->execute(['id' => $bukuId]);
            $buku = $stmtBuku->fetch();

            if (!$buku) {
                throw new Exception("Buku tidak ditemukan.");
            }

            if ((int)$buku['stok'] < 1) {
                throw new Exception("Stok buku '{$buku['judul']}' sedang kosong. Tidak dapat meminjam.");
            }

            // Hitung jatuh tempo
            $pinjamDate = new DateTime($tanggalPinjam);
            $jatuhTempo = (clone $pinjamDate)->modify('+' . MAX_PINJAM_HARI . ' days')->format('Y-m-d');

            // Generate Kode Transaksi PJ-[NIM]-YYYYMMDD-XXXX
            $kodeTransaksi = 'PJ-' . APP_NIM . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            // Simpan header peminjaman
            $stmtHeader = $this->db->prepare("
                INSERT INTO {$this->table} 
                (kode_transaksi, anggota_id, tanggal_pinjam, tanggal_jatuh_tempo, status, catatan, created_at)
                VALUES 
                (:kode, :anggota_id, :tgl_pinjam, :jatuh_tempo, 'diajukan', :catatan, NOW())
            ");
            $stmtHeader->execute([
                'kode'        => $kodeTransaksi,
                'anggota_id'  => $anggotaId,
                'tgl_pinjam'  => $tanggalPinjam,
                'jatuh_tempo' => $jatuhTempo,
                'catatan'     => $catatan
            ]);

            $peminjamanId = (int)$this->db->lastInsertId();

            // Simpan detail peminjaman
            $stmtDetail = $this->db->prepare("
                INSERT INTO {$this->tableDetail} (peminjaman_id, buku_id, status_buku)
                VALUES (:peminjaman_id, :buku_id, 'diajukan')
            ");
            $stmtDetail->execute([
                'peminjaman_id' => $peminjamanId,
                'buku_id'       => $bukuId
            ]);

            $this->db->commit();
            return $kodeTransaksi;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Admin/petugas menyetujui peminjaman: stok berkurang secara transaksional
     */
    public function setujui(int $peminjamanId, int $petugasId): bool
    {
        $this->db->beginTransaction();

        try {
            // Ambil data peminjaman
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $peminjamanId]);
            $pinjam = $stmt->fetch();

            if (!$pinjam) {
                throw new Exception("Data peminjaman tidak ditemukan.");
            }

            if ($pinjam['status'] !== 'diajukan') {
                throw new Exception("Hanya peminjaman dengan status 'diajukan' yang dapat disetujui.");
            }

            // Ambil daftar buku yang dipinjam
            $stmtDetail = $this->db->prepare("SELECT buku_id FROM {$this->tableDetail} WHERE peminjaman_id = :id");
            $stmtDetail->execute(['id' => $peminjamanId]);
            $details = $stmtDetail->fetchAll();

            foreach ($details as $item) {
                $bukuId = (int)$item['buku_id'];

                // Kunci dan cek stok buku
                $stmtCheck = $this->db->prepare("SELECT stok, judul FROM {$this->tableBuku} WHERE id = :bid FOR UPDATE");
                $stmtCheck->execute(['bid' => $bukuId]);
                $buku = $stmtCheck->fetch();

                if (!$buku || (int)$buku['stok'] < 1) {
                    throw new Exception("Stok untuk buku '{$buku['judul']}' sudah habis.");
                }

                // Kurangi stok buku
                $stmtKurang = $this->db->prepare("UPDATE {$this->tableBuku} SET stok = stok - 1 WHERE id = :bid");
                $stmtKurang->execute(['bid' => $bukuId]);
            }

            // Update status detail menjadi 'dipinjam'
            $stmtUpDetail = $this->db->prepare("UPDATE {$this->tableDetail} SET status_buku = 'dipinjam' WHERE peminjaman_id = :id");
            $stmtUpDetail->execute(['id' => $peminjamanId]);

            // Update header peminjaman
            $stmtUpHeader = $this->db->prepare("
                UPDATE {$this->table}
                SET status = 'disetujui',
                    petugas_id = :petugas_id,
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmtUpHeader->execute([
                'petugas_id' => $petugasId,
                'id'         => $peminjamanId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Admin/petugas menolak peminjaman
     */
    public function tolak(int $peminjamanId, int $petugasId, ?string $alasan = null): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("SELECT status, catatan FROM {$this->table} WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $peminjamanId]);
            $pinjam = $stmt->fetch();

            if (!$pinjam || $pinjam['status'] !== 'diajukan') {
                throw new Exception("Hanya peminjaman dengan status 'diajukan' yang dapat ditolak.");
            }

            $catatanBaru = ($pinjam['catatan'] ? $pinjam['catatan'] . ' | Alasan Ditolak: ' : 'Alasan Ditolak: ') . ($alasan ?? 'Tidak memenuhi syarat');

            $stmtUp = $this->db->prepare("
                UPDATE {$this->table}
                SET status = 'ditolak',
                    petugas_id = :petugas_id,
                    catatan = :catatan,
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmtUp->execute([
                'petugas_id' => $petugasId,
                'catatan'    => $catatanBaru,
                'id'         => $peminjamanId
            ]);

            $stmtDetail = $this->db->prepare("UPDATE {$this->tableDetail} SET status_buku = 'ditolak' WHERE peminjaman_id = :id");
            $stmtDetail->execute(['id' => $peminjamanId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Proses pengembalian buku: stok bertambah secara transaksional, hitung denda otomatis jika telat
     */
    public function kembalikan(int $peminjamanId, string $tanggalKembali): array
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $peminjamanId]);
            $pinjam = $stmt->fetch();

            if (!$pinjam) {
                throw new Exception("Data peminjaman tidak ditemukan.");
            }

            if ($pinjam['status'] !== 'disetujui') {
                throw new Exception("Hanya peminjaman yang sedang berstatus 'disetujui' (dipinjam) yang dapat dikembalikan.");
            }

            // Hitung denda jika tanggal kembali > tanggal jatuh tempo
            $tglJatuhTempo = new DateTime($pinjam['tanggal_jatuh_tempo']);
            $tglRealKembali = new DateTime($tanggalKembali);
            $totalHariTerlambat = 0;
            $dendaPerBuku = 0;

            if ($tglRealKembali > $tglJatuhTempo) {
                $diff = $tglJatuhTempo->diff($tglRealKembali);
                $totalHariTerlambat = (int)$diff->days;
                $dendaPerBuku = $totalHariTerlambat * DENDA_PER_HARI;
            }

            // Ambil semua detail buku
            $stmtDetail = $this->db->prepare("SELECT id, buku_id FROM {$this->tableDetail} WHERE peminjaman_id = :id");
            $stmtDetail->execute(['id' => $peminjamanId]);
            $details = $stmtDetail->fetchAll();

            $totalDenda = 0;
            foreach ($details as $item) {
                $bukuId = (int)$item['buku_id'];

                // Tambah stok buku kembali
                $stmtTambah = $this->db->prepare("UPDATE {$this->tableBuku} SET stok = stok + 1 WHERE id = :bid");
                $stmtTambah->execute(['bid' => $bukuId]);

                // Update detail
                $stmtUpDet = $this->db->prepare("
                    UPDATE {$this->tableDetail} 
                    SET tanggal_kembali = :tgl_kembali,
                        denda = :denda,
                        status_buku = 'dikembalikan'
                    WHERE id = :did
                ");
                $stmtUpDet->execute([
                    'tgl_kembali' => $tanggalKembali,
                    'denda'       => $dendaPerBuku,
                    'did'         => $item['id']
                ]);

                $totalDenda += $dendaPerBuku;
            }

            // Update status peminjaman jadi dikembalikan
            $stmtUp = $this->db->prepare("
                UPDATE {$this->table}
                SET status = 'dikembalikan',
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmtUp->execute(['id' => $peminjamanId]);

            $this->db->commit();

            return [
                'hari_terlambat' => $totalHariTerlambat,
                'total_denda'    => $totalDenda
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Mengambil daftar peminjaman dengan relasi JOIN lengkap
     */
    public function getAll(?string $status = null, ?int $anggotaId = null, string $search = ''): array
    {
        $sql = "
            SELECT p.*, 
                   a.nim, a.nama AS nama_anggota, a.program_studi,
                   b.judul AS judul_buku, b.kode_buku,
                   dp.tanggal_kembali, dp.denda, dp.buku_id,
                   u.nama_lengkap AS nama_petugas
            FROM {$this->table} p
            JOIN {$this->tableAnggota} a ON p.anggota_id = a.id
            JOIN {$this->tableDetail} dp ON dp.peminjaman_id = p.id
            JOIN {$this->tableBuku} b ON dp.buku_id = b.id
            LEFT JOIN {$this->tableUsers} u ON p.petugas_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= " AND p.status = :status";
            $params['status'] = $status;
        }

        if ($anggotaId !== null && $anggotaId > 0) {
            $sql .= " AND p.anggota_id = :anggota_id";
            $params['anggota_id'] = $anggotaId;
        }

        if ($search !== '') {
            $sql .= " AND (p.kode_transaksi LIKE :search OR a.nim LIKE :search OR a.nama LIKE :search OR b.judul LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil 1 transaksi peminjaman lengkap berdasarkan ID
     */
    public function find(int $id): ?array
    {
        $sql = "
            SELECT p.*, 
                   a.nim, a.nama AS nama_anggota, a.email AS email_anggota, a.program_studi,
                   b.judul AS judul_buku, b.kode_buku, b.penulis, b.lokasi_rak,
                   dp.id AS detail_id, dp.buku_id, dp.tanggal_kembali, dp.denda, dp.status_buku,
                   u.nama_lengkap AS nama_petugas
            FROM {$this->table} p
            JOIN {$this->tableAnggota} a ON p.anggota_id = a.id
            JOIN {$this->tableDetail} dp ON dp.peminjaman_id = p.id
            JOIN {$this->tableBuku} b ON dp.buku_id = b.id
            LEFT JOIN {$this->tableUsers} u ON p.petugas_id = u.id
            WHERE p.id = :id
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Laporan keterlambatan pengembalian buku (Query JOIN)
     */
    public function getLaporanKeterlambatan(): array
    {
        $sql = "
            SELECT p.id, p.kode_transaksi, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status,
                   a.nim, a.nama AS nama_anggota, a.program_studi,
                   b.kode_buku, b.judul AS judul_buku,
                   dp.tanggal_kembali, dp.denda,
                   CASE 
                       WHEN p.status = 'disetujui' AND CURDATE() > p.tanggal_jatuh_tempo 
                           THEN DATEDIFF(CURDATE(), p.tanggal_jatuh_tempo)
                       WHEN p.status = 'dikembalikan' AND dp.tanggal_kembali > p.tanggal_jatuh_tempo
                           THEN DATEDIFF(dp.tanggal_kembali, p.tanggal_jatuh_tempo)
                       ELSE 0
                   END AS hari_telat,
                   CASE 
                       WHEN p.status = 'disetujui' AND CURDATE() > p.tanggal_jatuh_tempo 
                           THEN DATEDIFF(CURDATE(), p.tanggal_jatuh_tempo) * " . DENDA_PER_HARI . "
                       WHEN p.status = 'dikembalikan'
                           THEN dp.denda
                       ELSE 0
                   END AS estimasi_denda
            FROM {$this->table} p
            JOIN {$this->tableAnggota} a ON p.anggota_id = a.id
            JOIN {$this->tableDetail} dp ON dp.peminjaman_id = p.id
            JOIN {$this->tableBuku} b ON dp.buku_id = b.id
            WHERE (p.status = 'disetujui' AND CURDATE() > p.tanggal_jatuh_tempo)
               OR (p.status = 'dikembalikan' AND dp.denda > 0)
            ORDER BY hari_telat DESC
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Statistik dashboard peminjaman
     */
    public function getStatistik(): array
    {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) AS total_transaksi,
                SUM(CASE WHEN status = 'diajukan' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) AS aktif,
                SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) AS kembali,
                SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) AS ditolak
            FROM {$this->table}
        ");
        return $stmt->fetch() ?: ['total_transaksi' => 0, 'pending' => 0, 'aktif' => 0, 'kembali' => 0, 'ditolak' => 0];
    }
}
