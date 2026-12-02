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
    $tanggalKembali = !empty($_POST['tanggal_kembali']) ? trim((string)$_POST['tanggal_kembali']) : date('Y-m-d');

    $pinjamModel = new Peminjaman();

    try {
        $result = $pinjamModel->kembalikan($id, $tanggalKembali);
        
        $msg = 'Buku berhasil dikembalikan dan stok buku bertambah kembali.';
        if ($result['hari_terlambat'] > 0) {
            $msg .= sprintf(' Pengembalian terlambat %d hari. Denda yang dikenakan: Rp %s.', $result['hari_terlambat'], number_format($result['total_denda'], 0, ',', '.'));
        } else {
            $msg .= ' Pengembalian tepat waktu tanpa denda.';
        }

        setFlash('success', $msg);
    } catch (Exception $e) {
        setFlash('error', 'Gagal memproses pengembalian buku: ' . $e->getMessage());
    }
}

$referer = $_SERVER['HTTP_REFERER'] ?? (APP_URL . '/peminjaman/index.php');
redirect($referer);
