<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Csrf.php';

$auth = new Auth();
$auth->requireLogin();
$currentUser = $auth->user();
$flash = getFlash();

$pageTitle = $pageTitle ?? 'Dashboard';
$flashType = $flash && in_array($flash['type'] ?? '', ['success', 'error', 'warning', 'info'], true) ? $flash['type'] : 'info';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#028EC5">
    <title><?= e($pageTitle); ?> - <?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL; ?>/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<canvas id="constellation-canvas" aria-hidden="true"></canvas>
<div id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></div>
<div class="app-layout">
    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="app-main">
        <header class="app-header">
            <div class="header-left">
                <button type="button" id="sidebar-toggle" class="sidebar-toggle-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="main-navigation">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                </button>
                <h2 class="header-title"><?= e($pageTitle); ?></h2>
            </div>
            <div class="header-user">
                <span class="header-user-badge"><?= e($currentUser['role']); ?></span>
                <span class="header-user-name"><?= e($currentUser['nama_lengkap']); ?></span>
                <a href="<?= APP_URL; ?>/logout.php" class="btn btn-secondary btn-sm" data-confirm="Yakin ingin keluar dari akun ini?">Logout</a>
            </div>
        </header>

        <main class="app-content" id="main-content" tabindex="-1">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flashType); ?>" role="status">
                    <span><?= e($flash['message']); ?></span>
                    <button type="button" class="alert-close" aria-label="Tutup notifikasi">&times;</button>
                </div>
            <?php endif; ?>
