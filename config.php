<?php
/**
 * Konfigurasi aplikasi Inventaris Aset IT.
 *
 * db_driver:
 *   - 'sqlite' : langsung jalan tanpa setup (database dibuat otomatis).
 *   - 'mysql'  : untuk XAMPP / hosting. Impor dulu database/mysql.sql.
 */
return [
    'app_name'  => 'Inventaris Aset IT',
    'db_driver' => 'sqlite',

    'sqlite' => [
        'path' => __DIR__ . '/database/inventaris.sqlite',
    ],

    'mysql' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'dbname'   => 'inventaris_aset',
        'username' => 'root',
        'password' => '',
    ],

    // Jumlah baris per halaman di tabel aset.
    'per_page' => 10,

    // Tampilkan info akun demo di halaman login (matikan di produksi).
    'demo_login_hint' => true,

    // Tampilkan detail error. Ubah ke false saat di-hosting.
    'debug' => true,
];
