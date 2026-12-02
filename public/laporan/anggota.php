<?php
declare(strict_types=1);

$pageTitle = 'Laporan Data Anggota';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Anggota.php';

$auth->requireRole(['admin', 'petugas']);

$anggotaModel = new Anggota();
$status = trim((string)($_GET['status'] ?? ''));
$members = $anggotaModel->getAll('', $status !== '' ? $status : null);
?>

<div class="action-bar no-print">
    <form action="<?= APP_URL; ?>/laporan/anggota.php" method="GET" class="search-form">
        <select name="status" class="form-control" style="width: 200px;" onchange="this.form.submit()">
            <option value="">-- Semua Status --</option>
            <option value="aktif" <?= $status === 'aktif' ? 'selected' : ''; ?>>Status: Aktif</option>
            <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : ''; ?>>Status: Nonaktif</option>
        </select>
        <?php if ($status !== ''): ?>
            <a href="<?= APP_URL; ?>/laporan/anggota.php" class="btn btn-secondary">Reset</a>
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
        <h3 class="card-title">LAPORAN DATA ANGGOTA PERPUSTAKAAN</h3>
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
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>L/P</th>
                        <th>Tanggal Lahir</th>
                        <th>Program Studi</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Akun Terhubung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($members as $m): 
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= e($m['nim']); ?></strong></td>
                            <td><?= e($m['nama']); ?></td>
                            <td><?= e($m['jenis_kelamin'] ?? '-'); ?></td>
                            <td><?= e($m['tanggal_lahir'] ?? '-'); ?></td>
                            <td><?= e($m['program_studi']); ?></td>
                            <td><?= e($m['email']); ?></td>
                            <td><?= e($m['no_telepon'] ?? '-'); ?></td>
                            <td>
                                <?php if ($m['status_aktif'] === 'aktif'): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= e($m['username'] ?? '-'); ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
