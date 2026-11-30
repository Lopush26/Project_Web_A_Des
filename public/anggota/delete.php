<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Csrf.php';
require_once __DIR__ . '/../../src/Anggota.php';

$auth = new Auth();
$auth->requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $anggotaModel = new Anggota();

    try {
        $anggotaModel->delete($id);
        setFlash('success', 'Data anggota berhasil dihapus dari sistem.');
    } catch (Exception $e) {
        setFlash('error', $e->getMessage());
    }
}

redirect(APP_URL . '/anggota/index.php');
