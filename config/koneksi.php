<?php
$host = 'localhost'; $user = 'root'; $pass = ''; $db = 'db_ecommerce_sekolah';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die('Koneksi database gagal: ' . $conn->connect_error); }
$conn->set_charset('utf8mb4');
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function logged_in() { return isset($_SESSION['user']); }
function is_admin() { return logged_in() && $_SESSION['user']['role'] === 'admin'; }
function require_login() { if (!logged_in()) { header('Location: /ecommerce-sekolah/auth/login.php'); exit; } }
function require_admin() { if (!is_admin()) { header('Location: /ecommerce-sekolah/auth/login.php'); exit; } }
function flash($msg, $type='success') { $_SESSION['flash'] = [$msg,$type]; }
function csrf_field() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function verify_csrf() { if ($_SERVER['REQUEST_METHOD']==='POST' && (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']))) { http_response_code(403); exit('Permintaan tidak valid.'); } }
function header_html($title='E-Commerce Karya Siswa') {
  $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).'</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="/ecommerce-sekolah/assets/css/style.css" rel="stylesheet"></head><body>';
  echo '<nav class="navbar navbar-expand-lg navbar-dark bg-navy"><div class="container"><a class="navbar-brand fw-bold" href="/ecommerce-sekolah/">KARYA<span class="text-warning">KU.</span></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center"><li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/">Beranda</a></li><li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/katalog.php">Produk</a></li>';
  if (logged_in()) {
    if (is_admin()) echo '<li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/admin/dashboard.php">Dashboard Admin</a></li>';
    else echo '<li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/user/dashboard.php">Akun Saya</a></li><li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/user/profil.php">Profil</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/auth/logout.php">Logout</a></li>';
  } else echo '<li class="nav-item"><a class="nav-link" href="/ecommerce-sekolah/auth/login.php">Login</a></li><li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2" href="/ecommerce-sekolah/auth/register.php">Daftar</a></li>';
  echo '</ul></div></div></nav><main class="container py-4">';
  if ($flash) echo '<div class="alert alert-'.e($flash[1]).' alert-dismissible fade show">'.e($flash[0]).'<button class="btn-close" data-bs-dismiss="alert"></button></div>';
}
function footer_html() { echo '</main><footer class="footer mt-5 py-4"><div class="container text-center text-secondary">© '.date('Y').' KaryaKu — E-Commerce Produk Karya Siswa</div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="/ecommerce-sekolah/assets/js/app.js"></script></body></html>'; }
