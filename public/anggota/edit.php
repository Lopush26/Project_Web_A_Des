<?php
declare(strict_types=1);

$pageTitle = 'Edit Data Anggota';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Anggota.php';
require_once __DIR__ . '/../../src/Validator.php';

$auth->requireRole(['admin', 'petugas']);

$anggotaModel = new Anggota();
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$member = $anggotaModel->find($id);

if (!$member) {
    setFlash('error', 'Data anggota tidak ditemukan.');
    redirect(APP_URL . '/anggota/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $validator = new Validator($_POST);
    $rules = [
        'nim'           => 'required|min:5|max:20|unique:anggota,nim,' . $id . ',id',
        'nama'          => 'required|min:3|max:100',
        'email'         => 'required|email|unique:anggota,email,' . $id . ',id',
        'program_studi' => 'required|min:3|max:80',
        'status_aktif'  => 'required|in:aktif,nonaktif'
    ];

    if ($validator->validate($rules)) {
        try {
            $anggotaModel->update($id, $_POST);
            setFlash('success', 'Data anggota berhasil diperbarui.');
            redirect(APP_URL . '/anggota/index.php');
        } catch (Exception $e) {
            $errors[] = 'Gagal memperbarui anggota: ' . $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Edit Anggota: <?= e($member['nama']); ?></h3>
        <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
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

        <form action="<?= APP_URL; ?>/anggota/edit.php?id=<?= e((string)$id); ?>" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="nim">NIM Mahasiswa *</label>
                    <input type="text" name="nim" id="nim" class="form-control" value="<?= e($_POST['nim'] ?? $member['nim']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?= e($_POST['nama'] ?? $member['nama']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin (L/P)</label>
                    <?php $selectedJk = $_POST['jenis_kelamin'] ?? ($member['jenis_kelamin'] ?? ''); ?>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= $selectedJk === 'L' ? 'selected' : ''; ?>>Laki-laki (L)</option>
                        <option value="P" <?= $selectedJk === 'P' ? 'selected' : ''; ?>>Perempuan (P)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="<?= e($_POST['tanggal_lahir'] ?? ($member['tanggal_lahir'] ?? '')); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Alamat Email *</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?= e($_POST['email'] ?? $member['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="no_telepon">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control" value="<?= e($_POST['no_telepon'] ?? ($member['no_telepon'] ?? '')); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="program_studi">Program Studi *</label>
                    <input type="text" name="program_studi" id="program_studi" class="form-control" value="<?= e($_POST['program_studi'] ?? $member['program_studi']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="status_aktif">Status Keaktifan *</label>
                    <?php $selectedStatus = $_POST['status_aktif'] ?? $member['status_aktif']; ?>
                    <select name="status_aktif" id="status_aktif" class="form-control" required>
                        <option value="aktif" <?= $selectedStatus === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= $selectedStatus === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
