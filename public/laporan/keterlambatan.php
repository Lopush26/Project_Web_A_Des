<?php
declare(strict_types=1);

$pageTitle = 'Laporan Keterlambatan & Denda';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Peminjaman.php';

$auth->requireRole(['admin', 'petugas']);

$pinjamModel = new Peminjaman();
$records = $pinjamModel->getLaporanKeterlambatan();
?>

<div class="action-bar no-print">
    <div>
        <p style="font-size: 0.9rem; color: var(--text-muted);">
            Tarif Denda Keterlambatan: <strong>Rp <?= number_format(DENDA_PER_HARI, 0, ',', '.'); ?> / hari</strong> per buku.
        </p>
    </div>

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
        <h3 class="card-title">LAPORAN KETERLAMBATAN & DENDA PEMINJAMAN</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">
            Sistem E-Library Kampus (NIM: <?= e(APP_NIM); ?>) | Dicetak pada: <?= date('d/m/Y H:i'); ?>
        </p>
    </div>
    <div class="card-body">
        <?php if (empty($records)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ada catatan peminjaman yang mengalami keterlambatan atau terkena denda.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>Kode Transaksi</th>
                            <th>Mahasiswa (NIM)</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status Transaksi</th>
                            <th>Hari Terlambat</th>
                            <th>Total Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $totalEstimasiDenda = 0;
                        foreach ($records as $r): 
                            $totalEstimasiDenda += (float)$r['estimasi_denda'];
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><code><?= e($r['kode_transaksi']); ?></code></td>
                                <td>
                                    <strong><?= e($r['nama_anggota']); ?></strong>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">NIM: <?= e($r['nim']); ?> (<?= e($r['program_studi']); ?>)</div>
                                </td>
                                <td>
                                    <strong><?= e($r['judul_buku']); ?></strong>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($r['kode_buku']); ?></div>
                                </td>
                                <td><?= e($r['tanggal_pinjam']); ?></td>
                                <td><?= e($r['tanggal_jatuh_tempo']); ?></td>
                                <td>
                                    <?php if ($r['status'] === 'disetujui'): ?>
                                        <span class="badge badge-danger">Belum Kembali</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Sudah Kembali</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong style="color: var(--danger-color);"><?= e((string)$r['hari_telat']); ?> Hari</strong>
                                </td>
                                <td>
                                    <strong>Rp <?= number_format((float)$r['estimasi_denda'], 0, ',', '.'); ?></strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="font-weight: 700; background: #fef2f2; color: var(--danger-color);">
                            <td colspan="8" style="text-align: right;">Total Nilai Denda:</td>
                            <td>Rp <?= number_format($totalEstimasiDenda, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
