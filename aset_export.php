<?php
require __DIR__ . '/includes/init.php';
require_login();

$db = db();

// Pakai filter yang sama dengan halaman Data Aset
$kondisi = get_param('kondisi');
if (!in_array($kondisi, KONDISI, true)) {
    $kondisi = '';
}
[$where, $params] = filter_aset(get_param('q'), (int) get_param('kategori'), $kondisi);

$stmt = $db->prepare(
    "SELECT a.*, k.nama AS kategori
     FROM aset a
     JOIN kategori k ON k.id = a.kategori_id
     $where
     ORDER BY a.kode_aset"
);
$stmt->execute($params);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="inventaris-aset-it-' . date('Ymd-His') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar

$tulis = fn(array $baris) => fputcsv($out, array_map('csv_aman', $baris), ',', '"', '');

$tulis(['Kode Aset', 'Nama Perangkat', 'Kategori', 'Merek', 'Model', 'Serial Number', 'IP Address',
        'MAC Address', 'Lokasi', 'Kondisi', 'Tanggal Pembelian', 'Keterangan', 'Diperbarui']);

while ($a = $stmt->fetch()) {
    $tulis([
        $a['kode_aset'], $a['nama_perangkat'], $a['kategori'], $a['merek'], $a['model'], $a['serial_number'],
        $a['ip_address'], $a['mac_address'], $a['lokasi'], $a['kondisi'], $a['tanggal_pembelian'],
        $a['keterangan'], $a['updated_at'],
    ]);
}

fclose($out);
