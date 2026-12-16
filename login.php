
<?php

require_once 'config.php';

// ===============================
// MEMERIKSA STATUS LOGIN
// ===============================

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// ===============================
// PROSES LOGIN
// ===============================

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $username = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    // Mencari akun berdasarkan username
    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username = ? LIMIT 1"
    );

    $stmt->execute([$username]);

    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    // ===============================
    // VALIDASI PASSWORD
    // ===============================

    $passwordValid = false;

    if ($u) {

        // Memeriksa password yang sudah di-hash
        $passwordValid = password_verify(
            $passwordInput,
            $u['password']
        );

        // Memeriksa password lama yang masih berupa teks biasa
        if (
            !$passwordValid &&
            hash_equals(
                (string) $u['password'],
                (string) $passwordInput
            )
        ) {

            $passwordValid = true;

            // Otomatis mengubah password menjadi hash
            $passwordHash = password_hash(
                $passwordInput,
                PASSWORD_DEFAULT
            );

            $update = $pdo->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->execute([
                $passwordHash,
                $u['id']
            ]);
        }
    }

    // ===============================
    // LOGIN BERHASIL
    // ===============================

    if ($passwordValid) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $u['id'];
        $_SESSION['nama'] = $u['nama_lengkap'];
        $_SESSION['role'] = $u['role'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Username atau password tidak sesuai.';

    }
}

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Pusat Arsip LPM</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body class="login-body">

    <div class="login-card">

        <!-- LOGO -->
        <div class="login-logo">

            <img
                src="assets/img/logo-iaima.png.png"
                alt="Logo IAIMA Jambi"
                class="logo-kampus"
            >

        </div>

        <!-- JUDUL -->
        <h1>Pusat Arsip Dokumen</h1>

        <p class="muted">
            Lembaga Penjaminan Mutu · IAIMA Jambi
        </p>

        <!-- PESAN ERROR -->
        <?php if ($error): ?>

            <div class="alert error">
                <?= h($error) ?>
            </div>

        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form method="post">

            <input
                type="hidden"
                name="csrf"
                value="<?= h(csrf()) ?>"
            >

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
                autofocus
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit" class="btn primary full">
                Masuk Aplikasi
            </button>

        </form>

        <!-- KETERANGAN -->
        <div class="login-note">
            Portal pengelolaan arsip digital
        </div>

    </div>

</body>
</html>
