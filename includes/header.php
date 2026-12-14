<?php
/**
 * Layout bagian atas (sidebar + topbar).
 * Variabel dari halaman: $pageTitle, $pageSubtitle (opsional), $activeMenu, $pageActions (opsional, HTML).
 */
$user = current_user();
$menu = [
    'dashboard' => ['index.php',    'bi-speedometer2',          'Dashboard'],
    'aset'      => ['aset.php',     'bi-pc-display-horizontal', 'Data Aset'],
    'kategori'  => ['kategori.php', 'bi-tags',                  'Kategori'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Dashboard') ?> · <?= e(config('app_name')) ?></title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="index.php">
            <span class="brand-icon"><i class="bi bi-hdd-network"></i></span>
            <span class="brand-text">Inventaris<small>Aset IT</small></span>
        </a>

        <nav class="nav-menu">
            <?php foreach ($menu as $key => [$url, $icon, $label]): ?>
                <a href="<?= $url ?>" class="<?= ($activeMenu ?? '') === $key ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?>"></i><span><?= $label ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-box">
                <span class="avatar"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
                <span class="user-meta">
                    <strong><?= e($user['nama']) ?></strong>
                    <small>@<?= e($user['username']) ?></small>
                </span>
            </div>
            <form method="post" action="logout.php">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-logout"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1 class="page-title"><?= e($pageTitle ?? '') ?></h1>
                <?php if (!empty($pageSubtitle)): ?>
                    <p class="page-subtitle"><?= e($pageSubtitle) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($pageActions)): ?>
                <div class="topbar-actions"><?= $pageActions ?></div>
            <?php endif; ?>
        </header>

        <div class="content">
            <?php foreach (get_flashes() as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endforeach; ?>
