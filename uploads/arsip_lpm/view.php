<?php

require 'config.php';
require_login();

// ===============================
// MENGAMBIL DATA DOKUMEN
// ===============================

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT * FROM documents WHERE id = ?'
);

$stmt->execute([$id]);

$d = $stmt->fetch();


// Jika dokumen tidak ditemukan
if (!$d) {

    flash('Dokumen tidak ditemukan.', 'error');

    header('Location: documents.php');
    exit;

}


// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Detail Dokumen';
$active = 'documents';


// Memanggil layout
require 'layout.php';

?>


<!-- ===============================
     DETAIL ARSIP DOKUMEN
================================ -->

<section class="panel form-panel">

    <!-- Header Halaman -->
    <div class="panel-head">

        <div>

            <h3>Detail Arsip</h3>

            <p class="muted">
                Informasi lengkap dokumen tersimpan
            </p>

        </div>

        <a href="documents.php" class="btn outline">
            ← Kembali
        </a>

    </div>


    <!-- ===============================
         INFORMASI DOKUMEN
    ================================ -->

    <div class="detail-grid">


        <!-- Kode Dokumen -->
        <div>

            <label>Kode Dokumen</label>

            <strong>
                <?= h($d['kode']) ?>
            </strong>

        </div>


        <!-- Nama Dokumen -->
        <div>

            <label>Nama Dokumen</label>

            <strong>
                <?= h($d['nama']) ?>
            </strong>

        </div>


        <!-- Kategori -->
        <div>

            <label>Kategori</label>

            <strong>
                <?= h($d['kategori']) ?>
            </strong>

        </div>


        <!-- Tanggal Dokumen -->
        <div>

            <label>Tanggal Dokumen</label>

            <strong>
                <?= h($d['tanggal'] ?: '-') ?>
            </strong>

        </div>


        <!-- Status Dokumen -->
        <div>

            <label>Status</label>

            <span class="badge">
                <?= h($d['status']) ?>
            </span>

        </div>


        <!-- File PDF -->
        <div>

            <label>File</label>

            <strong>
                <?= h($d['file_pdf']) ?>
            </strong>

        </div>

    </div>


    <!-- ===============================
         TOMBOL AKSI DOKUMEN
    ================================ -->

    <div class="form-actions">


        <!-- Membuka File PDF -->
        <a
            class="btn primary"
            target="_blank"
            href="uploads/<?= rawurlencode($d['file_pdf']) ?>"
        >
            ▣ Buka PDF
        </a>


        <?php if (is_admin()): ?>


            <!-- Edit Dokumen -->
            <a
                class="btn outline"
                href="edit.php?id=<?= $d['id'] ?>"
            >
                Edit Dokumen
            </a>


            <!-- Hapus Dokumen -->
            <form
                method="post"
                action="delete.php"
                onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= h(csrf()) ?>"
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?= $d['id'] ?>"
                >

                <button class="btn danger">
                    Hapus
                </button>

            </form>


        <?php endif; ?>

    </div>

</section>


<?php require 'footer.php'; ?>
