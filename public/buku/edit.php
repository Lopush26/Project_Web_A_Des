<?php
declare(strict_types=1);

$pageTitle = 'Edit Data Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Kategori.php';
require_once __DIR__ . '/../../src/Validator.php';

$auth->requireRole(['admin', 'petugas']);

$bukuModel = new Buku();
$kategoriModel = new Kategori();

$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$buku = $bukuModel->find($id);

if (!$buku) {
    setFlash('error', 'Buku tidak ditemukan.');
    redirect(APP_URL . '/buku/index.php');
}

$categories = $kategoriModel->getAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $validator = new Validator($_POST);
    $rules = [
        'kode_buku'    => 'required|unique:buku,kode_buku,' . $id . ',id',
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
            $bukuModel->update($id, $_POST);
            setFlash('success', 'Data buku berhasil diperbarui.');
            redirect(APP_URL . '/buku/index.php');
        } catch (Exception $e) {
            $errors[] = 'Gagal memperbarui buku: ' . $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Edit Buku: <?= e($buku['judul']); ?></h3>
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

        <form action="<?= APP_URL; ?>/buku/edit.php?id=<?= e((string)$id); ?>" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="kode_buku">Kode Buku *</label>
                    <input type="text" name="kode_buku" id="kode_buku" class="form-control" value="<?= e($_POST['kode_buku'] ?? $buku['kode_buku']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="kategori_id">Kategori Buku *</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <?php $selectedId = (int)($_POST['kategori_id'] ?? $buku['kategori_id']); ?>
                            <option value="<?= e((string)$cat['id']); ?>" <?= $selectedId === (int)$cat['id'] ? 'selected' : ''; ?>>
                                <?= e($cat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="judul">Judul Lengkap Buku *</label>
                <input type="text" name="judul" id="judul" class="form-control" value="<?= e($_POST['judul'] ?? $buku['judul']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="penulis">Nama Penulis *</label>
                    <input type="text" name="penulis" id="penulis" class="form-control" value="<?= e($_POST['penulis'] ?? $buku['penulis']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit *</label>
                    <input type="text" name="penerbit" id="penerbit" class="form-control" value="<?= e($_POST['penerbit'] ?? $buku['penerbit']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') + 1; ?>" value="<?= e((string)($_POST['tahun_terbit'] ?? $buku['tahun_terbit'])); ?>" required>
                </div>
                <div class="form-group">
                    <label for="stok">Jumlah Stok *</label>
                    <input type="number" name="stok" id="stok" class="form-control" min="0" value="<?= e((string)($_POST['stok'] ?? $buku['stok'])); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lokasi_rak">Lokasi Rak *</label>
                    <input type="text" name="lokasi_rak" id="lokasi_rak" class="form-control" value="<?= e($_POST['lokasi_rak'] ?? $buku['lokasi_rak']); ?>" required>
                </div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
