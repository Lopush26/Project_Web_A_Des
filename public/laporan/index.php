<?php
declare(strict_types=1);

$pageTitle = 'Pusat Laporan Perpustakaan';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Buku.php';
require_once __DIR__ . '/../../src/Anggota.php';
require_once __DIR__ . '/../../src/Peminjaman.php';

$auth->requireRole(['admin', 'petugas']);

$bukuModel = new Buku();
$anggotaModel = new Anggota();
$pinjamModel = new Peminjaman();

$statBuku = $bukuModel->getStatistik();
$totalAnggota = $anggotaModel->countTotal();
$statPinjam = $pinjamModel->getStatistik();
$lateRecords = $pinjamModel->getLaporanKeterlambatan();
?>

<div class="action-bar">
    <div>
        <h3 style="font-size: 1.15rem; font-weight: 600;">Modul Pelaporan Terpadu</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Pilih jenis laporan untuk melihat rekapitulasi data lengkap dengan query JOIN dan opsi cetak dokumen.</p>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
    <div class="card" style="padding: 1.25rem;">
        <h4 style="font-size: 1.1rem; color: var(--primary-color); margin-bottom: 0.5rem;">📖 Laporan Buku</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Daftar seluruh judul pustaka, penerbit, stok, kategori (JOIN), dan lokasi rak.</p>
        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;"><?= e((string)$statBuku['total_judul']); ?> <span style="font-size: 0.85rem; font-weight: normal; color: var(--text-muted);">Judul Buku</span></div>
        <a href="<?= APP_URL; ?>/laporan/buku.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Buku</a>
    </div>

    <div class="card" style="padding: 1.25rem;">
        <h4 style="font-size: 1.1rem; color: var(--success-color); margin-bottom: 0.5rem;">👥 Laporan Anggota</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Rekapitulasi data mahasiswa, program studi, status aktif, dan akun sistem.</p>
        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;"><?= e((string)$totalAnggota); ?> <span style="font-size: 0.85rem; font-weight: normal; color: var(--text-muted);">Mahasiswa</span></div>
        <a href="<?= APP_URL; ?>/laporan/anggota.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Anggota</a>
    </div>

    <div class="card" style="padding: 1.25rem;">
        <h4 style="font-size: 1.1rem; color: var(--info-color); margin-bottom: 0.5rem;">🔄 Laporan Sirkulasi</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Rekap seluruh transaksi peminjaman, detail buku, mahasiswa, dan petugas (JOIN).</p>
        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;"><?= e((string)$statPinjam['total_transaksi']); ?> <span style="font-size: 0.85rem; font-weight: normal; color: var(--text-muted);">Total Transaksi</span></div>
        <a href="<?= APP_URL; ?>/laporan/peminjaman.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Peminjaman</a>
    </div>

    <div class="card" style="padding: 1.25rem;">
        <h4 style="font-size: 1.1rem; color: var(--danger-color); margin-bottom: 0.5rem;">⚠️ Laporan Keterlambatan</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Daftar transaksi yang melewati masa tempo, perhitungan hari telat dan denda.</p>
        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; color: var(--danger-color);"><?= count($lateRecords); ?> <span style="font-size: 0.85rem; font-weight: normal; color: var(--text-muted);">Insiden Terlambat</span></div>
        <a href="<?= APP_URL; ?>/laporan/keterlambatan.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Keterlambatan</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
