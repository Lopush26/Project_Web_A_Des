<?php
declare(strict_types=1);

$pageTitle = 'Manajemen Kategori Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Kategori.php';

$auth->requireRole(['admin', 'petugas']);

$kategoriModel = new Kategori();
$categories = $kategoriModel->getAll();
?>

<div class="page-intro">
    <div>
        <h2 class="page-intro__title">Kategori Pustaka</h2>
        <p class="page-intro__text">Kelola pengelompokan klasifikasi buku perpustakaan secara konsisten.</p>
    </div>
    <div class="page-intro__actions">
        <a href="<?= APP_URL; ?>/kategori/create.php" class="btn btn-primary">+ Tambah Kategori Baru</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori Pustaka</h3>
        <span class="badge badge-primary"><?= count($categories); ?> Kategori</span>
    </div>
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <p class="empty-state">Belum ada kategori buku.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= e((string)$cat['id']); ?></td>
                                <td><strong><?= e($cat['nama_kategori']); ?></strong></td>
                                <td><?= e($cat['deskripsi'] ?? '-'); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="<?= APP_URL; ?>/kategori/edit.php?id=<?= e((string)$cat['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= APP_URL; ?>/kategori/delete.php" method="POST">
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
