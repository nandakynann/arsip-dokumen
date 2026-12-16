
<?php

require 'config.php';
require_admin();

// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Manajemen Pengguna';
$active = 'users';
$error = '';


// ===============================
// PROSES FORM PENGGUNA
// ===============================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $action = $_POST['action'] ?? '';


    // ===============================
    // TAMBAH PENGGUNA
    // ===============================

    if ($action === 'add') {

        $nama = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $role = ($_POST['role'] ?? 'pengguna') === 'admin'
            ? 'admin'
            : 'pengguna';


        // Validasi data
        if ($nama === '' || $username === '' || $password === '') {

            $error = 'Nama, username, dan password wajib diisi.';

        } elseif (
            !preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)
        ) {

            $error = 'Username harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';

        } elseif (strlen($password) < 6) {

            $error = 'Password minimal 6 karakter.';

        } else {

            try {

                $stmt = $pdo->prepare(
                    'INSERT INTO users
                    (username, password, nama_lengkap, role)
                    VALUES (?, ?, ?, ?)'
                );

                $stmt->execute([
                    $username,
                    password_hash($password, PASSWORD_DEFAULT),
                    $nama,
                    $role
                ]);

                flash('Akun pengguna berhasil ditambahkan.');

                header('Location: users.php');
                exit;

            } catch (PDOException $e) {

                $error = 'Username sudah digunakan. Silakan pilih username lain.';

            }
        }


    // ===============================
    // EDIT PENGGUNA
    // ===============================

    } elseif ($action === 'edit') {

        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $role = ($_POST['role'] ?? 'pengguna') === 'admin'
            ? 'admin'
            : 'pengguna';


        // Validasi data
        if (!$id || $nama === '' || $username === '') {

            $error = 'Nama dan username wajib diisi.';

        } elseif (
            !preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)
        ) {

            $error = 'Format username tidak valid (minimal 3 karakter).';

        } elseif ($password !== '' && strlen($password) < 6) {

            $error = 'Password baru minimal 6 karakter.';

        } elseif (
            $id === (int)$_SESSION['admin_id'] &&
            $role !== 'admin'
        ) {

            $error = 'Akun admin yang sedang digunakan tidak dapat diubah menjadi Pengguna.';

        } else {

            // Memeriksa akun pengguna
            $check = $pdo->prepare(
                'SELECT id, role FROM users WHERE id = ?'
            );

            $check->execute([$id]);

            $old = $check->fetch();


            if (!$old) {

                $error = 'Akun tidak ditemukan.';

            } else {

                // Menghitung jumlah Admin
                $adminCount = (int)$pdo->query(
                    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
                )->fetchColumn();


                // Melindungi Admin terakhir
                if (
                    $old['role'] === 'admin' &&
                    $role !== 'admin' &&
                    $adminCount <= 1
                ) {

                    $error = 'Tidak bisa mengubah admin terakhir menjadi Pengguna.';

                } else {

                    try {

                        // Jika password diubah
                        if ($password !== '') {

                            $stmt = $pdo->prepare(
                                'UPDATE users
                                 SET username = ?,
                                     nama_lengkap = ?,
                                     role = ?,
                                     password = ?
                                 WHERE id = ?'
                            );

                            $stmt->execute([
                                $username,
                                $nama,
                                $role,
                                password_hash($password, PASSWORD_DEFAULT),
                                $id
                            ]);

                        } else {

                            // Jika password tidak diubah
                            $stmt = $pdo->prepare(
                                'UPDATE users
                                 SET username = ?,
                                     nama_lengkap = ?,
                                     role = ?
                                 WHERE id = ?'
                            );

                            $stmt->execute([
                                $username,
                                $nama,
                                $role,
                                $id
                            ]);

                        }


                        // Memperbarui session Admin
                        if ($id === (int)$_SESSION['admin_id']) {

                            $_SESSION['nama'] = $nama;
                            $_SESSION['role'] = $role;

                        }


                        flash('Data pengguna berhasil diperbarui.');

                        header('Location: users.php');
                        exit;

                    } catch (PDOException $e) {

                        $error = 'Username sudah digunakan oleh akun lain.';

                    }
                }
            }
        }


    // ===============================
    // HAPUS PENGGUNA
    // ===============================

    } elseif ($action === 'delete') {

        $id = (int)($_POST['id'] ?? 0);


        // Tidak boleh menghapus akun sendiri
        if ($id === (int)$_SESSION['admin_id']) {

            $error = 'Akun yang sedang digunakan tidak bisa dihapus.';

        } else {

            // Memeriksa role akun
            $stmt = $pdo->prepare(
                'SELECT role FROM users WHERE id = ?'
            );

            $stmt->execute([$id]);

            $target = $stmt->fetch();


            // Melindungi Admin terakhir
            if ($target && $target['role'] === 'admin') {

                $adminCount = (int)$pdo->query(
                    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
                )->fetchColumn();

                if ($adminCount <= 1) {

                    $error = 'Admin terakhir tidak bisa dihapus.';

                }
            }


            // Menghapus akun jika tidak ada kesalahan
            if (!$error) {

                $del = $pdo->prepare(
                    'DELETE FROM users WHERE id = ?'
                );

                $del->execute([$id]);

                flash('Akun pengguna berhasil dihapus.');

                header('Location: users.php');
                exit;

            }
        }
    }
}


