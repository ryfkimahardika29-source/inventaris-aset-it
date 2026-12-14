<?php
require __DIR__ . '/includes/init.php';
require_login();

$db   = db();
$aset = cari_aset($db, (int) get_param('id'));

if (!$aset) {
    flash('danger', 'Aset tidak ditemukan.');
    redirect('aset.php');
}

$umur = umur_perangkat($aset['tanggal_pembelian']);
$id   = (int) $aset['id'];

$info = [
    'Kategori'          => e($aset['kategori']),
    'Merek'             => e($aset['merek'] ?: '-'),
    'Model'             => e($aset['model'] ?: '-'),
    'Serial Number'     => '<span class="mono">' . e($aset['serial_number'] ?: '-') . '</span>',
    'IP Address'        => '<span class="mono">' . e($aset['ip_address'] ?: '-') . '</span>',
    'MAC Address'       => '<span class="mono">' . e($aset['mac_address'] ?: '-') . '</span>',
    'Lokasi'            => e($aset['lokasi']),
    'Tanggal Pembelian' => format_tanggal($aset['tanggal_pembelian']),
    'Umur Perangkat'    => format_umur($umur),
];

$pageTitle    = $aset['nama_perangkat'];
$pageSubtitle = 'Kode aset ' . $aset['kode_aset'];
$activeMenu   = 'aset';
$pageActions  = '<a href="aset.php" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>'
              . '<a href="aset_edit.php?id=' . $id . '" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><span class="mono"><?= e($aset['kode_aset']) ?></span> · Detail Perangkat</span>
                <?= kondisi_badge($aset['kondisi']) ?>
            </div>
            <div class="card-body p-4">
                <dl class="detail-grid mb-0">
                    <?php foreach ($info as $label => $nilai): ?>
                        <div>
                            <dt><?= e($label) ?></dt>
                            <dd><?= $nilai ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <?php if ($umur && $umur->y >= 5): ?>
                    <div class="alert alert-warning mt-4 mb-0">
                        <i class="bi bi-hourglass-split"></i> Perangkat sudah berumur lebih dari 5 tahun. Pertimbangkan untuk peremajaan.
                    </div>
                <?php endif; ?>

                <hr class="my-4">
                <div class="small text-uppercase text-muted fw-semibold mb-2">Keterangan</div>
                <p class="mb-0" style="white-space: pre-line"><?= e($aset['keterangan'] ?: 'Tidak ada keterangan.') ?></p>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header">Riwayat Data</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Dibuat</span>
                    <span><?= format_tanggal($aset['created_at'], true) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Diperbarui</span>
                    <span><?= format_tanggal($aset['updated_at'], true) ?></span>
                </div>
            </div>
        </div>

        <div class="card border-danger-subtle">
            <div class="card-body">
                <h2 class="card-title-sm text-danger mb-2">Hapus Aset</h2>
                <p class="small text-muted">Data yang dihapus tidak bisa dikembalikan.</p>
                <form method="post" action="aset_hapus.php"
                      data-confirm="Hapus aset <?= e($aset['kode_aset']) ?> (<?= e($aset['nama_perangkat']) ?>)? Data yang dihapus tidak bisa dikembalikan.">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-trash"></i> Hapus Aset Ini</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
