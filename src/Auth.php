<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Auth
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
    }

    /**
     * Proses autentikasi login
     */
    public function login(string $username, string $password): bool
    {
        $tableUsers = DB_PREFIX . 'users';
        $tableAnggota = DB_PREFIX . 'anggota';

        // Query user berdasarkan username
        $stmt = $this->db->prepare("
            SELECT u.id, u.username, u.password, u.role, u.nama_lengkap,
                   a.id AS anggota_id, a.nim, a.status_aktif
            FROM {$tableUsers} u
            LEFT JOIN {$tableAnggota} a ON a.user_id = u.id
            WHERE u.username = :username
            LIMIT 1
        ");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        // Verifikasi password hash
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Jika user adalah anggota/mahasiswa, pastikan status anggota aktif
        if ($user['role'] === 'mahasiswa' && $user['status_aktif'] !== 'aktif') {
            return false;
        }

        // Regenerasi ID Session untuk mencegah Session Fixation
        session_regenerate_id(true);

        // Simpan data sesi pengguna
        $_SESSION[SESSION_NAMESPACE]['user'] = [
            'id'           => (int)$user['id'],
            'username'     => (string)$user['username'],
            'role'         => (string)$user['role'],
            'nama_lengkap' => (string)$user['nama_lengkap'],
            'anggota_id'   => $user['anggota_id'] ? (int)$user['anggota_id'] : null,
            'nim'          => $user['nim'] ?? null,
            'logged_in_at' => time()
        ];

        // Catat log aktivitas jika tabel log tersedia
        $this->logActivity((int)$user['id'], 'Login ke dalam sistem');

        return true;
    }

    /**
     * Proses logout pengguna
     */
    public function logout(): void
    {
        if ($this->check()) {
            $userId = $this->user()['id'];
            $this->logActivity($userId, 'Logout dari sistem');
        }

        unset($_SESSION[SESSION_NAMESPACE]['user']);
        session_regenerate_id(true);
    }

    /**
     * Periksa apakah pengguna sedang login
     */
    public function check(): bool
    {
        return !empty($_SESSION[SESSION_NAMESPACE]['user']['id']);
    }

    /**
     * Ambil data pengguna saat ini
     */
    public function user(): ?array
    {
        return $_SESSION[SESSION_NAMESPACE]['user'] ?? null;
    }

    /**
     * Pastikan pengguna sudah login, jika belum lempar ke halaman login
     */
    public function requireLogin(): void
    {
        if (!$this->check()) {
            setFlash('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            redirect(APP_URL . '/login.php');
        }
    }

    /**
     * Periksa peran / role pengguna. Jika tidak cocok, tolak akses.
     */
    public function requireRole(array $allowedRoles): void
    {
        $this->requireLogin();
        $currentUser = $this->user();

        if (!in_array($currentUser['role'], $allowedRoles, true)) {
            http_response_code(403);
            die('Akses Ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }
    }

    /**
     * Helper mencatat aktivitas ke tabel log
     */
    public function logActivity(int $userId, string $aktivitas): void
    {
        try {
            $tableLog = DB_PREFIX . 'log_aktivitas';
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $stmt = $this->db->prepare("
                INSERT INTO {$tableLog} (user_id, aktivitas, ip_address, created_at)
                VALUES (:user_id, :aktivitas, :ip_address, NOW())
            ");
            $stmt->execute([
                'user_id'    => $userId,
                'aktivitas'  => $aktivitas,
                'ip_address' => $ip
            ]);
        } catch (PDOException $e) {
            // Log aktivitas gagal tidak boleh menghentikan aplikasi
            error_log('Log activity failed: ' . $e->getMessage());
        }
    }
}
