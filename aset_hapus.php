<?php
require __DIR__ . '/includes/init.php';
require_login();
require_post(); // hapus hanya lewat POST + CSRF token, bukan link GET

$db   = db();
$aset = cari_aset($db, (int) post_param('id'));

if (!$aset) {
    flash('danger', 'Aset tidak ditemukan atau sudah dihapus.');
    redirect('aset.php');
}

$stmt = $db->prepare('DELETE FROM aset WHERE id = ?');
$stmt->execute([(int) $aset['id']]);

flash('success', "Aset {$aset['kode_aset']} ({$aset['nama_perangkat']}) berhasil dihapus.");
redirect('aset.php');
