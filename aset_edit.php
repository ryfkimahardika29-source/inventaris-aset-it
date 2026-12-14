<?php
require __DIR__ . '/includes/init.php';
require_login();

$db   = db();
$id   = (int) get_param('id');
$aset = cari_aset($db, $id);

if (!$aset) {
    flash('danger', 'Aset tidak ditemukan.');
    redirect('aset.php');
}

$errors = [];
// Isi form dengan data lama (NULL dari database diubah jadi string kosong)
$data = array_map(fn($v) => (string) ($v ?? ''), array_intersect_key($aset, aset_kosong()));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $data   = aset_dari_input();
    $errors = validasi_aset($db, $data, $id);

    if (!$errors) {
        simpan_aset($db, $data, $id);
        flash('success', "Perubahan aset {$data['kode_aset']} berhasil disimpan.");
        redirect('aset_detail.php?id=' . $id);
    }
}

$kategoriList = $db->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();
$lokasiList   = $db->query('SELECT DISTINCT lokasi FROM aset ORDER BY lokasi')->fetchAll(PDO::FETCH_COLUMN);
$labelTombol  = 'Simpan Perubahan';
$urlBatal     = 'aset_detail.php?id=' . $id;

$pageTitle    = 'Edit Aset';
$pageSubtitle = $aset['kode_aset'] . ' · ' . $aset['nama_perangkat'];
$activeMenu   = 'aset';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_aset.php';
require __DIR__ . '/includes/footer.php';
