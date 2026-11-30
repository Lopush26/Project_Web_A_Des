<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Csrf.php';
require_once __DIR__ . '/../../src/Buku.php';

$auth = new Auth();
$auth->requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $bukuModel = new Buku();

    try {
        $bukuModel->delete($id);
        setFlash('success', 'Buku berhasil dihapus dari sistem.');
    } catch (Exception $e) {
        setFlash('error', $e->getMessage());
    }
}

redirect(APP_URL . '/buku/index.php');
