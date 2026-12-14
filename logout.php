<?php
require __DIR__ . '/includes/init.php';
require_post();

// Hapus data sesi lalu ganti session ID
$_SESSION = [];
session_regenerate_id(true);

flash('success', 'Anda sudah logout.');
redirect('login.php');
