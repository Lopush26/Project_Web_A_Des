<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Csrf.php';
require_once __DIR__ . '/../../src/Peminjaman.php';

$auth = new Auth();
$auth->requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $petugasId = (int)$auth->user()['id'];
    $alasan = !empty($_POST['alasan']) ? trim((string)$_POST['alasan']) : 'Tidak memenuhi kriteria';

    $pinjamModel = new Peminjaman();

    try {
        $pinjamModel->tolak($id, $petugasId, $alasan);
        setFlash('success', 'Permohonan peminjaman berhasil ditolak.');
    } catch (Exception $e) {
        setFlash('error', 'Gagal menolak permohonan: ' . $e->getMessage());
    }
}

$referer = $_SERVER['HTTP_REFERER'] ?? (APP_URL . '/peminjaman/index.php');
redirect($referer);
