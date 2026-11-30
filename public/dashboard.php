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
            <span class="stat-label">Total Judul Buku</span>
            <div class="stat-value"><?= e((string)$statBuku['total_judul']); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;"><?= e((string)$statBuku['total_eksemplar']); ?> total eksemplar</small>
        </div>
        <div class="stat-card">
            <span class="stat-label">Anggota Terdaftar</span>
            <div class="stat-value"><?= e((string)$totalAnggota); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Mahasiswa aktif</small>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pinjaman Berjalan</span>
            <div class="stat-value" style="color: var(--primary-color);"><?= e((string)$statPinjam['aktif']); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Buku sedang dipinjam</small>
        </div>
        <div class="stat-card">
            <span class="stat-label">Menunggu Persetujuan</span>
            <div class="stat-value" style="color: var(--warning-color);"><?= e((string)$statPinjam['pending']); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Perlu verifikasi petugas</small>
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
                                <th>Peminjam (NIM - Nama)</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingLoans as $loan): ?>
                                <tr>
                                    <td><strong><?= e($loan['kode_transaksi']); ?></strong></td>
                                    <td>
                                        <div><strong><?= e($loan['nama_anggota']); ?></strong></div>
                                        <small style="color: var(--text-muted);">NIM: <?= e($loan['nim']); ?> (<?= e($loan['program_studi']); ?>)</small>
                                    </td>
                                    <td>
                                        <div><?= e($loan['judul_buku']); ?></div>
                                        <small style="color: var(--text-muted);"><?= e($loan['kode_buku']); ?></small>
                                    </td>
                                    <td><?= e($loan['tanggal_pinjam']); ?></td>
                                    <td><?= e($loan['tanggal_jatuh_tempo']); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.4rem;">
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
            <span class="stat-label">Buku Sedang Dipinjam</span>
            <div class="stat-value" style="color: var(--primary-color);"><?= count($myActiveLoans); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Harap kembalikan tepat waktu</small>
        </div>
        <div class="stat-card">
            <span class="stat-label">Menunggu Persetujuan</span>
            <div class="stat-value" style="color: var(--warning-color);"><?= count($myPendingLoans); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Sedang ditinjau petugas</small>
        </div>
        <div class="stat-card">
            <span class="stat-label">Riwayat Selesai</span>
            <div class="stat-value" style="color: var(--success-color);"><?= count($myFinishedLoans); ?></div>
            <small style="color: var(--text-muted); margin-top: 4px;">Total buku telah dikembalikan</small>
        </div>
    </div>

    <div class="action-bar">
        <div>
            <h3 style="font-size: 1.15rem; font-weight: 600;">Status Koleksi & Pinjaman Anda</h3>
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
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status Keterlambatan</th>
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
                                    <td><strong><?= e($loan['kode_transaksi']); ?></strong></td>
                                    <td>
                                        <strong><?= e($loan['judul_buku']); ?></strong>
                                        <div><small style="color: var(--text-muted);"><?= e($loan['kode_buku']); ?></small></div>
                                    </td>
                                    <td><?= e($loan['tanggal_pinjam']); ?></td>
                                    <td><?= e($loan['tanggal_jatuh_tempo']); ?></td>
                                    <td>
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
