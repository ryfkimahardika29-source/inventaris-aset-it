<?php
require __DIR__ . '/includes/init.php';
require_login();

$db     = db();
$errors = [];
$form   = ['id' => 0, 'nama' => '', 'keterangan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    /* ---------- Hapus kategori ---------- */
    if (post_param('aksi') === 'hapus') {
        $id   = (int) post_param('id');
        $stmt = $db->prepare('SELECT nama FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
        $nama = $stmt->fetchColumn();

        if ($nama === false) {
            flash('danger', 'Kategori tidak ditemukan.');
        } else {
            $stmt = $db->prepare('SELECT COUNT(*) FROM aset WHERE kategori_id = ?');
            $stmt->execute([$id]);
            $jumlah = (int) $stmt->fetchColumn();

            if ($jumlah > 0) {
                // Dicek di aplikasi agar pesannya jelas; foreign key di database juga menolak (ON DELETE RESTRICT)
                flash('danger', "Kategori \"$nama\" masih dipakai oleh $jumlah aset. Pindahkan asetnya ke kategori lain dulu.");
            } else {
                $db->prepare('DELETE FROM kategori WHERE id = ?')->execute([$id]);
                flash('success', "Kategori \"$nama\" berhasil dihapus.");
            }
        }
        redirect('kategori.php');
    }

    /* ---------- Tambah / edit kategori ---------- */
    $form = [
        'id'         => (int) post_param('id'),
        'nama'       => post_param('nama'),
        'keterangan' => post_param('keterangan'),
    ];

    if ($form['nama'] === '') {
        $errors['nama'] = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($form['nama']) > 50) {
        $errors['nama'] = 'Maksimal 50 karakter.';
    } else {
        $stmt = $db->prepare('SELECT COUNT(*) FROM kategori WHERE LOWER(nama) = LOWER(?) AND id <> ?');
        $stmt->execute([$form['nama'], $form['id']]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['nama'] = 'Kategori dengan nama ini sudah ada.';
        }
    }
    if (mb_strlen($form['keterangan']) > 255) {
        $errors['keterangan'] = 'Maksimal 255 karakter.';
    }

    if (!$errors) {
        $keterangan = $form['keterangan'] === '' ? null : $form['keterangan'];

        if ($form['id'] > 0) {
            $stmt = $db->prepare('UPDATE kategori SET nama = ?, keterangan = ? WHERE id = ?');
            $stmt->execute([$form['nama'], $keterangan, $form['id']]);
            flash('success', "Kategori \"{$form['nama']}\" berhasil diperbarui.");
        } else {
            $stmt = $db->prepare('INSERT INTO kategori (nama, keterangan) VALUES (?, ?)');
            $stmt->execute([$form['nama'], $keterangan]);
            flash('success', "Kategori \"{$form['nama']}\" berhasil ditambahkan.");
        }
        redirect('kategori.php');
    }
} elseif ($editId = (int) get_param('edit')) {
    $stmt = $db->prepare('SELECT id, nama, keterangan FROM kategori WHERE id = ?');
    $stmt->execute([$editId]);
    $form = $stmt->fetch() ?: $form;
}

$sedangEdit = (int) $form['id'] > 0;

$kategoriList = $db->query(
    'SELECT k.id, k.nama, k.keterangan, COUNT(a.id) AS jumlah_aset
     FROM kategori k
     LEFT JOIN aset a ON a.kategori_id = k.id
     GROUP BY k.id, k.nama, k.keterangan
     ORDER BY k.nama'
)->fetchAll();

$pageTitle    = 'Kategori';
$pageSubtitle = 'Kelompokkan aset berdasarkan jenis perangkat.';
$activeMenu   = 'kategori';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><?= $sedangEdit ? 'Edit Kategori' : 'Tambah Kategori' ?></div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label" for="nama">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control<?= invalid($errors, 'nama') ?>" id="nama" name="nama"
                               value="<?= e($form['nama']) ?>" maxlength="50" placeholder="Contoh: Firewall" required>
                        <?= error_text($errors, 'nama') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="keterangan">Keterangan</label>
                        <input type="text" class="form-control<?= invalid($errors, 'keterangan') ?>" id="keterangan" name="keterangan"
                               value="<?= e($form['keterangan']) ?>" maxlength="255">
                        <?= error_text($errors, 'keterangan') ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-check-lg"></i> <?= $sedangEdit ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
                        </button>
                        <?php if ($sedangEdit): ?>
                            <a href="kategori.php" class="btn btn-light">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr><th>Nama</th><th>Keterangan</th><th class="text-center">Jumlah Aset</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($kategoriList as $k): ?>
                        <tr class="<?= (int) $k['id'] === (int) $form['id'] ? 'table-active' : '' ?>">
                            <td class="fw-semibold"><?= e($k['nama']) ?></td>
                            <td class="text-muted small"><?= e($k['keterangan'] ?: '-') ?></td>
                            <td class="text-center">
                                <a href="aset.php?kategori=<?= (int) $k['id'] ?>" class="badge rounded-pill text-bg-light border"><?= (int) $k['jumlah_aset'] ?></a>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="kategori.php?edit=<?= (int) $k['id'] ?>" class="btn-icon" title="Edit" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>
                                <?php if ((int) $k['jumlah_aset'] > 0): ?>
                                    <span class="d-inline-block" tabindex="0" title="Masih dipakai <?= (int) $k['jumlah_aset'] ?> aset" data-bs-toggle="tooltip">
                                        <button type="button" class="btn-icon text-danger opacity-50" disabled><i class="bi bi-trash"></i></button>
                                    </span>
                                <?php else: ?>
                                    <form method="post" class="d-inline" data-confirm="Hapus kategori <?= e($k['nama']) ?>?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                        <button type="submit" class="btn-icon text-danger" title="Hapus" data-bs-toggle="tooltip"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$kategoriList): ?>
                        <tr><td colspan="4" class="empty-state"><i class="bi bi-tags"></i>Belum ada kategori.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
