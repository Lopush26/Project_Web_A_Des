<?php
declare(strict_types=1);

class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    /**
     * Dapatkan token CSRF saat ini atau buat baru jika belum ada
     */
    public static function getToken(): string
    {
        if (empty($_SESSION[SESSION_NAMESPACE][self::SESSION_KEY])) {
            $_SESSION[SESSION_NAMESPACE][self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[SESSION_NAMESPACE][self::SESSION_KEY];
    }

    /**
     * Buat input field HTML tersembunyi berisi token CSRF
     */
    public static function field(): string
    {
        $token = self::getToken();
        return sprintf('<input type="hidden" name="csrf_token" value="%s">', htmlspecialchars($token, ENT_QUOTES, 'UTF-8'));
    }

    /**
     * Verifikasi token CSRF dari request POST menggunakan hash_equals
     */
    public static function validate(?string $token): bool
    {
        if (empty($token) || empty($_SESSION[SESSION_NAMESPACE][self::SESSION_KEY])) {
            return false;
        }

        return hash_equals($_SESSION[SESSION_NAMESPACE][self::SESSION_KEY], $token);
    }

    /**
     * Validasi token dari POST dan lempar pesan error jika gagal
     */
    public static function verifyOrDie(): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!self::validate($token)) {
            http_response_code(403);
            die('Validasi CSRF Token Gagal. Akses ditolak demi keamanan.');
        }
    }
}
