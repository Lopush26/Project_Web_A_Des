<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Csrf.php';
require_once __DIR__ . '/../src/Validator.php';

$auth = new Auth();
if ($auth->check()) {
    redirect(APP_URL . '/dashboard.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $validator = new Validator($_POST);
    if (!$validator->validate([
        'username' => 'required',
        'password' => 'required'
    ])) {
        $error = $validator->getFirstError();
    } else {
        if ($auth->login($username, $password)) {
            setFlash('success', 'Selamat datang kembali, ' . $auth->user()['nama_lengkap'] . '!');
            redirect(APP_URL . '/dashboard.php');
        } else {
            $error = 'Username atau kata sandi tidak valid, atau akun Anda dinonaktifkan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL; ?>/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css'); ?>">
</head>
<body class="auth-page">
    <canvas id="constellation-canvas" aria-hidden="true"></canvas>
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </div>
            <h1><?= e(APP_NAME); ?></h1>
            <p>Silakan masuk dengan akun terdaftar (NIM: <?= e(APP_NIM); ?>)</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?= e($error); ?></span>
            </div>
        <?php endif; ?>

        <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success'; ?>">
                <span><?= e($flash['message']); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= APP_URL; ?>/login.php" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-group">
                <label for="username">Username / ID Pengguna</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Contoh: admin_<?= e(APP_NIM); ?>" value="<?= e($_POST['username'] ?? ''); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; margin-top: 0.5rem; font-weight: 600;">Masuk ke Sistem</button>
        </form>

        <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-color); font-size: 0.8rem; color: var(--text-muted); line-height: 1.6;">
            <strong>Akun Demo Cepat:</strong><br>
            • Admin: <code>admin_<?= e(APP_NIM); ?></code> / <code>password123</code><br>
            • Petugas: <code>petugas_<?= e(APP_NIM); ?></code> / <code>password123</code><br>
            • Mahasiswa: <code>mhs_<?= e(APP_NIM); ?></code> / <code>password123</code>
        </div>
    </div>
    <script src="<?= ASSETS_URL; ?>/js/constellation.js"></script>
    <script src="<?= ASSETS_URL; ?>/js/reveal.js"></script>
    <script src="<?= ASSETS_URL; ?>/js/app.js"></script>
</body>
</html>
