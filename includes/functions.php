<?php
/**
 * Fungsi bantu (helper) yang dipakai di banyak halaman.
 */

const KONDISI = ['Baik', 'Perlu Perbaikan', 'Rusak'];

/* ------------------------------------------------------------------
 * Umum
 * ------------------------------------------------------------------ */

function config(?string $key = null)
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config.php';
    }
    return $key === null ? $config : ($config[$key] ?? null);
}

/** Escape teks sebelum ditampilkan di HTML (mencegah XSS). */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Ambil parameter GET sebagai string yang sudah di-trim. */
function get_param(string $key): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Ambil parameter POST sebagai string yang sudah di-trim. */
function post_param(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Susun query string dari parameter GET saat ini + perubahan (untuk pagination & export). */
function query_string(array $changes = []): string
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return http_build_query($params);
}

/* ------------------------------------------------------------------
 * Pesan flash (notifikasi sekali tampil setelah redirect)
 * ------------------------------------------------------------------ */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/* ------------------------------------------------------------------
 * Keamanan: CSRF token
 * ------------------------------------------------------------------ */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir sudah kedaluwarsa. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}

/** Halaman yang mengubah data hanya boleh diakses lewat POST + CSRF token valid. */
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan.');
    }
    verify_csrf();
}

/* ------------------------------------------------------------------
 * Autentikasi
 * ------------------------------------------------------------------ */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        redirect('login.php');
    }
}

/* ------------------------------------------------------------------
 * Tampilan
 * ------------------------------------------------------------------ */

function kondisi_badge(string $kondisi): string
{
    $class = [
        'Baik'            => 'badge-baik',
        'Perlu Perbaikan' => 'badge-perbaikan',
        'Rusak'           => 'badge-rusak',
    ][$kondisi] ?? 'text-bg-secondary';

    return '<span class="badge badge-kondisi ' . $class . '">' . e($kondisi) . '</span>';
}

function format_tanggal(?string $tanggal, bool $denganJam = false): string
{
    if (!$tanggal) {
        return '-';
    }
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return e($tanggal);
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $hasil = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $denganJam ? $hasil . ', ' . date('H:i', $ts) : $hasil;
}

/** Umur perangkat sejak tanggal pembelian, misalnya "3 tahun 2 bulan". */
function umur_perangkat(?string $tanggal): ?DateInterval
{
    if (!$tanggal) {
        return null;
    }
    try {
        $diff = (new DateTime($tanggal))->diff(new DateTime('today'));
    } catch (Exception $e) {
        return null;
    }
    return $diff->invert ? null : $diff;
}

function format_umur(?DateInterval $umur): string
{
    if (!$umur) {
        return '-';
    }
    $bagian = [];
    if ($umur->y) {
        $bagian[] = $umur->y . ' tahun';
    }
    if ($umur->m) {
        $bagian[] = $umur->m . ' bulan';
    }
    return $bagian ? implode(' ', $bagian) : 'Kurang dari 1 bulan';
}

