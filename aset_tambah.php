<?php
require __DIR__ . '/includes/init.php';
require_login();

$db     = db();
$errors = [];
$data   = aset_kosong();
$data['kode_aset'] = kode_aset_berikutnya($db); // saran kode otomatis

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $data   = aset_dari_input();
    $errors = validasi_aset($db, $data);

    if (!$errors) {
        $id = simpan_aset($db, $data);
        flash('success', "Aset {$data['kode_aset']} berhasil ditambahkan.");
        redirect('aset_detail.php?id=' . $id);
    }
}

$kategoriList = $db->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();
$lokasiList   = $db->query('SELECT DISTINCT lokasi FROM aset ORDER BY lokasi')->fetchAll(PDO::FETCH_COLUMN);
$labelTombol  = 'Simpan Aset';
$urlBatal     = 'aset.php';

$pageTitle    = 'Tambah Aset';
$pageSubtitle = 'Daftarkan perangkat baru ke inventaris.';
$activeMenu   = 'aset';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_aset.php';
require __DIR__ . '/includes/footer.php';