// ===============================
// MENGAMBIL DATA UNTUK EDIT
// ===============================

$editUser = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare(
        'SELECT id, username, nama_lengkap, role
         FROM users
         WHERE id = ?'
    );

    $stmt->execute([
        (int)$_GET['edit']
    ]);

    $editUser = $stmt->fetch();

}


// ===============================
// MENGAMBIL DAFTAR PENGGUNA
// ===============================

$users = $pdo->query(
    'SELECT id, username, nama_lengkap, role
     FROM users
     ORDER BY id ASC'
)->fetchAll();


// Memanggil layout
require 'layout.php';

?>


<!-- ===============================
     FORM TAMBAH DAN EDIT PENGGUNA
================================ -->

<section class="panel form-panel">

    <div class="panel-head">

        <div>

            <h3>
                <?= $editUser
                    ? 'Edit Akun Pengguna'
                    : 'Tambah Akun Pengguna' ?>
            </h3>

            <p class="muted">
                Buat akun baru dan tentukan hak aksesnya.
            </p>

        </div>


        <?php if ($editUser): ?>

            <a class="btn outline" href="users.php">
                Batal Edit
            </a>

        <?php endif; ?>

    </div>


    <!-- Pesan Kesalahan -->
    <?php if ($error): ?>

        <div class="alert error">
            <?= h($error) ?>
        </div>

    <?php endif; ?>


    <!-- ===============================
         FORM PENGGUNA
    ================================ -->

    <form method="post" autocomplete="off">

        <input
            type="hidden"
            name="csrf"
            value="<?= h(csrf()) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="<?= $editUser ? 'edit' : 'add' ?>"
        >


        <?php if ($editUser): ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int)$editUser['id'] ?>"
            >

        <?php endif; ?>


        <div class="form-grid">


            <!-- Nama Lengkap -->
            <div>

                <label>Nama Lengkap *</label>

                <input
                    name="nama_lengkap"
                    value="<?= h($editUser['nama_lengkap'] ?? '') ?>"
                    placeholder="Masukkan nama lengkap"
                    required
                >

            </div>


            <!-- Username -->
            <div>

                <label>Username *</label>

                <input
                    name="username"
                    value="<?= h($editUser['username'] ?? '') ?>"
                    placeholder="Minimal 3 karakter"
                    required
                >

            </div>


            <!-- Password -->
            <div>

                <label>
                    <?= $editUser
                        ? 'Password Baru (opsional)'
                        : 'Password *' ?>
                </label>

                <input
                    type="password"
                    name="password"
                    minlength="6"
                    <?= $editUser ? '' : 'required' ?>
                    placeholder="<?= $editUser
                        ? 'Kosongkan jika tidak diganti'
                        : 'Minimal 6 karakter' ?>"
                >

            </div>


            <!-- Hak Akses -->
            <div>

                <label>Hak Akses *</label>

                <select name="role">

                    <option
                        value="pengguna"
                        <?= (($editUser['role'] ?? 'pengguna') === 'pengguna')
                            ? 'selected'
                            : '' ?>
                    >
                        Pengguna
                    </option>

                    <option
                        value="admin"
                        <?= (($editUser['role'] ?? '') === 'admin')
                            ? 'selected'
                            : '' ?>
                    >
                        Admin
                    </option>

                </select>

            </div>

        </div>


        <!-- Tombol Simpan -->
        <div class="form-actions">

            <button class="btn primary">

                <?= $editUser
                    ? 'Simpan Perubahan'
                    : '＋ Tambahkan Pengguna' ?>

            </button>

        </div>

    </form>

</section>


<!-- ===============================
     DAFTAR PENGGUNA
================================ -->

<section class="panel">

    <div class="panel-head">

        <div>

            <h3>Daftar Pengguna</h3>

            <p class="muted">
                Total <?= count($users) ?> akun terdaftar
            </p>

        </div>

    </div>


    <!-- ===============================
         TABEL PENGGUNA
    ================================ -->

    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Hak Akses</th>
                    <th>Aksi</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach ($users as $u): ?>

                    <tr>

                        <!-- Nama Lengkap -->
                        <td>
                            <b><?= h($u['nama_lengkap']) ?></b>
                        </td>


                        <!-- Username -->
                        <td>
                            <?= h($u['username']) ?>
                        </td>


                        <!-- Hak Akses -->
                        <td>

                            <span class="badge <?= $u['role'] === 'admin'
                                ? 'role-admin'
                                : 'role-user' ?>">

                                <?= $u['role'] === 'admin'
                                    ? 'Admin'
                                    : 'Pengguna' ?>

                            </span>

                        </td>


                        <!-- Tombol Aksi -->
                        <td class="actions">

                            <a
                                class="action"
                                href="users.php?edit=<?= (int)$u['id'] ?>"
                            >
                                Edit
                            </a>


                            <?php if (
                                (int)$u['id'] !== (int)$_SESSION['admin_id']
                            ): ?>

                                <form
                                    method="post"
                                    action="users.php"
                                    class="inline-form"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= h(csrf()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="delete"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$u['id'] ?>"
                                    >

                                    <button
                                        class="action action-button"
                                        type="submit"
                                    >
                                        Hapus
                                    </button>

                                </form>


                            <?php else: ?>

                                <span class="muted">
                                    Akun aktif
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>


<?php require 'footer.php'; ?>
