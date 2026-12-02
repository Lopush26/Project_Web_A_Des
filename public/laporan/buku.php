<?php
declare(strict_types=1);

$pageTitle = 'Laporan Koleksi Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Kategori.php';

$auth->requireRole(['admin', 'petugas']);

$bukuModel = new Buku();
$kategoriModel = new Kategori();

$kategoriId = !empty($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : null;
$books = $bukuModel->getAll('', $kategoriId, 'k.nama_kategori ASC, b.judul ASC');
$categories = $kategoriModel->getAll();
?>

<div class="action-bar no-print">
    <form action="<?= APP_URL; ?>/laporan/buku.php" method="GET" class="search-form">
        <select name="kategori_id" class="form-control" style="width: 220px;" onchange="this.form.submit()">
            <option value="">-- Semua Kategori --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e((string)$cat['id']); ?>" <?= $kategoriId === (int)$cat['id'] ? 'selected' : ''; ?>>
                    <?= e($cat['nama_kategori']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($kategoriId !== null): ?>
            <a href="<?= APP_URL; ?>/laporan/buku.php" class="btn btn-secondary">Reset</a>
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
        <h3 class="card-title">LAPORAN DATA KOLEKSI PUSTAKA</h3>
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
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit (Tahun)</th>
                        <th>Stok</th>
                        <th>Lokasi Rak</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $totalStok = 0;
                    foreach ($books as $b): 
                        $totalStok += (int)$b['stok'];
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><code><?= e($b['kode_buku']); ?></code></td>
                            <td><strong><?= e($b['judul']); ?></strong></td>
                            <td><?= e($b['nama_kategori'] ?? '-'); ?></td>
                            <td><?= e($b['penulis']); ?></td>
                            <td><?= e($b['penerbit']); ?> (<?= e((string)$b['tahun_terbit']); ?>)</td>
                            <td><strong><?= e((string)$b['stok']); ?></strong></td>
                            <td><?= e($b['lokasi_rak']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight: 700; background: #f8fafc;">
                        <td colspan="6" style="text-align: right;">Total Eksemplar:</td>
                        <td><?= $totalStok; ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
