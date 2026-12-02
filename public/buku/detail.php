<?php
declare(strict_types=1);

$pageTitle = 'Detail Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';

$bukuModel = new Buku();
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$buku = $bukuModel->find($id);

if (!$buku) {
    setFlash('error', 'Data buku tidak ditemukan.');
    redirect(APP_URL . '/buku/index.php');
}

$role = $currentUser['role'];
?>

<div class="card card--detail">
    <div class="card-header">
        <h3 class="card-title">Informasi Detail Buku</h3>
        <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <div class="detail-head">
            <span class="badge badge-info badge--lg"><?= e($buku['nama_kategori'] ?? 'Umum'); ?></span>
            <h2 class="detail-title"><?= e($buku['judul']); ?></h2>
            <p class="detail-meta">Kode Buku: <code><?= e($buku['kode_buku']); ?></code></p>
        </div>

        <table class="table table--key-value" style="margin-bottom: 1.5rem;">
            <tbody>
                <tr>
                    <th>Penulis</th>
                    <td><?= e($buku['penulis']); ?></td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td><?= e($buku['penerbit']); ?></td>
                </tr>
                <tr>
                    <th>Tahun Terbit</th>
                    <td><?= e((string)$buku['tahun_terbit']); ?></td>
                </tr>
                <tr>
                    <th>Lokasi Rak</th>
                    <td><strong><?= e($buku['lokasi_rak']); ?></strong></td>
                </tr>
                <tr>
                    <th>Ketersediaan Stok</th>
                    <td>
                        <?php if ((int)$buku['stok'] > 0): ?>
                            <span class="badge badge-success"><?= e((string)$buku['stok']); ?> Eksemplar Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Stok Sedang Habis</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="detail-actions">
            <?php if ($role === 'mahasiswa' && (int)$buku['stok'] > 0): ?>
                <a href="<?= APP_URL; ?>/peminjaman/ajukan.php?buku_id=<?= e((string)$buku['id']); ?>" class="btn btn-primary">Ajukan Peminjaman Buku Ini</a>
            <?php elseif ($role === 'admin' || $role === 'petugas'): ?>
                <a href="<?= APP_URL; ?>/buku/edit.php?id=<?= e((string)$buku['id']); ?>" class="btn btn-warning">Edit Data Buku</a>
            <?php endif; ?>
            <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary">Tutup</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
