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
        <h3 style="font-size: 1.05rem; font-weight: 700;">Modul Pelaporan Terpadu</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Pilih jenis laporan untuk melihat rekapitulasi data lengkap dengan query JOIN dan opsi cetak dokumen.</p>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
    <div class="card" style="padding: 1.25rem; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--sky-dark);">Laporan Buku</h4>
            <div class="stat-icon" style="width: 34px; height: 34px;" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; flex: 1;">Daftar seluruh judul pustaka, penerbit, stok, kategori (JOIN), dan lokasi rak.</p>
        <div style="font-size: 1.65rem; font-weight: 800; margin-bottom: 1rem; color: var(--text-main); font-variant-numeric: tabular-nums;"><?= e((string)$statBuku['total_judul']); ?> <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">Judul Buku</span></div>
        <a href="<?= APP_URL; ?>/laporan/buku.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Buku</a>
    </div>

    <div class="card" style="padding: 1.25rem; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--success-color);">Laporan Anggota</h4>
            <div class="stat-icon" style="width: 34px; height: 34px; background: #DCFCE7; color: var(--success-color);" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; flex: 1;">Rekapitulasi data mahasiswa, program studi, status aktif, dan akun sistem.</p>
        <div style="font-size: 1.65rem; font-weight: 800; margin-bottom: 1rem; color: var(--text-main); font-variant-numeric: tabular-nums;"><?= e((string)$totalAnggota); ?> <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">Mahasiswa</span></div>
        <a href="<?= APP_URL; ?>/laporan/anggota.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Anggota</a>
    </div>

    <div class="card" style="padding: 1.25rem; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--sky-primary);">Laporan Sirkulasi</h4>
            <div class="stat-icon" style="width: 34px; height: 34px;" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/></svg>
            </div>
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; flex: 1;">Rekap seluruh transaksi peminjaman, detail buku, mahasiswa, dan petugas (JOIN).</p>
        <div style="font-size: 1.65rem; font-weight: 800; margin-bottom: 1rem; color: var(--text-main); font-variant-numeric: tabular-nums;"><?= e((string)$statPinjam['total_transaksi']); ?> <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">Total Transaksi</span></div>
        <a href="<?= APP_URL; ?>/laporan/peminjaman.php" class="btn btn-outline-primary btn-sm" style="width: 100%;">Buka Laporan Peminjaman</a>
    </div>

    <div class="card" style="padding: 1.25rem; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--pink-accent);">Laporan Keterlambatan</h4>
            <div class="stat-icon" style="width: 34px; height: 34px; background: var(--pink-soft); color: var(--pink-accent);" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </div>
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; flex: 1;">Daftar transaksi yang melewati masa tempo, perhitungan hari telat dan denda.</p>
        <div style="font-size: 1.65rem; font-weight: 800; margin-bottom: 1rem; color: var(--pink-accent); font-variant-numeric: tabular-nums;"><?= count($lateRecords); ?> <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">Insiden Terlambat</span></div>
        <a href="<?= APP_URL; ?>/laporan/keterlambatan.php" class="btn btn-accent btn-sm" style="width: 100%;">Buka Laporan Keterlambatan</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
