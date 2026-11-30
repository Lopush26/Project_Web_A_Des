<?php
declare(strict_types=1);

$pageTitle = 'Riwayat Peminjaman Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Peminjaman.php';
require_once __DIR__ . '/../../src/Anggota.php';

$pinjamModel = new Peminjaman();
$anggotaModel = new Anggota();

$role = $currentUser['role'];
$targetAnggotaId = null;

if ($role === 'mahasiswa') {
    $currentAnggota = $anggotaModel->findByUserId((int)$currentUser['id']);
    $targetAnggotaId = $currentAnggota ? (int)$currentAnggota['id'] : 0;
} else {
    $targetAnggotaId = !empty($_GET['anggota_id']) ? (int)$_GET['anggota_id'] : null;
}

$history = $pinjamModel->getAll(null, $targetAnggotaId);
?>

<div class="action-bar">
    <div>
        <h3 style="font-size: 1.15rem; font-weight: 600;">Riwayat Pustaka Saya</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Daftar peminjaman buku yang pernah Anda ajukan dan pinjam di perpustakaan.</p>
    </div>
    <a href="<?= APP_URL; ?>/peminjaman/ajukan.php" class="btn btn-primary">+ Ajukan Peminjaman Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($history)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada riwayat transaksi peminjaman.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Judul Koleksi</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status Transaksi</th>
                            <th>Tanggal Kembali</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td>
                                    <strong><?= e($h['kode_transaksi']); ?></strong>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?= e($h['created_at']); ?></div>
                                </td>
                                <td>
                                    <strong><?= e($h['judul_buku']); ?></strong>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">Kode: <?= e($h['kode_buku']); ?></div>
                                </td>
                                <td><?= e($h['tanggal_pinjam']); ?></td>
                                <td><?= e($h['tanggal_jatuh_tempo']); ?></td>
                                <td>
                                    <?php if ($h['status'] === 'diajukan'): ?>
                                        <span class="badge badge-warning">Menunggu Persetujuan</span>
                                    <?php elseif ($h['status'] === 'disetujui'): ?>
                                        <span class="badge badge-primary">Sedang Dipinjam</span>
                                    <?php elseif ($h['status'] === 'dikembalikan'): ?>
                                        <span class="badge badge-success">Sudah Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($h['tanggal_kembali'] ?? '-'); ?></td>
                                <td>
                                    <?php if ((float)$h['denda'] > 0): ?>
                                        <span class="badge badge-danger">Rp <?= number_format((float)$h['denda'], 0, ',', '.'); ?></span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">Rp 0</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
