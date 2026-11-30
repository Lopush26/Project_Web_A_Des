<?php
declare(strict_types=1);

$pageTitle = 'Tambah Kategori Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Kategori.php';
require_once __DIR__ . '/../../src/Validator.php';

$auth->requireRole(['admin', 'petugas']);

$errors = [];
$kategoriModel = new Kategori();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $validator = new Validator($_POST);
    if ($validator->validate([
        'nama_kategori' => 'required|min:3|max:60|unique:kategori,nama_kategori',
        'deskripsi'     => 'max:255'
    ])) {
        try {
            $kategoriModel->create($_POST);
            setFlash('success', 'Kategori baru berhasil ditambahkan.');
            redirect(APP_URL . '/kategori/index.php');
        } catch (Exception $e) {
            $errors[] = 'Gagal menyimpan kategori: ' . $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Tambah Kategori Baru</h3>
        <a href="<?= APP_URL; ?>/kategori/index.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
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

        <form action="<?= APP_URL; ?>/kategori/create.php" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-group">
                <label for="nama_kategori">Nama Kategori *</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" placeholder="Contoh: Kecerdasan Buatan" value="<?= e($_POST['nama_kategori'] ?? ''); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control" placeholder="Deskripsi peruntukan kategori..."><?= e($_POST['deskripsi'] ?? ''); ?></textarea>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <a href="<?= APP_URL; ?>/kategori/index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
