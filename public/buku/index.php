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
        <input type="text" name="search" class="form-control" placeholder="Cari judul, kode, atau penulis..." value="<?= e($search); ?>" style="width: 260px;">
        
        <select name="kategori_id" class="form-control" style="width: 200px;">
            <option value="">-- Semua Kategori --</option>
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
        <a href="<?= APP_URL; ?>/buku/create.php" class="btn btn-success">+ Tambah Buku Baru</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Koleksi Buku (Total: <?= count($books); ?> judul)</h3>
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
                            <th>Judul & Penulis</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Lokasi Rak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $b): ?>
                            <tr>
                                <td><code><?= e($b['kode_buku']); ?></code></td>
                                <td>
                                    <strong><?= e($b['judul']); ?></strong>
                                    <div style="font-size: 0.825rem; color: var(--text-muted);">Penulis: <?= e($b['penulis']); ?> | Penerbit: <?= e($b['penerbit']); ?></div>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?= e($b['nama_kategori'] ?? 'Umum'); ?></span>
                                </td>
                                <td><?= e((string)$b['tahun_terbit']); ?></td>
                                <td>
                                    <?php if ((int)$b['stok'] > 0): ?>
                                        <span class="badge badge-success"><?= e((string)$b['stok']); ?> Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= e($b['lokasi_rak']); ?></strong></td>
                                <td>
                                    <div style="display: flex; gap: 0.35rem;">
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
