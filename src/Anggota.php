<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Anggota
{
    private PDO $db;
    private string $table;
    private string $tableUsers;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
        $this->table = DB_PREFIX . 'anggota';
        $this->tableUsers = DB_PREFIX . 'users';
    }

    /**
     * Ambil seluruh anggota dengan opsional pencarian dan filter status
     */
    public function getAll(string $search = '', ?string $status = null): array
    {
        $sql = "
            SELECT a.*, u.username
            FROM {$this->table} a
            LEFT JOIN {$this->tableUsers} u ON a.user_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (a.nim LIKE :search OR a.nama LIKE :search OR a.email LIKE :search OR a.program_studi LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        if ($status !== null && $status !== '') {
            $sql .= " AND a.status_aktif = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY a.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, u.username
            FROM {$this->table} a
            LEFT JOIN {$this->tableUsers} u ON a.user_id = u.id
            WHERE a.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = :uid LIMIT 1");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByNim(string $nim): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE nim = :nim LIMIT 1");
        $stmt->execute(['nim' => $nim]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Tambah anggota baru sekaligus membuat akun user mahasiswa jika belum ada
     */
    public function create(array $data, ?string $password = null): int
    {
        $this->db->beginTransaction();

        try {
            $userId = null;

            // Jika disediakan password atau otomatis buat akun mahasiswa
            $rawPassword = !empty($password) ? $password : 'password123';
            $hashedPassword = password_hash($rawPassword, PASSWORD_BCRYPT);
            $username = 'mhs_' . $data['nim'];

            // Cek apakah username sudah ada
            $checkUser = $this->db->prepare("SELECT id FROM {$this->tableUsers} WHERE username = :username");
            $checkUser->execute(['username' => $username]);
            $existingUser = $checkUser->fetch();

            if ($existingUser) {
                $userId = (int)$existingUser['id'];
            } else {
                $stmtUser = $this->db->prepare("
                    INSERT INTO {$this->tableUsers} (username, password, role, nama_lengkap, created_at)
                    VALUES (:username, :password, 'mahasiswa', :nama_lengkap, NOW())
                ");
                $stmtUser->execute([
                    'username'     => $username,
                    'password'     => $hashedPassword,
                    'nama_lengkap' => $data['nama']
                ]);
                $userId = (int)$this->db->lastInsertId();
            }

            // Simpan data anggota
            $stmtAnggota = $this->db->prepare("
                INSERT INTO {$this->table} 
                (user_id, nim, nama, jenis_kelamin, tanggal_lahir, email, program_studi, no_telepon, status_aktif, created_at)
                VALUES 
                (:user_id, :nim, :nama, :jenis_kelamin, :tanggal_lahir, :email, :program_studi, :no_telepon, :status_aktif, NOW())
            ");
            $stmtAnggota->execute([
                'user_id'       => $userId,
                'nim'           => $data['nim'],
                'nama'          => $data['nama'],
                'jenis_kelamin' => !empty($data['jenis_kelamin']) ? $data['jenis_kelamin'] : null,
                'tanggal_lahir' => !empty($data['tanggal_lahir']) ? $data['tanggal_lahir'] : null,
                'email'         => $data['email'],
                'program_studi' => $data['program_studi'],
                'no_telepon'    => !empty($data['no_telepon']) ? $data['no_telepon'] : null,
                'status_aktif'  => $data['status_aktif'] ?? 'aktif'
            ]);

            $anggotaId = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $anggotaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Update data anggota
     */
    public function update(int $id, array $data): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("
                UPDATE {$this->table}
                SET nim = :nim,
                    nama = :nama,
                    jenis_kelamin = :jenis_kelamin,
                    tanggal_lahir = :tanggal_lahir,
                    email = :email,
                    program_studi = :program_studi,
                    no_telepon = :no_telepon,
                    status_aktif = :status_aktif,
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmt->execute([
                'id'            => $id,
                'nim'           => $data['nim'],
                'nama'          => $data['nama'],
                'jenis_kelamin' => !empty($data['jenis_kelamin']) ? $data['jenis_kelamin'] : null,
                'tanggal_lahir' => !empty($data['tanggal_lahir']) ? $data['tanggal_lahir'] : null,
                'email'         => $data['email'],
                'program_studi' => $data['program_studi'],
                'no_telepon'    => !empty($data['no_telepon']) ? $data['no_telepon'] : null,
                'status_aktif'  => $data['status_aktif'] ?? 'aktif'
            ]);

            // Sinkronkan nama di tabel users
            $current = $this->find($id);
            if (!empty($current['user_id'])) {
                $syncUser = $this->db->prepare("UPDATE {$this->tableUsers} SET nama_lengkap = :nama WHERE id = :user_id");
                $syncUser->execute(['nama' => $data['nama'], 'user_id' => $current['user_id']]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Hapus anggota (pastikan tidak ada riwayat peminjaman berjalan)
     */
    public function delete(int $id): bool
    {
        $tablePeminjaman = DB_PREFIX . 'peminjaman';
        $check = $this->db->prepare("SELECT COUNT(*) FROM {$tablePeminjaman} WHERE anggota_id = :id AND status IN ('diajukan', 'disetujui')");
        $check->execute(['id' => $id]);
        if ((int)$check->fetchColumn() > 0) {
            throw new Exception("Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif atau pengajuan tertunda.");
        }

        $current = $this->find($id);
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $result = $stmt->execute(['id' => $id]);

        // Hapus juga akun user terkait jika ada
        if ($result && !empty($current['user_id'])) {
            $delUser = $this->db->prepare("DELETE FROM {$this->tableUsers} WHERE id = :uid");
            $delUser->execute(['uid' => $current['user_id']]);
        }

        return $result;
    }

    public function countTotal(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }
}
