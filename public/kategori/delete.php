<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Csrf.php';
require_once __DIR__ . '/../../src/Kategori.php';

$auth = new Auth();
$auth->requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $kategoriModel = new Kategori();

    try {
        $kategoriModel->delete($id);
        setFlash('success', 'Kategori berhasil dihapus.');
    } catch (Exception $e) {
        setFlash('error', $e->getMessage());
    }
}

redirect(APP_URL . '/kategori/index.php');
