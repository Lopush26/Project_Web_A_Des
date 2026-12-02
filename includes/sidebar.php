<?php
declare(strict_types=1);

$currentRole = $currentUser['role'] ?? 'mahasiswa';
$currentScript = $_SERVER['PHP_SELF'] ?? '';
?>
<aside class="app-sidebar">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
        </span>
        <span class="brand-text">E-Library</span>
        <small><?= e(APP_NIM); ?></small>
    </div>

    <ul class="sidebar-nav" id="main-navigation" aria-label="Navigasi utama">
        <li>
            <a href="<?= APP_URL; ?>/dashboard.php" class="<?= str_contains($currentScript, 'dashboard.php') ? 'active' : ''; ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                <span>Dashboard</span>
            </a>
        </li>

        <?php if ($currentRole === 'admin' || $currentRole === 'petugas'): ?>
            <li class="sidebar-nav-heading">Master Data</li>
            <li>
                <a href="<?= APP_URL; ?>/buku/index.php" class="<?= str_contains($currentScript, '/buku/') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span>Koleksi Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/kategori/index.php" class="<?= str_contains($currentScript, '/kategori/') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
                    <span>Kategori Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/anggota/index.php" class="<?= str_contains($currentScript, '/anggota/') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Anggota</span>
                </a>
            </li>

            <li class="sidebar-nav-heading">Sirkulasi</li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/index.php" class="<?= str_contains($currentScript, '/peminjaman/') && !str_contains($currentScript, 'ajukan.php') && !str_contains($currentScript, 'riwayat.php') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/></svg>
                    <span>Transaksi Pinjam/Kembali</span>
                </a>
            </li>

            <li class="sidebar-nav-heading">Laporan</li>
            <li>
                <a href="<?= APP_URL; ?>/laporan/index.php" class="<?= str_contains($currentScript, '/laporan/') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
                    <span>Laporan Terpadu</span>
                </a>
            </li>
        <?php else: ?>
            <li class="sidebar-nav-heading">Layanan Anggota</li>
            <li>
                <a href="<?= APP_URL; ?>/buku/index.php" class="<?= str_contains($currentScript, '/buku/') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Katalog Buku</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/ajukan.php" class="<?= str_contains($currentScript, 'ajukan.php') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    <span>Ajukan Peminjaman</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL; ?>/peminjaman/riwayat.php" class="<?= str_contains($currentScript, 'riwayat.php') ? 'active' : ''; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Riwayat Peminjaman</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <div><strong><?= e(APP_NAME); ?></strong></div>
        <div class="sidebar-footer-sub">NIM: <?= e(APP_NIM); ?></div>
    </div>
</aside>
