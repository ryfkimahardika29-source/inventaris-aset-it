<?php
/**
 * Dimuat di awal setiap halaman: sesi, helper, koneksi database,
 * header keamanan, dan penanganan error.
 */
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

// Header keamanan dasar
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// Sesi login: cookie tidak bisa dibaca JavaScript (httponly) dan aman dari CSRF lintas situs (samesite)
session_name('INVASETSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Error yang tidak tertangani: tampilkan halaman ramah, bukan stack trace
set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    error_log((string) $e);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Terjadi kesalahan</title></head>'
        . '<body style="font-family:system-ui,sans-serif;max-width:640px;margin:60px auto;padding:0 20px;line-height:1.6">'
        . '<h1 style="font-size:22px">Terjadi kesalahan</h1><p>Maaf, permintaan tidak bisa diproses. <a href="index.php">Kembali ke dashboard</a></p>';
    if (config('debug')) {
        echo '<pre style="background:#f4f4f4;padding:12px;white-space:pre-wrap">' . e($e->getMessage()) . '</pre>';
    }
    echo '</body></html>';
});
