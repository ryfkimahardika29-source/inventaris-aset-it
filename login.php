<?php
require __DIR__ . '/includes/init.php';

if (current_user()) {
    redirect('index.php');
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = post_param('username');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT id, username, password_hash, nama_lengkap FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // password_verify membandingkan password dengan hash bcrypt di database
    if ($user && is_string($password) && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user'] = [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama_lengkap'],
        ];
        flash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
        redirect('index.php');
    }

    $error = 'Username atau password salah.';
}

$flashes = get_flashes();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · <?= e(config('app_name')) ?></title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-hero">
            <span class="brand-icon"><i class="bi bi-hdd-network"></i></span>
            <h1>Inventaris Aset IT</h1>
            <p class="mb-0">Catat dan pantau seluruh perangkat komputer dan jaringan kantor di satu tempat.</p>
            <ul>
                <li><i class="bi bi-check-circle-fill"></i> Data perangkat, IP &amp; MAC address</li>
                <li><i class="bi bi-check-circle-fill"></i> Pantau kondisi dan lokasi aset</li>
                <li><i class="bi bi-check-circle-fill"></i> Pencarian, filter, dan export CSV</li>
            </ul>
        </div>

        <div class="login-form">
            <h2 class="h4 fw-bold mb-1" style="color: var(--navy)">Masuk</h2>
            <p class="text-muted mb-4">Gunakan akun administrator untuk melanjutkan.</p>

            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> py-2"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="on">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-control form-control-lg" id="username" name="username"
                           value="<?= e($username) ?>" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>

            <?php if (config('demo_login_hint')): ?>
                <div class="demo-hint mt-4">
                    <i class="bi bi-info-circle"></i> Akun demo: <strong>admin</strong> / <strong>admin123</strong>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
