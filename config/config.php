<?php
declare(strict_types=1);

/**
 * Konfigurasi Aplikasi E-Library Kampus
 * Parameter disesuaikan dengan NIM Mahasiswa
 */

// ASUMSI: Parameter default NIM adalah 220101001 jika belum diubah
define('APP_NIM', '220101001');
define('APP_NAME', 'Sistem E-Library Kampus');
define('APP_URL', 'http://localhost/elibrary');

// Database Prefix & Namespace
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'elibrary_' . APP_NIM);
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PREFIX', APP_NIM . '_');

// Session Namespace
define('SESSION_NAMESPACE', 'elibrary_' . APP_NIM);

// Aturan Peminjaman
define('MAX_PINJAM_HARI', 7);
define('DENDA_PER_HARI', 1000); // Rp 1.000 / hari keterlambatan

// Konfigurasi Session Cookie Aman
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    session_name(SESSION_NAMESPACE . '_SESSID');
    session_start();
}

/**
 * Helper untuk sanitasi output HTML (XSS prevention)
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Helper redirect
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Helper flash message
 */
function setFlash(string $type, string $message): void
{
    $_SESSION[SESSION_NAMESPACE]['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash(): ?array
{
    if (isset($_SESSION[SESSION_NAMESPACE]['flash'])) {
        $flash = $_SESSION[SESSION_NAMESPACE]['flash'];
        unset($_SESSION[SESSION_NAMESPACE]['flash']);
        return $flash;
    }
    return null;
}
