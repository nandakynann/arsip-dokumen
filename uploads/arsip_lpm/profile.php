<?php

require 'config.php';
require_login();

// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Profil Admin';
$active = 'profile';
$err = '';


// ===============================
// PROSES PERUBAHAN PROFIL
// ===============================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    // Mengambil data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';


    // ===============================
    // VALIDASI NAMA
    // ===============================

    if (!$nama) {

        $err = 'Nama wajib diisi.';

    } else {

        // Memperbarui nama lengkap
        $pdo->prepare(
            'UPDATE users SET nama_lengkap = ? WHERE id = ?'
        )->execute([
            $nama,
            $_SESSION['admin_id']
        ]);

        // Memperbarui session nama
        $_SESSION['nama'] = $nama;


        // ===============================
        // MENGGANTI PASSWORD
        // ===============================

        if ($password !== '') {

            if (strlen($password) < 6) {

                $err = 'Password minimal 6 karakter.';

            } else {

                // Mengenkripsi password baru
                $pdo->prepare(
                    'UPDATE users SET password = ? WHERE id = ?'
                )->execute([
                    password_hash($password, PASSWORD_DEFAULT),
                    $_SESSION['admin_id']
                ]);

            }
        }


        // ===============================
        // NOTIFIKASI BERHASIL
        // ===============================

        if (!$err) {

            flash('Profil berhasil diperbarui.');

            header('Location: profile.php');
            exit;

        }
    }
}


// ===============================
// MENGAMBIL DATA ADMIN
// ===============================

$u = $pdo->prepare(
    'SELECT username, nama_lengkap
     FROM users
     WHERE id = ?'
);

$u->execute([
    $_SESSION['admin_id']
]);

$admin = $u->fetch();


// Memanggil layout
require 'layout.php';

?>

<section class="panel form-panel">

    <!-- ===============================
         HEADER HALAMAN
    ================================ -->

    <div class="panel-head">

        <div>

            <h3>Pengaturan Profil</h3>

            <p class="muted">
                Perbarui nama admin atau kata sandi
            </p>

        </div>

    </div>


    <!-- ===============================
         PESAN KESALAHAN
    ================================ -->

    <?php if ($err): ?>

        <div class="alert error">
            <?= h($err) ?>
        </div>

    <?php endif; ?>


    <!-- ===============================
         FORM PENGATURAN PROFIL
    ================================ -->

    <form method="post">

        <!-- Token Keamanan -->
        <input
            type="hidden"
            name="csrf"
            value="<?= h(csrf()) ?>"
        >


        <div class="form-grid">

            <!-- Nama Lengkap -->
            <div>

                <label>
                    Nama Lengkap
                </label>

                <input
                    name="nama"
                    value="<?= h($admin['nama_lengkap']) ?>"
                    required
                >

            </div>


            <!-- Username -->
            <div>

                <label>
                    Username
                </label>

                <input
                    value="<?= h($admin['username']) ?>"
                    disabled
                >

            </div>


            <!-- Password Baru -->
            <div>

                <label>
                    Password Baru (kosongkan jika tidak diganti)
                </label>

                <input
                    type="password"
                    name="password"
                    minlength="6"
                    placeholder="Minimal 6 karakter"
                >

            </div>

        </div>


        <!-- ===============================
             TOMBOL SIMPAN
        ================================ -->

        <div class="form-actions">

            <button class="btn primary">
                Simpan Profil
            </button>

        </div>

    </form>

</section>


<?php require 'footer.php'; ?>
