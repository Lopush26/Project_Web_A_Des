<?php
declare(strict_types=1);

$pageTitle = 'Koleksi Buku Perpustakaan';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Kategori.php';

$bukuModel = new Buku();
$kategoriModel = new Kategori();

$search = trim((string)($_GET['search'] ?? ''));
$kategoriId = !empty($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : null;

$categories = $kategoriModel->getAll();
$books = $bukuModel->getAll($search, $kategoriId);

$role = $currentUser['role'];
$isAdminOrPetugas = ($role === 'admin' || $role === 'petugas');
?>

<div class="action-bar">
    <form action="<?= APP_URL; ?>/buku/index.php" method="GET" class="search-form">
        <input type="text" name="search" class="form-control search-input" placeholder="Cari judul, kode, atau penulis..." value="<?= e($search); ?>">
        
        <select name="kategori_id" class="form-control search-select">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e((string)$cat['id']); ?>" <?= $kategoriId === (int)$cat['id'] ? 'selected' : ''; ?>>
                    <?= e($cat['nama_kategori']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search !== '' || $kategoriId !== null): ?>
            <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($isAdminOrPetugas): ?>
        <a href="<?= APP_URL; ?>/buku/create.php" class="btn btn-primary">+ Tambah Buku Baru</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Koleksi Buku</h3>
        <span class="badge badge-primary"><?= count($books); ?> Judul</span>
    </div>
    <div class="card-body">
        <?php if (empty($books)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ada buku yang sesuai dengan kriteria pencarian.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul &amp; Penulis</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Rak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $b): ?>
                            <tr>
                                <td class="td-nowrap"><code><?= e($b['kode_buku']); ?></code></td>
                                <td>
                                    <strong><?= e($b['judul']); ?></strong>
                                    <div class="td-meta"><?= e($b['penulis']); ?> &middot; <?= e($b['penerbit']); ?></div>
                                </td>
                                <td class="td-nowrap">
                                    <span class="badge badge-info"><?= e($b['nama_kategori'] ?? 'Umum'); ?></span>
                                </td>
                                <td class="td-nowrap"><?= e((string)$b['tahun_terbit']); ?></td>
                                <td class="td-nowrap">
                                    <?php if ((int)$b['stok'] > 0): ?>
                                        <span class="badge badge-success"><?= e((string)$b['stok']); ?> Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-nowrap"><strong><?= e($b['lokasi_rak']); ?></strong></td>
                                <td class="td-nowrap">
                                    <div class="table-actions">
                                        <a href="<?= APP_URL; ?>/buku/detail.php?id=<?= e((string)$b['id']); ?>" class="btn btn-secondary btn-sm">Detail</a>
                                        
                                        <?php if ($isAdminOrPetugas): ?>
                                            <a href="<?= APP_URL; ?>/buku/edit.php?id=<?= e((string)$b['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="<?= APP_URL; ?>/buku/delete.php" method="POST" style="display:inline;">
                                                <?= Csrf::field(); ?>
                                                <input type="hidden" name="id" value="<?= e((string)$b['id']); ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" data-confirm="Apakah Anda yakin ingin menghapus buku '<?= e($b['judul']); ?>'?">Hapus</button>
                                            </form>
                                        <?php else: ?>
                                            <?php if ((int)$b['stok'] > 0): ?>
                                                <a href="<?= APP_URL; ?>/peminjaman/ajukan.php?buku_id=<?= e((string)$b['id']); ?>" class="btn btn-primary btn-sm">Pinjam</a>
                                            <?php endif; ?>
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
