<?php
declare(strict_types=1);

$pageTitle = 'Manajemen Kategori Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Kategori.php';

$auth->requireRole(['admin', 'petugas']);

$kategoriModel = new Kategori();
$categories = $kategoriModel->getAll();
?>

<div class="action-bar">
    <div>
        <h3 style="font-size: 1.15rem; font-weight: 600;">Daftar Kategori Pustaka</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Kelola pengelompokan klasifikasi buku perpustakaan.</p>
    </div>
    <a href="<?= APP_URL; ?>/kategori/create.php" class="btn btn-primary">+ Tambah Kategori Baru</a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori Pustaka</h3>
        <span class="badge badge-primary"><?= count($categories); ?> Kategori</span>
    </div>
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada kategori buku.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= e((string)$cat['id']); ?></td>
                                <td><strong><?= e($cat['nama_kategori']); ?></strong></td>
                                <td><?= e($cat['deskripsi'] ?? '-'); ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.4rem;">
                                        <a href="<?= APP_URL; ?>/kategori/edit.php?id=<?= e((string)$cat['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= APP_URL; ?>/kategori/delete.php" method="POST" style="display:inline;">
                                            <?= Csrf::field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string)$cat['id']); ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Hapus kategori '<?= e($cat['nama_kategori']); ?>'?">Hapus</button>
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
