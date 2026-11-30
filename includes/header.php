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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?> - <?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= APP_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="app-main">
        <header class="app-header">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 600; color: #1e293b;"><?= e($pageTitle); ?></h2>
            </div>
            <div class="header-user">
                <span class="header-user-badge"><?= e($currentUser['role']); ?></span>
                <span style="font-weight: 500; font-size: 0.95rem; color: #334155;"><?= e($currentUser['nama_lengkap']); ?></span>
                <a href="<?= APP_URL; ?>/logout.php" class="btn btn-secondary btn-sm" data-confirm="Yakin ingin keluar dari akun ini?">Logout</a>
            </div>
        </header>

        <main class="app-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success'; ?>">
                    <span><?= e($flash['message']); ?></span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; cursor:pointer; font-size:1.1rem; line-height:1;">&times;</button>
                </div>
            <?php endif; ?>