/** Kelas CSS "is-invalid" untuk input yang gagal validasi. */
function invalid(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

function error_text(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<div class="invalid-feedback">' . e($errors[$field]) . '</div>' : '';
}

/* ------------------------------------------------------------------
 * Data aset
 * ------------------------------------------------------------------ */

function cari_aset(PDO $db, int $id): ?array
{
    $stmt = $db->prepare(
        'SELECT a.*, k.nama AS kategori
         FROM aset a
         JOIN kategori k ON k.id = a.kategori_id
         WHERE a.id = ?'
    );
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** Bangun klausa WHERE untuk pencarian + filter. Nilai selalu lewat parameter (aman dari SQL injection). */
function filter_aset(string $q, int $kategoriId, string $kondisi): array
{
    $where  = [];
    $params = [];

    if ($q !== '') {
        $where[] = '(a.kode_aset LIKE ? OR a.nama_perangkat LIKE ? OR a.merek LIKE ? OR a.model LIKE ?
                     OR a.serial_number LIKE ? OR a.ip_address LIKE ? OR a.lokasi LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like, $like, $like, $like);
    }
    if ($kategoriId > 0) {
        $where[]  = 'a.kategori_id = ?';
        $params[] = $kategoriId;
    }
    if ($kondisi !== '') {
        $where[]  = 'a.kondisi = ?';
        $params[] = $kondisi;
    }

    return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
}

/** Kode aset berikutnya, misalnya AST-0015. */
function kode_aset_berikutnya(PDO $db): string
{
    $max = 0;
    $kodeList = $db->query("SELECT kode_aset FROM aset WHERE kode_aset LIKE 'AST-%'")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($kodeList as $kode) {
        if (preg_match('/^AST-(\d+)$/', $kode, $m)) {
            $max = max($max, (int) $m[1]);
        }
    }
    return sprintf('AST-%04d', $max + 1);
}

function aset_kosong(): array
{
    return [
        'kode_aset' => '', 'nama_perangkat' => '', 'kategori_id' => '', 'merek' => '', 'model' => '',
        'serial_number' => '', 'ip_address' => '', 'mac_address' => '', 'lokasi' => '',
        'kondisi' => 'Baik', 'tanggal_pembelian' => '', 'keterangan' => '',
    ];
}

/** Ambil isi form aset dari $_POST dan rapikan formatnya. */
function aset_dari_input(): array
{
    $data = [];
    foreach (array_keys(aset_kosong()) as $field) {
        $data[$field] = post_param($field);
    }
    $data['kode_aset']   = strtoupper($data['kode_aset']);
    $data['mac_address'] = strtoupper(str_replace('-', ':', $data['mac_address']));
    return $data;
}

/** Validasi di sisi server. Mengembalikan array error: [nama_field => pesan]. */
function validasi_aset(PDO $db, array $data, ?int $id = null): array
{
    $errors = [];

    if ($data['kode_aset'] === '') {
        $errors['kode_aset'] = 'Kode aset wajib diisi.';
    } elseif (!preg_match('/^[A-Z0-9-]{3,20}$/', $data['kode_aset'])) {
        $errors['kode_aset'] = 'Gunakan 3-20 karakter huruf, angka, atau tanda hubung. Contoh: AST-0015.';
    } elseif (nilai_sudah_dipakai($db, 'kode_aset', $data['kode_aset'], $id)) {
        $errors['kode_aset'] = 'Kode aset ini sudah dipakai perangkat lain.';
    }

    if ($data['nama_perangkat'] === '') {
        $errors['nama_perangkat'] = 'Nama perangkat wajib diisi.';
    } elseif (mb_strlen($data['nama_perangkat']) > 100) {
        $errors['nama_perangkat'] = 'Maksimal 100 karakter.';
    }

    $stmt = $db->prepare('SELECT COUNT(*) FROM kategori WHERE id = ?');
    $stmt->execute([(int) $data['kategori_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $errors['kategori_id'] = 'Pilih kategori.';
    }

    foreach (['merek' => 50, 'model' => 50, 'serial_number' => 50, 'lokasi' => 100, 'keterangan' => 1000] as $field => $maks) {
        if (mb_strlen($data[$field]) > $maks) {
            $errors[$field] = "Maksimal $maks karakter.";
        }
    }

    if ($data['serial_number'] !== '' && !isset($errors['serial_number'])
        && nilai_sudah_dipakai($db, 'serial_number', $data['serial_number'], $id)) {
        $errors['serial_number'] = 'Serial number ini sudah terdaftar di aset lain.';
    }

    if ($data['ip_address'] !== '' && !filter_var($data['ip_address'], FILTER_VALIDATE_IP)) {
        $errors['ip_address'] = 'Format IP address tidak valid. Contoh: 192.168.1.10';
    }

    if ($data['mac_address'] !== '' && !preg_match('/^([0-9A-F]{2}:){5}[0-9A-F]{2}$/', $data['mac_address'])) {
        $errors['mac_address'] = 'Format MAC address tidak valid. Contoh: 4C:5E:0C:12:34:56';
    }

    if ($data['lokasi'] === '') {
        $errors['lokasi'] = 'Lokasi wajib diisi.';
    }

    if (!in_array($data['kondisi'], KONDISI, true)) {
        $errors['kondisi'] = 'Pilih kondisi yang valid.';
    }

    if ($data['tanggal_pembelian'] !== '') {
        $tanggal = DateTime::createFromFormat('!Y-m-d', $data['tanggal_pembelian']);
        if (!$tanggal || $tanggal->format('Y-m-d') !== $data['tanggal_pembelian']) {
            $errors['tanggal_pembelian'] = 'Format tanggal tidak valid.';
        } elseif ($tanggal > new DateTime('today')) {
            $errors['tanggal_pembelian'] = 'Tanggal pembelian tidak boleh di masa depan.';
        }
    }

    return $errors;
}

/** Cek nilai unik (kode aset / serial number), kecuali milik aset yang sedang diedit. */
function nilai_sudah_dipakai(PDO $db, string $kolom, string $nilai, ?int $kecualiId = null): bool
{
    if (!in_array($kolom, ['kode_aset', 'serial_number'], true)) {
        throw new InvalidArgumentException('Kolom tidak diizinkan.');
    }

    $sql    = "SELECT COUNT(*) FROM aset WHERE $kolom = ?";
    $params = [$nilai];
    if ($kecualiId !== null) {
        $sql     .= ' AND id <> ?';
        $params[] = $kecualiId;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn() > 0;
}

/** Simpan aset baru (INSERT) atau perbarui aset lama (UPDATE). Mengembalikan id aset. */
function simpan_aset(PDO $db, array $data, ?int $id = null): int
{
    $kosongJadiNull = fn(string $v) => $v === '' ? null : $v;
    $sekarang = date('Y-m-d H:i:s');

    $params = [
        ':kode_aset'         => $data['kode_aset'],
        ':nama_perangkat'    => $data['nama_perangkat'],
        ':kategori_id'       => (int) $data['kategori_id'],
        ':merek'             => $kosongJadiNull($data['merek']),
        ':model'             => $kosongJadiNull($data['model']),
        ':serial_number'     => $kosongJadiNull($data['serial_number']),
        ':ip_address'        => $kosongJadiNull($data['ip_address']),
        ':mac_address'       => $kosongJadiNull($data['mac_address']),
        ':lokasi'            => $data['lokasi'],
        ':kondisi'           => $data['kondisi'],
        ':tanggal_pembelian' => $kosongJadiNull($data['tanggal_pembelian']),
        ':keterangan'        => $kosongJadiNull($data['keterangan']),
        ':updated_at'        => $sekarang,
    ];

    if ($id === null) {
        $params[':created_at'] = $sekarang;
        $stmt = $db->prepare(
            'INSERT INTO aset (kode_aset, nama_perangkat, kategori_id, merek, model, serial_number,
                               ip_address, mac_address, lokasi, kondisi, tanggal_pembelian, keterangan,
                               created_at, updated_at)
             VALUES (:kode_aset, :nama_perangkat, :kategori_id, :merek, :model, :serial_number,
                     :ip_address, :mac_address, :lokasi, :kondisi, :tanggal_pembelian, :keterangan,
                     :created_at, :updated_at)'
        );
        $stmt->execute($params);
        return (int) $db->lastInsertId();
    }

    $params[':id'] = $id;
    $stmt = $db->prepare(
        'UPDATE aset SET
            kode_aset = :kode_aset, nama_perangkat = :nama_perangkat, kategori_id = :kategori_id,
            merek = :merek, model = :model, serial_number = :serial_number,
            ip_address = :ip_address, mac_address = :mac_address, lokasi = :lokasi,
            kondisi = :kondisi, tanggal_pembelian = :tanggal_pembelian, keterangan = :keterangan,
            updated_at = :updated_at
         WHERE id = :id'
    );
    $stmt->execute($params);
    return $id;
}

/** Cegah CSV/formula injection saat file dibuka di Excel. */
function csv_aman($value): string
{
    $value = (string) ($value ?? '');
    return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
}
