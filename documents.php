<?php

require 'config.php';
require_login();

// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Data Dokumen';
$active = 'documents';

// ===============================
// PENCARIAN DOKUMEN
// ===============================

$search = trim($_GET['q'] ?? '');

$sql = 'SELECT * FROM documents';
$args = [];

if ($search) {

    $sql .= ' WHERE nama LIKE ? OR kode LIKE ? OR kategori LIKE ?';

    $args = [
        "%$search%",
        "%$search%",
        "%$search%"
    ];
}

// Mengurutkan dokumen berdasarkan tanggal dibuat
$sql .= ' ORDER BY created_at DESC';

// Menjalankan query database
$stmt = $pdo->prepare($sql);
$stmt->execute($args);

$rows = $stmt->fetchAll();

// Memanggil layout
require 'layout.php';

?>

<section class="panel">

    <!-- ===============================
         HEADER HALAMAN
    ================================ -->

    <div class="panel-head">

        <div>
            <h3>Semua Arsip Dokumen</h3>

            <p class="muted">
                Daftar dokumen yang tersimpan di sistem
            </p>
        </div>

        <?php if (is_admin()): ?>
            <a href="add.php"class="btn btn-tambah-dokumen">
                ＋ Tambah Dokumen
            </a>
        <?php endif; ?>

    </div>


    <!-- ===============================
         FORM PENCARIAN
    ================================ -->

    <form class="searchbar" method="get">

        <input
            name="q"
            value="<?= h($search) ?>"
            placeholder="Cari nama, kode, atau kategori dokumen..."
        >

        <button class="btn outline">
            Cari
        </button>

        <?php if ($search): ?>
            <a class="btn ghost" href="documents.php">
                Reset
            </a>
        <?php endif; ?>

    </form>


    <!-- ===============================
         DAFTAR DOKUMEN
    ================================ -->

    <?php if (!$rows): ?>

        <div class="empty">

            <h3>Dokumen tidak ditemukan</h3>

            <p>
                Coba kata pencarian lain atau tambahkan dokumen.
            </p>

        </div>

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

                    <?php foreach ($rows as $d): ?>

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

                            <td class="actions">

                                <a
                                    class="action"
                                    href="view.php?id=<?= $d['id'] ?>"
                                >
                                    Detail
                                </a>

                                <?php if (is_admin()): ?>

                                    <a
                                        class="action"
                                        href="edit.php?id=<?= $d['id'] ?>"
                                    >
                                        Edit
                                    </a>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>


    <!-- ===============================
         JUMLAH DOKUMEN
    ================================ -->

    <div class="table-foot">
        Menampilkan <?= count($rows) ?> dokumen
    </div>

</section>

<?php require 'footer.php'; ?>
