<?php

require 'config.php';
require_admin();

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
    header('Location: documents.php');
    exit;
}


// ===============================
// PENGATURAN HALAMAN
// ===============================

$title = 'Edit Dokumen';
$active = 'documents';
$err = '';


// ===============================
// PROSES EDIT DOKUMEN
// ===============================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    // Mengambil data dari formulir
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');

    $tanggal = $_POST['tanggal'] ?: null;

    $status = trim($_POST['status'] ?? 'Tersimpan');

    // Mempertahankan file PDF sebelumnya
    $file = $d['file_pdf'];


    // ===============================
    // PROSES UPLOAD PDF BARU
    // ===============================

    if (!empty($_FILES['pdf']['name'])) {

        if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {

            $err = 'Upload PDF gagal.';

        } elseif (
            strtolower(
                pathinfo(
                    $_FILES['pdf']['name'],
                    PATHINFO_EXTENSION
                )
            ) !== 'pdf'
        ) {

            $err = 'File harus PDF.';

        } else {

            // Memeriksa tipe MIME file
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            if (
                $finfo->file($_FILES['pdf']['tmp_name'])
                !== 'application/pdf'
            ) {

                $err = 'File tidak valid.';

            } else {

                // Membuat nama file baru
                $new = bin2hex(random_bytes(12)) . '.pdf';

                // Menyimpan file ke folder uploads
                if (
                    move_uploaded_file(
                        $_FILES['pdf']['tmp_name'],
                        'uploads/' . $new
                    )
                ) {

                    $file = $new;

                } else {

                    $err = 'Gagal menyimpan file.';

                }
            }
        }
    }


    // ===============================
    // VALIDASI DATA WAJIB
    // ===============================

    if (
        !$err &&
        (!$kode || !$nama || !$kategori)
    ) {

        $err = 'Kode, nama, dan kategori wajib diisi.';

    }


    // ===============================
    // MENYIMPAN PERUBAHAN
    // ===============================

    if (!$err) {

        $u = $pdo->prepare(
            'UPDATE documents
             SET kode = ?,
                 nama = ?,
                 kategori = ?,
                 tanggal = ?,
                 status = ?,
                 file_pdf = ?
             WHERE id = ?'
        );

        $u->execute([
            $kode,
            $nama,
            $kategori,
            $tanggal,
            $status,
            $file,
            $id
        ]);


        // Menghapus file PDF lama jika diganti
        if (
            $file !== $d['file_pdf'] &&
            is_file('uploads/' . $d['file_pdf'])
        ) {

            unlink('uploads/' . $d['file_pdf']);

        }


        // Menampilkan notifikasi berhasil
        flash('Dokumen berhasil diperbarui.');

        // Kembali ke halaman detail
        header('Location: view.php?id=' . $id);
        exit;

    }
}


// Memanggil layout
require 'layout.php';

?>

<section class="panel form-panel">

    <!-- ===============================
         HEADER HALAMAN
    ================================ -->

    <div class="panel-head">

        <div>
            <h3>Edit Dokumen</h3>

            <p class="muted">
                Perbarui data arsip dokumen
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
         FORM EDIT DOKUMEN
    ================================ -->

    <form method="post" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf"
            value="<?= h(csrf()) ?>"
        >


        <div class="form-grid">

            <!-- Kode Dokumen -->
            <div>

                <label>Kode Dokumen *</label>

                <input
                    name="kode"
                    value="<?= h($_POST['kode'] ?? $d['kode']) ?>"
                    required
                >

            </div>


            <!-- Nama Dokumen -->
            <div>

                <label>Nama Dokumen *</label>

                <input
                    name="nama"
                    value="<?= h($_POST['nama'] ?? $d['nama']) ?>"
                    required
                >

            </div>


            <!-- Kategori -->
            <div>

                <label>Kategori *</label>

                <input
                    name="kategori"
                    value="<?= h($_POST['kategori'] ?? $d['kategori']) ?>"
                    required
                >

            </div>


            <!-- Tanggal Dokumen -->
            <div>

                <label>Tanggal Dokumen</label>

                <input
                    type="date"
                    name="tanggal"
                    value="<?= h($_POST['tanggal'] ?? $d['tanggal']) ?>"
                >

            </div>


            <!-- Status Dokumen -->
            <div>

                <label>Status</label>

                <select name="status">

                    <?php foreach (
                        [
                            'Tersimpan',
                            'Aktif',
                            'Dalam Pemeriksaan',
                            'Perlu Pembaruan'
                        ] as $s
                    ): ?>

                        <option
                            <?= ($d['status'] === $s) ? 'selected' : '' ?>
                        >
                            <?= h($s) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Upload PDF -->
            <div class="upload-area">

                <label>Ganti PDF (opsional)</label>

                <input
                    type="file"
                    name="pdf"
                    accept="application/pdf,.pdf"
                >

                <small>
                    File saat ini: <?= h($d['file_pdf']) ?>
                </small>

            </div>

        </div>


        <!-- ===============================
             TOMBOL FORM
        ================================ -->

        <div class="form-actions">

            <a
                href="view.php?id=<?= $id ?>"
                class="btn outline"
            >
                Batal
            </a>

            <button class="btn primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</section>

<?php require 'footer.php'; ?>
