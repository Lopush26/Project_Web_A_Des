<?php
declare(strict_types=1);

$pageTitle = 'Dashboard Utama';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Buku.php';
require_once __DIR__ . '/../src/Anggota.php';
require_once __DIR__ . '/../src/Peminjaman.php';

$bukuModel = new Buku();
$anggotaModel = new Anggota();
$pinjamModel = new Peminjaman();

$role = $currentUser['role'];
?>

<?php if ($role === 'admin' || $role === 'petugas'): ?>
    <?php
    $statBuku = $bukuModel->getStatistik();
    $totalAnggota = $anggotaModel->countTotal();
    $statPinjam = $pinjamModel->getStatistik();
    $pendingLoans = $pinjamModel->getAll('diajukan');
    ?>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-label">Total Judul Buku</span>
                <div class="stat-value"><?= e((string)$statBuku['total_judul']); ?></div>
                <div class="stat-sub"><?= e((string)$statBuku['total_eksemplar']); ?> total eksemplar</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-label">Anggota Terdaftar</span>
                <div class="stat-value"><?= e((string)$totalAnggota); ?></div>
                <div class="stat-sub">Mahasiswa aktif</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-label">Pinjaman Berjalan</span>
                <div class="stat-value" style="color: var(--sky-primary);"><?= e((string)$statPinjam['aktif']); ?></div>
                <div class="stat-sub">Buku sedang dipinjam</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/></svg>
            </div>
        </div>
        <div class="stat-card stat-card-accent">
            <div class="stat-content">
                <span class="stat-label">Menunggu Persetujuan</span>
                <div class="stat-value" style="color: var(--pink-accent);"><?= e((string)$statPinjam['pending']); ?></div>
                <div class="stat-sub">Perlu verifikasi petugas</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Permohonan Peminjaman Menunggu Persetujuan</h3>
            <a href="<?= APP_URL; ?>/peminjaman/index.php" class="btn btn-secondary btn-sm">Lihat Semua Transaksi</a>
        </div>
        <div class="card-body">
            <?php if (empty($pendingLoans)): ?>
                <p style="color: var(--text-muted); text-align: center; padding: 1.5rem 0;">Tidak ada permohonan peminjaman yang menunggu persetujuan saat ini.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Peminjam</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingLoans as $loan): ?>
                                <tr>
                                    <td class="td-nowrap"><code><?= e($loan['kode_transaksi']); ?></code></td>
                                    <td>
                                        <div><strong><?= e($loan['nama_anggota']); ?></strong></div>
                                        <div class="td-meta"><?= e($loan['nim']); ?> &middot; <?= e($loan['program_studi']); ?></div>
                                    </td>
                                    <td>
                                        <div><strong><?= e($loan['judul_buku']); ?></strong></div>
                                        <div class="td-meta"><?= e($loan['kode_buku']); ?></div>
                                    </td>
                                    <td class="td-nowrap"><?= e($loan['tanggal_pinjam']); ?></td>
                                    <td class="td-nowrap"><?= e($loan['tanggal_jatuh_tempo']); ?></td>
                                    <td class="td-nowrap">
                                        <div class="table-actions">
                                            <form action="<?= APP_URL; ?>/peminjaman/setujui.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$loan['id']); ?>">
                                                <button type="submit" class="btn btn-success btn-sm" data-confirm="Setujui permohonan pinjaman ini? Stok buku akan langsung dipotong.">Setujui</button>
                                            </form>
                                            <form action="<?= APP_URL; ?>/peminjaman/tolak.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$loan['id']); ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" data-confirm="Tolak permohonan peminjaman ini?">Tolak</button>
                                            </form>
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

<?php else: ?>
    <?php
    // Dashboard Khusus Mahasiswa
    $anggotaId = (int)($currentUser['anggota_id'] ?? 0);
    $myLoans = $pinjamModel->getAll(null, $anggotaId);

    $myActiveLoans = array_filter($myLoans, fn($l) => $l['status'] === 'disetujui');
    $myPendingLoans = array_filter($myLoans, fn($l) => $l['status'] === 'diajukan');
    $myFinishedLoans = array_filter($myLoans, fn($l) => $l['status'] === 'dikembalikan');
    ?>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-label">Buku Sedang Dipinjam</span>
                <div class="stat-value" style="color: var(--sky-primary);"><?= count($myActiveLoans); ?></div>
                <div class="stat-sub">Harap kembalikan tepat waktu</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
        </div>
        <div class="stat-card stat-card-accent">
            <div class="stat-content">
                <span class="stat-label">Menunggu Persetujuan</span>
                <div class="stat-value" style="color: var(--pink-accent);"><?= count($myPendingLoans); ?></div>
                <div class="stat-sub">Sedang ditinjau petugas</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <span class="stat-label">Riwayat Selesai</span>
                <div class="stat-value" style="color: var(--success-color);"><?= count($myFinishedLoans); ?></div>
                <div class="stat-sub">Total buku telah dikembalikan</div>
            </div>
            <div class="stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>
    </div>

    <div class="action-bar">
        <div>
            <h3 style="font-size: 1.05rem; font-weight: 700;">Status Koleksi & Pinjaman Anda</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Pastikan selalu mengembalikan koleksi sebelum tanggal jatuh tempo untuk menghindari denda.</p>
        </div>
        <a href="<?= APP_URL; ?>/peminjaman/ajukan.php" class="btn btn-primary">+ Ajukan Peminjaman Buku</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Buku yang Sedang Anda Pinjam</h3>
            <a href="<?= APP_URL; ?>/peminjaman/riwayat.php" class="btn btn-secondary btn-sm">Lihat Semua Riwayat</a>
        </div>
        <div class="card-body">
            <?php if (empty($myActiveLoans)): ?>
                <p style="color: var(--text-muted); text-align: center; padding: 1.5rem 0;">Anda belum memiliki peminjaman buku yang sedang aktif saat ini.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myActiveLoans as $loan): ?>
                                <?php
                                $today = new DateTime();
                                $due = new DateTime($loan['tanggal_jatuh_tempo']);
                                $isLate = $today > $due;
                                ?>
                                <tr>
                                    <td class="td-nowrap"><code><?= e($loan['kode_transaksi']); ?></code></td>
                                    <td>
                                        <strong><?= e($loan['judul_buku']); ?></strong>
                                        <div class="td-meta"><?= e($loan['kode_buku']); ?></div>
                                    </td>
                                    <td class="td-nowrap"><?= e($loan['tanggal_pinjam']); ?></td>
                                    <td class="td-nowrap"><?= e($loan['tanggal_jatuh_tempo']); ?></td>
                                    <td class="td-nowrap">
                                        <?php if ($isLate): ?>
                                            <span class="badge badge-danger">Terlambat! Segera Kembalikan</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Masa Pinjam Aktif</span>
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
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
