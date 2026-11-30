<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Kategori
{
    private PDO $db;
    private string $table;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
        $this->table = DB_PREFIX . 'kategori';
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY nama_kategori ASC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nama_kategori, deskripsi)
            VALUES (:nama_kategori, :deskripsi)
        ");
        return $stmt->execute([
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi'     => $data['deskripsi'] ?? null
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET nama_kategori = :nama_kategori,
                deskripsi = :deskripsi
            WHERE id = :id
        ");
        return $stmt->execute([
            'id'            => $id,
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi'     => $data['deskripsi'] ?? null
        ]);
    }

    public function delete(int $id): bool
    {
        // Cek apakah ada buku yang terhubung ke kategori ini
        $tableBuku = DB_PREFIX . 'buku';
        $check = $this->db->prepare("SELECT COUNT(*) FROM {$tableBuku} WHERE kategori_id = :id");
        $check->execute(['id' => $id]);
        if ((int)$check->fetchColumn() > 0) {
            throw new Exception("Kategori tidak dapat dihapus karena masih digunakan oleh beberapa buku.");
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
