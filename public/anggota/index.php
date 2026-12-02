<?php
declare(strict_types=1);

$pageTitle = 'Manajemen Anggota Perpustakaan';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Anggota.php';

$auth->requireRole(['admin', 'petugas']);

$anggotaModel = new Anggota();
$search = trim((string)($_GET['search'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));

$members = $anggotaModel->getAll($search, $status !== '' ? $status : null);
?>

<div class="action-bar">
    <form action="<?= APP_URL; ?>/anggota/index.php" method="GET" class="search-form">
        <input type="text" name="search" class="form-control" placeholder="Cari NIM, Nama, Email, Prodi..." value="<?= e($search); ?>" style="width: 280px;">
        
        <select name="status" class="form-control" style="width: 160px;">
            <option value="">-- Semua Status --</option>
            <option value="aktif" <?= $status === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
            <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
        </select>

        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($search !== '' || $status !== ''): ?>
            <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <a href="<?= APP_URL; ?>/anggota/create.php" class="btn btn-success">+ Tambah Anggota Baru</a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Anggota / Mahasiswa (Total: <?= count($members); ?> orang)</h3>
    </div>
    <div class="card-body">
        <?php if (empty($members)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ditemukan data anggota.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>Tanggal Lahir</th>
                            <th>Program Studi</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th>Akun Login</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $m): ?>
                            <tr>
                                <td><strong><?= e($m['nim']); ?></strong></td>
                                <td><?= e($m['nama']); ?></td>
                                <td><?= e($m['jenis_kelamin'] ?? '-'); ?></td>
                                <td><?= e($m['tanggal_lahir'] ?? 'Belum diinput'); ?></td>
                                <td><?= e($m['program_studi']); ?></td>
                                <td>
                                    <div><?= e($m['email']); ?></div>
                                    <small style="color: var(--text-muted);"><?= e($m['no_telepon'] ?? '-'); ?></small>
                                </td>
                                <td>
                                    <?php if ($m['status_aktif'] === 'aktif'): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($m['username'])): ?>
                                        <code><?= e($m['username']); ?></code>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">(Belum tertaut)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.4rem;">
                                        <a href="<?= APP_URL; ?>/anggota/edit.php?id=<?= e((string)$m['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= APP_URL; ?>/anggota/delete.php" method="POST" style="display:inline;">
                                            <?= Csrf::field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string)$m['id']); ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Hapus anggota '<?= e($m['nama']); ?>' beserta akunnya?">Hapus</button>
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

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
