<?php
declare(strict_types=1);

$currentRole = $currentUser['role'] ?? 'mahasiswa';
$currentScript = $_SERVER['PHP_SELF'] ?? '';
?>
<aside class="app-sidebar">
    <div class="sidebar-brand">
        <span>📚 E-Library</span>
        <small><?= e(APP_NIM); ?></small>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="<?= APP_URL; ?>/dashboard.php" class="<?= str_contains($currentScript, 'dashboard.php') ? 'active' : ''; ?>">
                📊 <span>Dashboard</span>
            </a>
        </li>

        <?php if ($currentRole === 'admin' || $currentRole === 'petugas'): ?>
            <li class="sidebar-nav-heading">Master Data</li>
            <li>
                <a href="<?= APP_URL; ?>/buku/index.php" class="<?= str_contains($currentScript, '/buku/') ? 'active' : ''; ?>">
                    📖 <span>Koleksi Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/kategori/index.php" class="<?= str_contains($currentScript, '/kategori/') ? 'active' : ''; ?>">
                    🏷️ <span>Kategori Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/anggota/index.php" class="<?= str_contains($currentScript, '/anggota/') ? 'active' : ''; ?>">
                    👥 <span>Data Anggota</span>
                </a>
            </li>

            <li class="sidebar-nav-heading">Sirkulasi</li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/index.php" class="<?= str_contains($currentScript, '/peminjaman/') && !str_contains($currentScript, 'ajukan.php') && !str_contains($currentScript, 'riwayat.php') ? 'active' : ''; ?>">
                    🔄 <span>Transaksi Pinjam/Kembali</span>
                </a>
            </li>

            <li class="sidebar-nav-heading">Laporan</li>
            <li>
                <a href="<?= APP_URL; ?>/laporan/index.php" class="<?= str_contains($currentScript, '/laporan/') ? 'active' : ''; ?>">
                    📄 <span>Laporan Terpadu</span>
                </a>
            </li>
        <?php else: ?>
            <li class="sidebar-nav-heading">Layanan Anggota</li>
            <li>
                <a href="<?= APP_URL; ?>/buku/index.php" class="<?= str_contains($currentScript, '/buku/') ? 'active' : ''; ?>">
                    🔍 <span>Katalog Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/ajukan.php" class="<?= str_contains($currentScript, 'ajukan.php') ? 'active' : ''; ?>">
                    ✍️ <span>Ajukan Peminjaman</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/riwayat.php" class="<?= str_contains($currentScript, 'riwayat.php') ? 'active' : ''; ?>">
                    📑 <span>Riwayat Peminjaman</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <div><strong><?= e(APP_NAME); ?></strong></div>
        <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">NIM: <?= e(APP_NIM); ?></div>
    </div>
</aside>
