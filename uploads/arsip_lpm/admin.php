<?php
require_once 'config.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$nama = 'Administrator';
$role = 'admin';

$cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$cek->execute([$username]);

if ($cek->fetch()) {
    echo "Username admin sudah tersedia.";
} else {
    $stmt = $pdo->prepare("
        INSERT INTO users
        (username, password, nama_lengkap, role)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $username,
        $password,
        $nama,
        $role
    ]);

    echo "Berhasil! Akun admin sudah dibuat.";
}
?>
