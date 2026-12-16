<?php
$active = $active ?? 'dashboard';
$flash = get_flash();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= h($title ?? 'Pusat Arsip LPM') ?></title>

    <link rel="stylesheet" href="assets/style.css?v=2">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

    
<div class="brand">
    <img src="assets/img/logo-iaima.png.png"
         alt="Logo IAIMA Jambi"
         class="logo-kampus">

    <div>
        <strong>ARSIP LPM</strong>
        <small>IAIMA JAMBI</small>
    </div>
</div>

</div>

        <div class="nav-label">MENU UTAMA</div>

        <a class="nav <?= $active === 'dashboard' ? 'active' : '' ?>"
           href="index.php">
            ▦ &nbsp; Dashboard
        </a>

        <a class="nav <?= $active === 'documents' ? 'active' : '' ?>"
           href="documents.php">
            ▤ &nbsp; Data Dokumen
        </a>

        <?php if (is_admin()): ?>
            <a class="nav <?= $active === 'add' ? 'active' : '' ?>"
               href="add.php">
                ＋ &nbsp; Tambah Dokumen
            </a>
        <?php endif; ?>

        <a class="nav <?= $active === 'categories' ? 'active' : '' ?>"
           href="categories.php">
            ▧ &nbsp; Kategori Dokumen
        </a>

        <?php if (is_admin()): ?>
            <a class="nav <?= $active === 'users' ? 'active' : '' ?>"
               href="users.php">
                ♙ &nbsp; Manajemen Pengguna
            </a>
        <?php endif; ?>

        <!-- Menu bagian bawah -->
        <div class="sidebar-bottom">

            <a class="nav <?= $active === 'profile' ? 'active' : '' ?>"
               href="profile.php">
                ◉ &nbsp; Profil Admin
            </a>

            <a class="nav" href="logout.php">
                ↪ &nbsp; Keluar
            </a>

        </div>

    </aside>

    <!-- Konten utama -->
    <main class="main">

        <!-- Header -->
        <header class="topbar">

            <div>
                <span class="top-title">
                    <?= h($title ?? 'Dashboard') ?>
                </span>

                <div class="crumb">
                    Pusat Arsip Dokumen / <?= h($title ?? 'Dashboard') ?>
                </div>
            </div>

            <!-- Informasi pengguna -->
            <div class="user-pill">

                <div class="avatar">
                    <img
                     src="assets/img/profil-admin.jpg"
                     alt="Foto Profil"
                     class="profile-avatar">
                </div>

                <div>
                    <b><?= h($_SESSION['nama'] ?? 'Admin') ?></b>

                    <small>
                        <?= is_admin() ? 'Administrator' : 'Pengguna' ?>
                    </small>
                </div>

            </div>

        </header>

        <!-- Pesan notifikasi -->
        <?php if ($flash): ?>
            <div class="alert <?= h($flash['type']) ?>">
                <?= h($flash['msg']) ?>
            </div>
        <?php endif; ?>

        <!-- Isi halaman -->
        <div class="content">
