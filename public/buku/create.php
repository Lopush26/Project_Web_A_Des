<?php
declare(strict_types=1);

$pageTitle = 'Tambah Buku Baru';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Kategori.php';
require_once __DIR__ . '/../../src/Validator.php';

// Otorisasi: Mahasiswa tidak boleh mengakses halaman ini
$auth->requireRole(['admin', 'petugas']);

$bukuModel = new Buku();
$kategoriModel = new Kategori();
$categories = $kategoriModel->getAll();

$errors = [];
$defaultKode = $bukuModel->generateKodeBuku();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $validator = new Validator($_POST);
    $rules = [
        'kode_buku'    => 'required|unique:buku,kode_buku',
        'judul'        => 'required|min:3|max:200',
        'penulis'      => 'required|min:2|max:100',
        'penerbit'     => 'required|min:2|max:100',
        'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
        'kategori_id'  => 'required|integer',
        'stok'         => 'required|integer|min:0',
        'lokasi_rak'   => 'required|max:30'
    ];

    if ($validator->validate($rules)) {
        try {
            $bukuModel->create($_POST);
            setFlash('success', 'Buku baru berhasil ditambahkan.');
            redirect(APP_URL . '/buku/index.php');
        } catch (Exception $e) {
            $errors[] = 'Gagal menyimpan buku: ' . $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Formulir Tambah Buku Baru</h3>
        <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary btn-sm">&larr; Kembali ke Daftar Buku</a>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin-left: 1.25rem;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= APP_URL; ?>/buku/create.php" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="kode_buku">Kode Buku (Pola: BK-<?= e(APP_NIM); ?>-XXX) *</label>
                    <input type="text" name="kode_buku" id="kode_buku" class="form-control" value="<?= e($_POST['kode_buku'] ?? $defaultKode); ?>" required>
                </div>
                <div class="form-group">
                    <label for="kategori_id">Kategori Buku *</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e((string)$cat['id']); ?>" <?= (isset($_POST['kategori_id']) && (int)$_POST['kategori_id'] === (int)$cat['id']) ? 'selected' : ''; ?>>
                                <?= e($cat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="judul">Judul Lengkap Buku *</label>
                <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Pemrograman Web Modern" value="<?= e($_POST['judul'] ?? ''); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="penulis">Nama Penulis *</label>
                    <input type="text" name="penulis" id="penulis" class="form-control" value="<?= e($_POST['penulis'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit *</label>
                    <input type="text" name="penerbit" id="penerbit" class="form-control" value="<?= e($_POST['penerbit'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') + 1; ?>" value="<?= e($_POST['tahun_terbit'] ?? date('Y')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="stok">Jumlah Stok Tersedia *</label>
                    <input type="number" name="stok" id="stok" class="form-control" min="0" value="<?= e($_POST['stok'] ?? '1'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lokasi_rak">Lokasi Rak *</label>
                    <input type="text" name="lokasi_rak" id="lokasi_rak" class="form-control" placeholder="Contoh: RAK-A1" value="<?= e($_POST['lokasi_rak'] ?? ''); ?>" required>
                </div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
