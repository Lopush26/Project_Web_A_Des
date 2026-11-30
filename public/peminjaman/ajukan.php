<?php
declare(strict_types=1);

$pageTitle = 'Ajukan Peminjaman Buku';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Anggota.php';
require_once __DIR__ . '/../../src/Peminjaman.php';
require_once __DIR__ . '/../../src/Validator.php';

$bukuModel = new Buku();
$anggotaModel = new Anggota();
$pinjamModel = new Peminjaman();

$role = $currentUser['role'];
$preselectedBukuId = !empty($_GET['buku_id']) ? (int)$_GET['buku_id'] : 0;

// Ambil daftar buku yang stoknya tersedia
$availableBooks = array_filter($bukuModel->getAll(), fn($b) => (int)$b['stok'] > 0);

// Jika mahasiswa, anggota_id otomatis dari profil login
$currentAnggota = null;
if ($role === 'mahasiswa') {
    $currentAnggota = $anggotaModel->findByUserId((int)$currentUser['id']);
    if (!$currentAnggota) {
        setFlash('error', 'Data keanggotaan mahasiswa tidak ditemukan. Silakan hubungi petugas perpustakaan.');
        redirect(APP_URL . '/dashboard.php');
    }
}

// Jika admin/petugas ingin membantu mengajukan atas nama mahasiswa
$allMembers = ($role === 'admin' || $role === 'petugas') ? $anggotaModel->getAll('', 'aktif') : [];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verifyOrDie();

    $bukuId = (int)($_POST['buku_id'] ?? 0);
    $tanggalPinjam = trim((string)($_POST['tanggal_pinjam'] ?? date('Y-m-d')));
    $catatan = trim((string)($_POST['catatan'] ?? ''));

    $targetAnggotaId = ($role === 'mahasiswa') 
        ? (int)$currentAnggota['id'] 
        : (int)($_POST['anggota_id'] ?? 0);

    $validator = new Validator([
        'buku_id'        => $bukuId,
        'anggota_id'     => $targetAnggotaId,
        'tanggal_pinjam' => $tanggalPinjam
    ]);

    $rules = [
        'buku_id'        => 'required|integer',
        'anggota_id'     => 'required|integer',
        'tanggal_pinjam' => 'required'
    ];

    if ($validator->validate($rules)) {
        try {
            $kodeTransaksi = $pinjamModel->ajukan($targetAnggotaId, $bukuId, $tanggalPinjam, $catatan);
            setFlash('success', "Permohonan peminjaman berhasil diajukan dengan Kode: {$kodeTransaksi}. Menunggu persetujuan petugas.");
            
            if ($role === 'mahasiswa') {
                redirect(APP_URL . '/peminjaman/riwayat.php');
            } else {
                redirect(APP_URL . '/peminjaman/index.php');
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>

<div class="card" style="max-width: 680px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Formulir Pengajuan Peminjaman Buku</h3>
        <?php if ($role === 'mahasiswa'): ?>
            <a href="<?= APP_URL; ?>/buku/index.php" class="btn btn-secondary btn-sm">&larr; Kembali ke Katalog</a>
        <?php else: ?>
            <a href="<?= APP_URL; ?>/peminjaman/index.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        <?php endif; ?>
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

        <form action="<?= APP_URL; ?>/peminjaman/ajukan.php" method="POST">
            <?= Csrf::field(); ?>

            <?php if ($role === 'mahasiswa'): ?>
                <div class="form-group" style="background: #f8fafc; padding: 1rem; border-radius: 6px; border: 1px solid var(--border-color);">
                    <label>Peminjam Terdaftar:</label>
                    <div style="font-weight: 600; font-size: 1rem; color: var(--text-main);"><?= e($currentAnggota['nama']); ?> (NIM: <?= e($currentAnggota['nim']); ?>)</div>
                    <small style="color: var(--text-muted);"><?= e($currentAnggota['program_studi']); ?> - <?= e($currentAnggota['email']); ?></small>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label for="anggota_id">Pilih Anggota / Mahasiswa *</label>
                    <select name="anggota_id" id="anggota_id" class="form-control" required>
                        <option value="">-- Pilih Anggota Aktif --</option>
                        <?php foreach ($allMembers as $m): ?>
                            <option value="<?= e((string)$m['id']); ?>" <?= (isset($_POST['anggota_id']) && (int)$_POST['anggota_id'] === (int)$m['id']) ? 'selected' : ''; ?>>
                                <?= e($m['nim']); ?> - <?= e($m['nama']); ?> (<?= e($m['program_studi']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="buku_id">Pilih Buku yang Dipinjam *</label>
                <select name="buku_id" id="buku_id" class="form-control" required>
                    <option value="">-- Pilih Judul Buku --</option>
                    <?php foreach ($availableBooks as $b): ?>
                        <?php 
                        $isSelected = (isset($_POST['buku_id']) && (int)$_POST['buku_id'] === (int)$b['id']) || ($preselectedBukuId === (int)$b['id']);
                        ?>
                        <option value="<?= e((string)$b['id']); ?>" <?= $isSelected ? 'selected' : ''; ?>>
                            <?= e($b['kode_buku']); ?> - <?= e($b['judul']); ?> (Tersedia: <?= e((string)$b['stok']); ?> | Rak: <?= e($b['lokasi_rak']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($availableBooks)): ?>
                    <small style="color: var(--danger-color); display: block; margin-top: 4px;">Saat ini tidak ada buku yang stoknya tersedia.</small>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_pinjam">Tanggal Peminjaman *</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" value="<?= e($_POST['tanggal_pinjam'] ?? date('Y-m-d')); ?>" required>
                </div>
                <div class="form-group">
                    <label>Perkiraan Tanggal Jatuh Tempo (<?= MAX_PINJAM_HARI; ?> Hari)</label>
                    <div id="preview_jatuh_tempo" style="padding: 0.6rem 0.75rem; background: #e2e8f0; border-radius: 6px; font-weight: 600; color: #1e293b;">
                        <?= date('Y-m-d', strtotime('+' . MAX_PINJAM_HARI . ' days')); ?> (<?= MAX_PINJAM_HARI; ?> hari)
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan / Keperluan Pinjam</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Contoh: Keperluan referensi skripsi / praktikum..."><?= e($_POST['catatan'] ?? ''); ?></textarea>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary" <?= empty($availableBooks) ? 'disabled' : ''; ?>>Kirim Pengajuan Peminjaman</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
