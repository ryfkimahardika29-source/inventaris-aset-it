<?php
require __DIR__ . '/includes/init.php';
require_login();

$db = db();

// Ambil filter dari URL
$q          = get_param('q');
$kategoriId = (int) get_param('kategori');
$kondisi    = get_param('kondisi');
if (!in_array($kondisi, KONDISI, true)) {
    $kondisi = '';
}

[$where, $params] = filter_aset($q, $kategoriId, $kondisi);

// Hitung total untuk pagination
$stmt = $db->prepare("SELECT COUNT(*) FROM aset a $where");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();

$perPage    = (int) config('per_page');
$totalPages = max(1, (int) ceil($total / $perPage));
$page       = min(max(1, (int) get_param('page')), $totalPages);
$offset     = ($page - 1) * $perPage;

// $perPage dan $offset adalah integer hasil hitungan, bukan input mentah
$stmt = $db->prepare(
    "SELECT a.id, a.kode_aset, a.nama_perangkat, a.merek, a.model, a.ip_address, a.lokasi, a.kondisi,
            k.nama AS kategori
     FROM aset a
     JOIN kategori k ON k.id = a.kategori_id
     $where
     ORDER BY a.kode_aset
     LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$asetList = $stmt->fetchAll();

$kategoriList = $db->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();
$adaFilter    = $q !== '' || $kategoriId > 0 || $kondisi !== '';

$pageTitle    = 'Data Aset';
$pageSubtitle = 'Kelola seluruh perangkat komputer dan jaringan kantor.';
$activeMenu   = 'aset';
$pageActions  = '<a href="aset_export.php?' . e(query_string(['page' => null])) . '" class="btn btn-outline-secondary"><i class="bi bi-download"></i> Export CSV</a>'
              . '<a href="aset_tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Aset</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-body border-bottom">
        <form class="row g-2 align-items-end" method="get">
            <div class="col-lg-5">
                <label class="form-label small text-muted mb-1" for="q">Cari</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                           placeholder="Kode, nama, merek, serial, IP, lokasi...">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label small text-muted mb-1" for="kategori">Kategori</label>
                <select class="form-select" id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= (int) $k['id'] ?>" <?= (int) $k['id'] === $kategoriId ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label small text-muted mb-1" for="kondisi">Kondisi</label>
                <select class="form-select" id="kondisi" name="kondisi">
                    <option value="">Semua kondisi</option>
                    <?php foreach (KONDISI as $k): ?>
                        <option value="<?= e($k) ?>" <?= $k === $kondisi ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Terapkan</button>
                <?php if ($adaFilter): ?>
                    <a href="aset.php" class="btn btn-light" title="Reset filter" data-bs-toggle="tooltip"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Perangkat</th>
                <th>Kategori</th>
                <th>IP Address</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($asetList as $a): ?>
                <tr>
                    <td class="mono fw-semibold"><a href="aset_detail.php?id=<?= (int) $a['id'] ?>"><?= e($a['kode_aset']) ?></a></td>
                    <td>
                        <div class="fw-semibold"><?= e($a['nama_perangkat']) ?></div>
                        <div class="small text-muted"><?= e(trim($a['merek'] . ' ' . $a['model'])) ?: '-' ?></div>
                    </td>
                    <td><?= e($a['kategori']) ?></td>
                    <td class="mono"><?= $a['ip_address'] ? e($a['ip_address']) : '<span class="text-muted">-</span>' ?></td>
                    <td><?= e($a['lokasi']) ?></td>
                    <td><?= kondisi_badge($a['kondisi']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="aset_detail.php?id=<?= (int) $a['id'] ?>" class="btn-icon" title="Detail" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>
                        <a href="aset_edit.php?id=<?= (int) $a['id'] ?>" class="btn-icon" title="Edit" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="aset_hapus.php" class="d-inline"
                              data-confirm="Hapus aset <?= e($a['kode_aset']) ?> (<?= e($a['nama_perangkat']) ?>)? Data yang dihapus tidak bisa dikembalikan.">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                            <button type="submit" class="btn-icon text-danger" title="Hapus" data-bs-toggle="tooltip"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$asetList): ?>
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <?= $adaFilter ? 'Tidak ada aset yang cocok dengan pencarian.' : 'Belum ada aset. Klik "Tambah Aset" untuk mulai.' ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total > 0): ?>
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 border-top">
            <span class="small text-muted">
                Menampilkan <?= $offset + 1 ?>-<?= min($offset + $perPage, $total) ?> dari <?= $total ?> aset
            </span>
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Halaman">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= e(query_string(['page' => $page - 1])) ?>" aria-label="Sebelumnya">&laquo;</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= e(query_string(['page' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= e(query_string(['page' => $page + 1])) ?>" aria-label="Berikutnya">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
