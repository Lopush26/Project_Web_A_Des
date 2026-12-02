<?php
declare(strict_types=1);

$pageTitle = 'Laporan Transaksi Peminjaman';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Peminjaman.php';

$auth->requireRole(['admin', 'petugas']);

$pinjamModel = new Peminjaman();
$status = trim((string)($_GET['status'] ?? ''));
$loans = $pinjamModel->getAll($status !== '' ? $status : null);
?>

<div class="action-bar no-print">
    <form action="<?= APP_URL; ?>/laporan/peminjaman.php" method="GET" class="search-form">
        <select name="status" class="form-control" style="width: 220px;" onchange="this.form.submit()">
            <option value="">-- Semua Status --</option>
            <option value="diajukan" <?= $status === 'diajukan' ? 'selected' : ''; ?>>Status: Diajukan</option>
            <option value="disetujui" <?= $status === 'disetujui' ? 'selected' : ''; ?>>Status: Disetujui</option>
            <option value="dikembalikan" <?= $status === 'dikembalikan' ? 'selected' : ''; ?>>Status: Dikembalikan</option>
            <option value="ditolak" <?= $status === 'ditolak' ? 'selected' : ''; ?>>Status: Ditolak</option>
        </select>
        <?php if ($status !== ''): ?>
            <a href="<?= APP_URL; ?>/laporan/peminjaman.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div style="display: flex; gap: 0.5rem;">
        <button onclick="window.print()" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            <span>Cetak Dokumen</span>
        </button>
        <a href="<?= APP_URL; ?>/laporan/index.php" class="btn btn-secondary">&larr; Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-header" style="flex-direction: column; align-items: flex-start; gap: 0.25rem;">
        <h3 class="card-title">LAPORAN SIRKULASI PEMINJAMAN BUKU</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">
            Sistem E-Library Kampus (NIM: <?= e(APP_NIM); ?>) | Dicetak pada: <?= date('d/m/Y H:i'); ?>
        </p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Kode Transaksi</th>
                        <th>Peminjam (NIM & Prodi)</th>
                        <th>Buku (Kode & Judul)</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Tgl Kembali</th>
                        <th>Denda</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $totalDenda = 0;
                    foreach ($loans as $l): 
                        $totalDenda += (float)$l['denda'];
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><code><?= e($l['kode_transaksi']); ?></code></td>
                            <td>
                                <strong><?= e($l['nama_anggota']); ?></strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($l['nim']); ?> (<?= e($l['program_studi']); ?>)</div>
                            </td>
                            <td>
                                <strong><?= e($l['judul_buku']); ?></strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($l['kode_buku']); ?></div>
                            </td>
                            <td><?= e($l['tanggal_pinjam']); ?></td>
                            <td><?= e($l['tanggal_jatuh_tempo']); ?></td>
                            <td>
                                <?php if ($l['status'] === 'diajukan'): ?>
                                    <span class="badge badge-warning">Diajukan</span>
                                <?php elseif ($l['status'] === 'disetujui'): ?>
                                    <span class="badge badge-primary">Dipinjam</span>
                                <?php elseif ($l['status'] === 'dikembalikan'): ?>
                                    <span class="badge badge-success">Kembali</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($l['tanggal_kembali'] ?? '-'); ?></td>
                            <td>
                                <?php if ((float)$l['denda'] > 0): ?>
                                    <span class="badge badge-danger">Rp <?= number_format((float)$l['denda'], 0, ',', '.'); ?></span>
                                <?php else: ?>
                                    Rp 0
                                <?php endif; ?>
                            </td>
                            <td><?= e($l['nama_petugas'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight: 700; background: #f8fafc;">
                        <td colspan="8" style="text-align: right;">Total Penerimaan Denda:</td>
                        <td colspan="2">Rp <?= number_format($totalDenda, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
