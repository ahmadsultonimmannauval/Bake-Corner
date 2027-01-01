<?php
declare(strict_types=1);
session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'toko_roti';
const DB_USER = 'root';
const DB_PASS = '';
const ADMIN_EMAIL = 'admin@bakecorner.local';
const ADMIN_PASSWORD = 'admin123'; // Ganti sebelum website dipublikasikan.
const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2 MB

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    return $pdo;
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return 'Rp '.number_format((float)$v, 0, ',', '.'); }
function go(string $url='index.php'): never { header('Location: '.$url); exit; }
function user(): ?array { return $_SESSION['auth'] ?? null; }
function require_login(): void { if (!user()) go('index.php?page=login'); }
function require_admin(): void { require_login(); if ((user()['role'] ?? '') !== 'admin') go('index.php?page=member'); }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function ensure_admin(): void {
    // Upgrade ringan untuk database transaksi versi sebelumnya yang belum memiliki created_at.
    $cols=db()->query("SHOW COLUMNS FROM pemesanan LIKE 'created_at'")->fetchAll();
    if (!$cols) db()->exec('ALTER TABLE pemesanan ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP');
    $q=db()->prepare('SELECT id FROM users WHERE email=? LIMIT 1'); $q->execute([ADMIN_EMAIL]);
    if (!$q->fetch()) {
        $q=db()->prepare('INSERT INTO users(nama,npm,alamat,telepon,email,password,role,status) VALUES(?,?,?,?,?,?,?,?)');
        $q->execute(['Administrator','ADMIN0001','Bake Corner','080000000000',ADMIN_EMAIL,password_hash(ADMIN_PASSWORD,PASSWORD_DEFAULT),'admin','aktif']);
    }
}
function upload_image(string $field, string $folder): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f=$_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload gambar gagal.');
    if ($f['size'] > MAX_IMAGE_SIZE) throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    $name=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
    $dir=__DIR__.'/uploads/'.$folder;
    if (!is_dir($dir)) mkdir($dir,0755,true);
    if (!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Tidak dapat menyimpan gambar.');
    return 'uploads/'.$folder.'/'.$name;
}
function remove_upload(?string $path): void {
    if ($path && str_starts_with($path,'uploads/') && is_file(__DIR__.'/'.$path)) @unlink(__DIR__.'/'.$path);
}
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        throw new RuntimeException('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}
function head(string $title): void {
    $u=user(); $f=$_SESSION['flash']??null; unset($_SESSION['flash']);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Bake Corner</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="topbar"><a class="logo" href="index.php">🎂 Bake Corner</a><nav><a href="index.php">Beranda</a><a href="index.php?page=gallery">Galeri</a><a href="index.php?page=contact">Kontak</a>';
    if ($u) { echo '<a href="index.php?page='.($u['role']==='admin'?'admin':'member').'">'.($u['role']==='admin'?'Admin':'Dashboard').'</a><a href="index.php?page=logout">Keluar</a>'; }
    else echo '<a href="index.php?page=login">Login</a><a class="nav-cta" href="index.php?page=register">Daftar</a>';
    echo '</nav></header><main class="container">';
    if ($f) echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
}
function foot(): void {
    echo '</main><footer>© '.date('Y').' Bake Corner · Custom Your Dream Cake ✨</footer></body></html>';
}
