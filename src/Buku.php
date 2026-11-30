<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Buku
{
    private PDO $db;
    private string $table;
    private string $tableKategori;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
        $this->table = DB_PREFIX . 'buku';
        $this->tableKategori = DB_PREFIX . 'kategori';
    }

    /**
     * Mengambil daftar buku dengan pencarian, filter kategori, dan JOIN kategori
     */
    public function getAll(string $search = '', ?int $kategoriId = null, string $orderBy = 'b.id DESC'): array
    {
        $sql = "
            SELECT b.*, k.nama_kategori
            FROM {$this->table} b
            LEFT JOIN {$this->tableKategori} k ON b.kategori_id = k.id
            WHERE 1=1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (b.judul LIKE :search OR b.kode_buku LIKE :search OR b.penulis LIKE :search OR b.penerbit LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        if ($kategoriId !== null && $kategoriId > 0) {
            $sql .= " AND b.kategori_id = :kategori_id";
            $params['kategori_id'] = $kategoriId;
        }

        $sql .= " ORDER BY {$orderBy}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Mencari buku berdasarkan ID lengkap dengan nama kategori
     */
    public function find(int $id): ?array
    {
        $sql = "
            SELECT b.*, k.nama_kategori
            FROM {$this->table} b
            LEFT JOIN {$this->tableKategori} k ON b.kategori_id = k.id
            WHERE b.id = :id
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Menambah buku baru
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO {$this->table} 
            (kode_buku, judul, penulis, penerbit, tahun_terbit, kategori_id, stok, lokasi_rak)
            VALUES 
            (:kode_buku, :judul, :penulis, :penerbit, :tahun_terbit, :kategori_id, :stok, :lokasi_rak)
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'kode_buku'    => $data['kode_buku'],
            'judul'        => $data['judul'],
            'penulis'      => $data['penulis'],
            'penerbit'     => $data['penerbit'],
            'tahun_terbit' => (int)$data['tahun_terbit'],
            'kategori_id'  => (int)$data['kategori_id'],
            'stok'         => (int)$data['stok'],
            'lokasi_rak'   => $data['lokasi_rak']
        ]);
    }

    /**
     * Mengubah data buku
     */
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE {$this->table}
            SET kode_buku = :kode_buku,
                judul = :judul,
                penulis = :penulis,
                penerbit = :penerbit,
                tahun_terbit = :tahun_terbit,
                kategori_id = :kategori_id,
                stok = :stok,
                lokasi_rak = :lokasi_rak
            WHERE id = :id
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'           => $id,
            'kode_buku'    => $data['kode_buku'],
            'judul'        => $data['judul'],
            'penulis'      => $data['penulis'],
            'penerbit'     => $data['penerbit'],
            'tahun_terbit' => (int)$data['tahun_terbit'],
            'kategori_id'  => (int)$data['kategori_id'],
            'stok'         => (int)$data['stok'],
            'lokasi_rak'   => $data['lokasi_rak']
        ]);
    }

    /**
     * Menghapus buku (cek relasi peminjaman)
     */
    public function delete(int $id): bool
    {
        $tableDetail = DB_PREFIX . 'detail_peminjaman';
        $check = $this->db->prepare("SELECT COUNT(*) FROM {$tableDetail} WHERE buku_id = :id");
        $check->execute(['id' => $id]);
        if ((int)$check->fetchColumn() > 0) {
            throw new Exception("Buku tidak dapat dihapus karena tercatat dalam riwayat peminjaman.");
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Generate kode buku otomatis dengan pola BK-[NIM]-[NOMOR]
     */
    public function generateKodeBuku(): string
    {
        $stmt = $this->db->query("SELECT MAX(id) as max_id FROM {$this->table}");
        $row = $stmt->fetch();
        $nextId = ((int)($row['max_id'] ?? 0)) + 1;
        return sprintf('BK-%s-%03d', APP_NIM, $nextId);
    }

    /**
     * Total buku dan total stok
     */
    public function getStatistik(): array
    {
        $stmt = $this->db->query("
            SELECT COUNT(*) AS total_judul, COALESCE(SUM(stok), 0) AS total_eksemplar 
            FROM {$this->table}
        ");
        return $stmt->fetch() ?: ['total_judul' => 0, 'total_eksemplar' => 0];
    }
}
