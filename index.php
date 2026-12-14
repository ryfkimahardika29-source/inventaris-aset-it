<?php
require __DIR__ . '/includes/init.php';
require_login();

$db = db();

// Ringkasan jumlah aset per kondisi
$total = (int) $db->query('SELECT COUNT(*) FROM aset')->fetchColumn();

$perKondisi = array_fill_keys(KONDISI, 0);
foreach ($db->query('SELECT kondisi, COUNT(*) AS jumlah FROM aset GROUP BY kondisi') as $row) {
    $perKondisi[$row['kondisi']] = (int) $row['jumlah'];
}

// Jumlah aset per kategori (LEFT JOIN agar kategori kosong tetap muncul)
$perKategori = $db->query(
    'SELECT k.id, k.nama, COUNT(a.id) AS jumlah
     FROM kategori k
     LEFT JOIN aset a ON a.kategori_id = k.id
     GROUP BY k.id, k.nama
     ORDER BY jumlah DESC, k.nama'
)->fetchAll();
$maksKategori = max(array_merge([1], array_map('intval', array_column($perKategori, 'jumlah'))));

// Aset yang perlu ditindaklanjuti tim IT
$perluTindakan = $db->query(
    "SELECT a.id, a.kode_aset, a.nama_perangkat, a.lokasi, a.kondisi, k.nama AS kategori
     FROM aset a
     JOIN kategori k ON k.id = a.kategori_id
     WHERE a.kondisi <> 'Baik'
     ORDER BY CASE a.kondisi WHEN 'Rusak' THEN 0 ELSE 1 END, a.updated_at DESC
     LIMIT 6"
)->fetchAll();

// Aktivitas terakhir
$terbaru = $db->query(
    'SELECT a.id, a.kode_aset, a.nama_perangkat, a.kondisi, a.updated_at, k.nama AS kategori
     FROM aset a
     JOIN kategori k ON k.id = a.kategori_id
     ORDER BY a.updated_at DESC
     LIMIT 5'
)->fetchAll();

$persen = fn(int $n) => $total > 0 ? round($n / $total * 100) : 0;

$stats = [
    ['Total Aset',      $total,                         'icon-total',     'bi-boxes',               'aset.php',                            'Semua perangkat terdaftar'],
    ['Kondisi Baik',    $perKondisi['Baik'],            'icon-baik',      'bi-check2-circle',       'aset.php?kondisi=Baik',               $persen($perKondisi['Baik']) . '% dari total'],
    ['Perlu Perbaikan', $perKondisi['Perlu Perbaikan'], 'icon-perbaikan', 'bi-tools',               'aset.php?kondisi=Perlu+Perbaikan',    $persen($perKondisi['Perlu Perbaikan']) . '% dari total'],
    ['Rusak',           $perKondisi['Rusak'],           'icon-rusak',     'bi-exclamation-octagon', 'aset.php?kondisi=Rusak',              $persen($perKondisi['Rusak']) . '% dari total'],
];

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Ringkasan kondisi perangkat IT dan jaringan per ' . format_tanggal(date('Y-m-d')) . '.';
$activeMenu   = 'dashboard';
$pageActions  = '<a href="aset_tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Aset</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-3 mb-4">
    <?php foreach ($stats as [$label, $nilai, $iconClass, $icon, $url, $catatan]): ?>
        <div class="col-sm-6 col-xl-3">
            <a href="<?= e($url) ?>" class="card stat-card">
                <span class="stat-icon <?= $iconClass ?>"><i class="bi <?= $icon ?>"></i></span>
                <span>
                    <span class="stat-label d-block"><?= e($label) ?></span>
                    <span class="stat-value d-block"><?= (int) $nilai ?></span>
                    <span class="stat-note"><?= e($catatan) ?></span>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Aset per Kategori</div>
            <div class="card-body">
                <?php foreach ($perKategori as $k): ?>
                    <a href="aset.php?kategori=<?= (int) $k['id'] ?>" class="d-block text-reset text-decoration-none mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-medium"><?= e($k['nama']) ?></span>
                            <span class="text-muted"><?= (int) $k['jumlah'] ?> unit</span>
                        </div>
                        <div class="bar"><span style="width: <?= round((int) $k['jumlah'] / $maksKategori * 100) ?>%"></span></div>
                    </a>
                <?php endforeach; ?>
                <?php if (!$perKategori): ?>
                    <div class="empty-state"><i class="bi bi-tags"></i>Belum ada kategori.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-wrench-adjustable text-warning"></i> Perlu Tindakan</span>
                <a href="aset.php?kondisi=Rusak" class="small fw-normal">Lihat yang rusak</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr><th>Aset</th><th>Lokasi</th><th>Kondisi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($perluTindakan as $a): ?>
                        <tr>
                            <td>
                                <a href="aset_detail.php?id=<?= (int) $a['id'] ?>" class="fw-semibold"><?= e($a['nama_perangkat']) ?></a>
                                <div class="small text-muted"><span class="mono"><?= e($a['kode_aset']) ?></span> · <?= e($a['kategori']) ?></div>
                            </td>
                            <td class="small"><?= e($a['lokasi']) ?></td>
                            <td><?= kondisi_badge($a['kondisi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$perluTindakan): ?>
                        <tr><td colspan="3" class="empty-state"><i class="bi bi-emoji-smile"></i>Semua perangkat dalam kondisi baik.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Terakhir Diperbarui</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Kode</th><th>Perangkat</th><th>Kategori</th><th>Kondisi</th><th>Diperbarui</th></tr>
            </thead>
            <tbody>
            <?php foreach ($terbaru as $a): ?>
                <tr>
                    <td class="mono fw-semibold"><a href="aset_detail.php?id=<?= (int) $a['id'] ?>"><?= e($a['kode_aset']) ?></a></td>
                    <td><?= e($a['nama_perangkat']) ?></td>
                    <td><?= e($a['kategori']) ?></td>
                    <td><?= kondisi_badge($a['kondisi']) ?></td>
                    <td class="text-muted small"><?= format_tanggal($a['updated_at'], true) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$terbaru): ?>
                <tr><td colspan="5" class="empty-state"><i class="bi bi-inbox"></i>Belum ada aset. <a href="aset_tambah.php">Tambah aset pertama</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
