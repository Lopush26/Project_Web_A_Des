<?php
declare(strict_types=1);

$pageTitle = 'Sirkulasi Peminjaman & Pengembalian';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Peminjaman.php';

$auth->requireRole(['admin', 'petugas']);

$pinjamModel = new Peminjaman();
$status = trim((string)($_GET['status'] ?? ''));
$search = trim((string)($_GET['search'] ?? ''));

$loans = $pinjamModel->getAll($status !== '' ? $status : null, null, $search);
?>

<div class="action-bar">
    <form action="<?= APP_URL; ?>/peminjaman/index.php" method="GET" class="search-form">
        <input type="text" name="search" class="form-control search-input" placeholder="Cari Kode, NIM, Mahasiswa, Judul..." value="<?= e($search); ?>">
        
        <select name="status" class="form-control search-select">
            <option value="">Semua Status</option>
            <option value="diajukan" <?= $status === 'diajukan' ? 'selected' : ''; ?>>Diajukan (Pending)</option>
            <option value="disetujui" <?= $status === 'disetujui' ? 'selected' : ''; ?>>Disetujui (Dipinjam)</option>
            <option value="dikembalikan" <?= $status === 'dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
            <option value="ditolak" <?= $status === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search !== '' || $status !== ''): ?>
            <a href="<?= APP_URL; ?>/peminjaman/index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Seluruh Transaksi Peminjaman</h3>
        <span class="badge badge-primary"><?= count($loans); ?> Transaksi</span>
    </div>
    <div class="card-body">
        <?php if (empty($loans)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ditemukan data transaksi sirkulasi.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Peminjam</th>
                            <th>Buku Dipinjam</th>
                            <th>Pinjam &amp; Tempo</th>
                            <th>Status</th>
                            <th>Pengembalian / Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $l): ?>
                            <tr>
                                <td class="td-nowrap">
                                    <code><?= e($l['kode_transaksi']); ?></code>
                                    <div class="td-meta"><?= e($l['created_at']); ?></div>
                                </td>
                                <td>
                                    <strong><?= e($l['nama_anggota']); ?></strong>
                                    <div class="td-meta"><?= e($l['nim']); ?> &middot; <?= e($l['program_studi']); ?></div>
                                </td>
                                <td>
                                    <strong><?= e($l['judul_buku']); ?></strong>
                                    <div class="td-meta"><?= e($l['kode_buku']); ?></div>
                                </td>
                                <td class="td-nowrap">
                                    <div><?= e($l['tanggal_pinjam']); ?></div>
                                    <div class="td-meta">Tempo: <?= e($l['tanggal_jatuh_tempo']); ?></div>
                                </td>
                                <td class="td-nowrap">
                                    <?php if ($l['status'] === 'diajukan'): ?>
                                        <span class="badge badge-accent">Diajukan</span>
                                    <?php elseif ($l['status'] === 'disetujui'): ?>
                                        <span class="badge badge-primary">Dipinjam</span>
                                    <?php elseif ($l['status'] === 'dikembalikan'): ?>
                                        <span class="badge badge-success">Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-nowrap">
                                    <?php if ($l['status'] === 'dikembalikan'): ?>
                                        <div>Tgl: <?= e($l['tanggal_kembali'] ?? '-'); ?></div>
                                        <?php if ((float)$l['denda'] > 0): ?>
                                            <span class="badge badge-danger">Denda: Rp <?= number_format((float)$l['denda'], 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <div class="td-meta" style="color: var(--success-color);">Tepat waktu</div>
                                        <?php endif; ?>
                                    <?php elseif ($l['status'] === 'disetujui'): ?>
                                        <?php
                                        $today = new DateTime();
                                        $tempo = new DateTime($l['tanggal_jatuh_tempo']);
                                        if ($today > $tempo):
                                            $diff = $tempo->diff($today);
                                            $lateDays = (int)$diff->days;
                                            $estDenda = $lateDays * DENDA_PER_HARI;
                                        ?>
                                            <span class="badge badge-danger">Telat <?= $lateDays; ?> hr (Rp <?= number_format($estDenda, 0, ',', '.'); ?>)</span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted); font-size: 0.85rem;">Sedang Berjalan</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-subtle);">&ndash;</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-nowrap">
                                    <div class="table-actions">
                                        <?php if ($l['status'] === 'diajukan'): ?>
                                            <form action="<?= APP_URL; ?>/peminjaman/setujui.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$l['id']); ?>">
                                                <button type="submit" class="btn btn-success btn-sm" data-confirm="Setujui permohonan pinjaman ini? Stok buku akan langsung dipotong.">Setujui</button>
                                            </form>
                                            <form action="<?= APP_URL; ?>/peminjaman/tolak.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$l['id']); ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" data-confirm="Tolak permohonan ini?">Tolak</button>
                                            </form>
                                        <?php elseif ($l['status'] === 'disetujui'): ?>
                                            <form action="<?= APP_URL; ?>/peminjaman/kembalikan.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$l['id']); ?>">
                                                <input type="hidden" name="tanggal_kembali" value="<?= date('Y-m-d'); ?>">
                                                <button type="submit" class="btn btn-primary btn-sm" data-confirm="Konfirmasi pengembalian buku hari ini (<?= date('d-m-Y'); ?>)? Stok akan dikembalikan otomatis.">Kembalikan</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: var(--text-subtle); font-size: 0.8rem;">Selesai</span>
                                        <?php endif; ?>
                                    </div>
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
