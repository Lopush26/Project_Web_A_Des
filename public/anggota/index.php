<?php
declare(strict_types=1);

$pageTitle = 'Manajemen Anggota Perpustakaan';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../src/Anggota.php';

$auth->requireRole(['admin', 'petugas']);

$anggotaModel = new Anggota();
$search = trim((string)($_GET['search'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));

$allMembers = $anggotaModel->getAll($search, $status !== '' ? $status : null);
$totalRows = count($allMembers);

// Paginasi ringan agar halaman tetap ringkas dan nyaman dibaca
$perPage = 15;
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$currentPage = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$offset = ($currentPage - 1) * $perPage;
$members = array_slice($allMembers, $offset, $perPage);

function buildAnggotaPageUrl(int $page, string $search, string $status): string
{
    $params = ['page' => $page];
    if ($search !== '') {
        $params['search'] = $search;
    }
    if ($status !== '') {
        $params['status'] = $status;
    }
    return APP_URL . '/anggota/index.php?' . http_build_query($params);
}
?>

<div class="action-bar">
    <form action="<?= APP_URL; ?>/anggota/index.php" method="GET" class="search-form">
        <input type="text" name="search" class="form-control search-input" placeholder="Cari NIM, Nama, Email, Prodi..." value="<?= e($search); ?>">
        
        <select name="status" class="form-control search-select">
            <option value="">Semua Status</option>
            <option value="aktif" <?= $status === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
            <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
        </select>

        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($search !== '' || $status !== ''): ?>
            <a href="<?= APP_URL; ?>/anggota/index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <a href="<?= APP_URL; ?>/anggota/create.php" class="btn btn-primary">+ Tambah Anggota Baru</a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Anggota / Mahasiswa</h3>
        <span class="badge badge-primary"><?= $totalRows; ?> Orang</span>
    </div>
    <div class="card-body">
        <?php if (empty($members)): ?>
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ditemukan data anggota.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>NIM &amp; Akun</th>
                            <th>Nama &amp; Kontak</th>
                            <th>L/P</th>
                            <th>Tgl Lahir</th>
                            <th>Program Studi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $m): ?>
                            <tr>
                                <td class="td-nowrap">
                                    <strong><?= e($m['nim']); ?></strong>
                                    <div class="td-meta">
                                        <?php if (!empty($m['username'])): ?>
                                            <code><?= e($m['username']); ?></code>
                                        <?php else: ?>
                                            <span>Belum tertaut</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= e($m['nama']); ?></strong>
                                    <div class="td-meta">
                                        <?= e($m['email']); ?><?= !empty($m['no_telepon']) ? ' &middot; ' . e($m['no_telepon']) : ''; ?>
                                    </div>
                                </td>
                                <td class="td-nowrap"><?= e($m['jenis_kelamin'] ?? '-'); ?></td>
                                <td class="td-nowrap">
                                    <?php if (!empty($m['tanggal_lahir'])): ?>
                                        <?= e($m['tanggal_lahir']); ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-subtle);">Belum diinput</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-nowrap"><?= e($m['program_studi']); ?></td>
                                <td class="td-nowrap">
                                    <?php if ($m['status_aktif'] === 'aktif'): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-nowrap">
                                    <div class="table-actions">
                                        <a href="<?= APP_URL; ?>/anggota/edit.php?id=<?= e((string)$m['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= APP_URL; ?>/anggota/delete.php" method="POST" style="display:inline;">
                                            <?= Csrf::field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string)$m['id']); ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Hapus anggota '<?= e($m['nama']); ?>' beserta akunnya?">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($totalPages > 1): ?>
        <div class="card-footer">
            <span style="font-size: 0.82rem; color: var(--text-muted);">
                Menampilkan <?= $offset + 1; ?>&ndash;<?= min($offset + $perPage, $totalRows); ?> dari <?= $totalRows; ?> anggota (Halaman <?= $currentPage; ?> dari <?= $totalPages; ?>)
            </span>
            <nav class="pagination" aria-label="Navigasi halaman anggota">
                <a href="<?= e(buildAnggotaPageUrl(max(1, $currentPage - 1), $search, $status)); ?>" class="page-link <?= $currentPage <= 1 ? 'disabled' : ''; ?>">&laquo; Prev</a>
                <?php
                $startPage = max(1, $currentPage - 2);
                $endPage = min($totalPages, $currentPage + 2);
                for ($p = $startPage; $p <= $endPage; $p++):
                ?>
                    <a href="<?= e(buildAnggotaPageUrl($p, $search, $status)); ?>" class="page-link <?= $p === $currentPage ? 'active' : ''; ?>"><?= $p; ?></a>
                <?php endfor; ?>
                <a href="<?= e(buildAnggotaPageUrl(min($totalPages, $currentPage + 1), $search, $status)); ?>" class="page-link <?= $currentPage >= $totalPages ? 'disabled' : ''; ?>">Next &raquo;</a>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
