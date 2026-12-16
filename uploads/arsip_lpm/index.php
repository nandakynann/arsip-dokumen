<?php

require 'config.php';
require_login();

// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Dashboard';
$active = 'dashboard';


// ===============================
// MENGHITUNG TOTAL DOKUMEN
// ===============================

$total = (int)$pdo->query(
    'SELECT COUNT(*) FROM documents'
)->fetchColumn();


// ===============================
// MENGHITUNG TOTAL KATEGORI
// ===============================

$cats = (int)$pdo->query(
    'SELECT COUNT(DISTINCT kategori) FROM documents'
)->fetchColumn();


// ===============================
// MENGHITUNG FILE PDF
// ===============================

$pdfs = (int)$pdo->query(
    'SELECT COUNT(*) FROM documents
     WHERE file_pdf IS NOT NULL'
)->fetchColumn();


// ===============================
// MENGAMBIL DOKUMEN TERBARU
// ===============================

$latest = $pdo->query(
    'SELECT * FROM documents
     ORDER BY created_at DESC
     LIMIT 5'
)->fetchAll();


// Memanggil layout
require 'layout.php';

?>

<!-- ===============================
     UCAPAN SELAMAT DATANG
================================ -->

<h2 class="welcome">
    Selamat datang di Pusat Arsip Dokumen 👋
</h2>

<p class="muted">
    Kelola, simpan, dan temukan dokumen LPM dengan lebih mudah.
</p>


<!-- ===============================
     STATISTIK DASHBOARD
================================ -->

<div class="stats">

    <!-- Total Dokumen -->
    <div class="stat">

        <div class="stat-icon blue">▤</div>

        <span>Total Dokumen</span>

        <strong><?= $total ?></strong>

        <small>Arsip tersimpan</small>

    </div>


    <!-- Total Kategori -->
    <div class="stat">

        <div class="stat-icon violet">▧</div>

        <span>Kategori</span>

        <strong><?= $cats ?></strong>

        <small>Kategori dokumen</small>

    </div>


    <!-- Total File PDF -->
    <div class="stat">

        <div class="stat-icon green">▣</div>

        <span>File PDF</span>

        <strong><?= $pdfs ?></strong>

        <small>File terunggah</small>

    </div>


    <!-- Status Arsip -->
    <div class="stat">

        <div class="stat-icon orange">◷</div>

        <span>Status Arsip</span>

        <strong>Aktif</strong>

        <small>Sistem penyimpanan</small>

    </div>

</div>


<!-- ===============================
     DOKUMEN TERBARU
================================ -->

<section class="panel">

    <div class="panel-head">

        <div>

            <h3>Dokumen Terbaru</h3>

            <p class="muted">
                Dokumen terakhir yang ditambahkan
            </p>

        </div>

        <?php if (is_admin()): ?>

           <a href="add.php"
             class="btn primary"
             style="background-color: #d8ec20; color: white; border-color: #d8ec20;">
    ＋ Tambah Dokumen
</a>
        <?php endif; ?>

    </div>


    <!-- ===============================
         KONDISI JIKA BELUM ADA DOKUMEN
    ================================ -->

    <?php if (!$latest): ?>

        <div class="empty">

            <div class="empty-icon">▤</div>

            <h3>Belum ada dokumen</h3>

            <p>
                Belum ada dokumen yang tersimpan di arsip.
            </p>

            <?php if (is_admin()): ?>

                <a class="btn primary" href="add.php">
                    Tambah dokumen pertama
                </a>

            <?php endif; ?>

        </div>


    <!-- ===============================
         TABEL DOKUMEN TERBARU
    ================================ -->

    <?php else: ?>

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Kode</th>
                        <th>Nama Dokumen</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($latest as $d): ?>

                        <tr>

                            <td>
                                <b><?= h($d['kode']) ?></b>
                            </td>

                            <td>
                                <?= h($d['nama']) ?>
                            </td>

                            <td>
                                <?= h($d['kategori']) ?>
                            </td>

                            <td>
                                <?= h($d['tanggal'] ?: '-') ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= h($d['status']) ?>
                                </span>
                            </td>

                            <td>

                                <a
                                    class="action"
                                    href="view.php?id=<?= (int)$d['id'] ?>"
                                >
                                    Lihat
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>


<!-- ===============================
     FOOTER
================================ -->

<?php require 'footer.php'; ?>
