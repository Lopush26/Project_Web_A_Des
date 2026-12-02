<?php
declare(strict_types=1);

$pageTitle = 'Tambah Anggota Baru';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Anggota.php';
require_once __DIR__ . '/../../src/Validator.php';

$auth->requireRole(['admin', 'petugas']);

$anggotaModel = new Anggota();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $validator = new Validator($_POST);
    $rules = [
        'nim'           => 'required|min:5|max:20|unique:anggota,nim',
        'nama'          => 'required|min:3|max:100',
        'email'         => 'required|email|unique:anggota,email',
        'program_studi' => 'required|min:3|max:80',
        'status_aktif'  => 'required|in:aktif,nonaktif'
    ];

    if ($validator->validate($rules)) {
        try {
            $anggotaModel->create($_POST, $_POST['password'] ?? 'password123');
            setFlash('success', 'Anggota baru berhasil ditambahkan beserta akun login mahasiswa.');
            redirect(APP_URL . '/anggota/index.php');
        } catch (Exception $e) {
            $errors[] = 'Gagal menyimpan anggota: ' . $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card card--form">
    <div class="card-header">
        <h3 class="card-title">Pendaftaran Anggota Baru</h3>
        <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= APP_URL; ?>/anggota/create.php" method="POST">
            <?= Csrf::field(); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="nim">NIM Mahasiswa *</label>
                    <input type="text" name="nim" id="nim" class="form-control" placeholder="Contoh: D121241116" value="<?= e($_POST['nim'] ?? ''); ?>" required autofocus autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama lengkap mahasiswa" value="<?= e($_POST['nama'] ?? ''); ?>" required autocomplete="name">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin (L/P)</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= (($_POST['jenis_kelamin'] ?? '') === 'L') ? 'selected' : ''; ?>>Laki-laki (L)</option>
                        <option value="P" <?= (($_POST['jenis_kelamin'] ?? '') === 'P') ? 'selected' : ''; ?>>Perempuan (P)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">Alamat Email *</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="email@kampus.ac.id" value="<?= e($_POST['email'] ?? ''); ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="no_telepon">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control" placeholder="08xxxxxxxxxx" value="<?= e($_POST['no_telepon'] ?? ''); ?>" autocomplete="tel">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="program_studi">Program Studi *</label>
                    <input type="text" name="program_studi" id="program_studi" class="form-control" placeholder="Contoh: Teknik Informatika" value="<?= e($_POST['program_studi'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="status_aktif">Status Keaktifan *</label>
                    <select name="status_aktif" id="status_aktif" class="form-control" required>
                        <option value="aktif" <?= (($_POST['status_aktif'] ?? 'aktif') === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= (($_POST['status_aktif'] ?? '') === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="form-note">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="password">Kata Sandi Awal Akun Login (Default: <code>password123</code>)</label>
                    <input type="text" name="password" id="password" class="form-control" value="<?= e($_POST['password'] ?? 'password123'); ?>">
                    <small class="help-text">Akun dibuat otomatis dengan username <code>mhs_[NIM]</code>.</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Daftarkan Anggota</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
