<?php
require __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Makassar');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

try {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Gagal terhubung ke database. Pastikan MySQL aktif, database/toko_buah.sql sudah diimport, dan config/database.php benar.');
}

// Alamat dasar proyek, agar jalan di folder apa pun
$root = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin') $root = str_replace('\\', '/', dirname($root));
define('BASE', rtrim($root, '/') . '/');

function q(string $sql, array $p = []): PDOStatement { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return BASE . $p; }
function go(string $p): never { header('Location: ' . url($p)); exit; }
function rp($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$msg, $type]; }
function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function param(string $k): string { return is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : ''; }
function toko(string $k): string {
    static $s = null;
    $s ??= q('SELECT kunci,nilai FROM pengaturan')->fetchAll(PDO::FETCH_KEY_PAIR);
    return $s[$k] ?? '';
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
function csrf(): string { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], post('csrf'))) {
    http_response_code(403); exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
}

$user = null;
if (isset($_SESSION['uid'])) {
    $user = q('SELECT * FROM users WHERE id=? AND aktif=1', [$_SESSION['uid']])->fetch() ?: null;
    if (!$user) unset($_SESSION['uid']);
}
function wajib_login(): array { global $user; if (!$user) { flash('Silakan login dulu.', 'err'); go('login.php'); } return $user; }
function wajib_pelanggan(): array { $u = wajib_login(); if ($u['role'] === 'admin') go('admin/index.php'); return $u; }
function wajib_admin(): array { $u = wajib_login(); if ($u['role'] !== 'admin') go('index.php'); return $u; }

// Upload gambar: hanya JPG/PNG/WEBP maks 2 MB. null = tidak ada file.
function upload(string $field, string $folder): ?string {
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) throw new RuntimeException('Upload gagal. Ukuran maksimal 2 MB.');
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($f['tmp_name'])] ?? null;
    if (!$ext) throw new RuntimeException('File harus JPG, PNG, atau WEBP.');
    $path = "uploads/$folder/" . bin2hex(random_bytes(10)) . ".$ext";
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $path)) throw new RuntimeException('Gagal menyimpan file. Cek izin folder uploads.');
    return $path;
}
function badge(string $s): string { return '<span class="badge ' . strtolower($s) . '">' . e($s) . '</span>'; }

// Ubah status pesanan; stok dikembalikan jika dibatalkan.
function ubah_status(int $id, string $baru): bool {
    global $db;
    $db->beginTransaction();
    $lama = q('SELECT status FROM pesanan WHERE id=? FOR UPDATE', [$id])->fetchColumn();
    $boleh = ['Menunggu' => ['Diproses', 'Dibatalkan'], 'Diproses' => ['Dikirim', 'Dibatalkan'], 'Dikirim' => ['Selesai', 'Dibatalkan']];
    if (!in_array($baru, $boleh[$lama] ?? [], true)) { $db->rollBack(); return false; }
    q('UPDATE pesanan SET status=? WHERE id=?', [$baru, $id]);
    if ($baru === 'Dibatalkan') {
        q('UPDATE produk p JOIN pesanan_item i ON i.produk_id=p.id SET p.stok=p.stok+i.jumlah WHERE i.pesanan_id=?', [$id]);
    }
    $db->commit();
    return true;
}
