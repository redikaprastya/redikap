
<?php
require_once __DIR__ . '/config/koneksi.php';

if (PHP_SAPI !== 'cli') {
    exit("Akses hanya melalui terminal.");
}

$email = readline("Email admin: ");
$password = readline("Password baru: ");
$konfirmasi = readline("Konfirmasi password: ");

if (strlen($password) < 8) {
    exit("Password minimal 8 karakter.\n");
}

if ($password !== $konfirmasi) {
    exit("Password tidak cocok.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = mysqli_prepare(
    $conn,
    "UPDATE users SET password = ? WHERE email = ? AND role = 'admin'"
);

mysqli_stmt_bind_param($query, "ss", $hash, $email);
mysqli_stmt_execute($query);

if (mysqli_stmt_affected_rows($query) > 0) {
    echo "Password admin berhasil direset!\n";
} else {
    echo "Admin tidak ditemukan atau password tidak berubah.\n";
}

mysqli_stmt_close($query);
?>
