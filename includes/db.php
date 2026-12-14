<?php
/**
 * Koneksi database dengan PDO.
 * Satu kode yang sama bisa dipakai untuk SQLite maupun MySQL.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error SQL jadi exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
    ];

    $driver = config('db_driver');

    try {
        if ($driver === 'mysql') {
            $m   = config('mysql');
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $m['host'], $m['port'], $m['dbname']);
            $pdo = new PDO($dsn, $m['username'], $m['password'], $options);
        } else {
            $pdo = new PDO('sqlite:' . config('sqlite')['path'], null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');

            // Buat tabel + data contoh otomatis saat pertama kali dijalankan.
            $sudahAda = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'users'")->fetchColumn();
            if (!$sudahAda) {
                $pdo->exec(file_get_contents(__DIR__ . '/../database/sqlite.sql'));
            }
        }
    } catch (PDOException $e) {
        tampilkan_error_db($e->getMessage(), (string) $driver);
    }

    return $pdo;
}

function tampilkan_error_db(string $pesan, string $driver): void
{
    http_response_code(500);

    $saran = $driver === 'mysql'
        ? 'Pastikan MySQL di XAMPP sudah Start, database "inventaris_aset" sudah dibuat dengan mengimpor database/mysql.sql, dan username/password di config.php sudah benar.'
        : 'Pastikan ekstensi pdo_sqlite aktif dan folder database/ bisa ditulis oleh web server. Atau ganti db_driver ke "mysql" di config.php.';

    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Koneksi database gagal</title></head>'
        . '<body style="font-family:system-ui,sans-serif;max-width:640px;margin:60px auto;padding:0 20px;line-height:1.6">'
        . '<h1 style="font-size:22px">Koneksi database gagal</h1>'
        . '<p>' . e($saran) . '</p>';
    if (config('debug')) {
        echo '<pre style="background:#f4f4f4;padding:12px;white-space:pre-wrap">' . e($pesan) . '</pre>';
    }
    echo '</body></html>';
    exit;
}
