
<?php

require 'config.php';
require_admin();

$title = 'Tambah Dokumen';
$active = 'add';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $tanggal = $_POST['tanggal'] ?: null;
    $status = trim($_POST['status'] ?? 'Tersimpan');

    if (!$kode || !$nama || !$kategori || empty($_FILES['pdf']['name'])) {

        $err = 'Lengkapi kode, nama, kategori, dan file PDF.';

    } elseif ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {

        $err = 'Upload file gagal. Periksa ukuran file.';

    } elseif (
        strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION)) !== 'pdf'
    ) {

        $err = 'File harus berformat PDF.';

    } else {

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        if ($finfo->file($_FILES['pdf']['tmp_name']) !== 'application/pdf') {

            $err = 'File yang dipilih bukan PDF valid.';

        } else {

            $fname = bin2hex(random_bytes(12)) . '.pdf';

            if (move_uploaded_file(
                $_FILES['pdf']['tmp_name'],
                'uploads/' . $fname
            )) {

                $stmt = $pdo->prepare(
                    'INSERT INTO documents
                    (kode, nama, kategori, tanggal, status, file_pdf)
                    VALUES (?, ?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $kode,
                    $nama,
                    $kategori,
                    $tanggal,
                    $status,
                    $fname
                ]);

                flash('Dokumen berhasil ditambahkan.');

                header('Location: documents.php');
                exit;

            } else {

                $err = 'File gagal disimpan.';

            }
        }
    }
}

$cats = $pdo->query(
    'SELECT DISTINCT kategori FROM documents ORDER BY kategori'
)->fetchAll(PDO::FETCH_COLUMN);

require 'layout.php';

?>

<section class="panel form-panel">

    <div class="panel-head">
        <div>
            <h3>Form Tambah Dokumen</h3>
            <p class="muted">
                Masukkan informasi arsip dan unggah file PDF.
            </p>
        </div>
    </div>

    <?php if ($err): ?>
        <div class="alert error">
            <?= h($err) ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf"
            value="<?= h(csrf()) ?>"
        >

        <div class="form-grid">

            <div>
                <label>Kode Dokumen *</label>
                <input
                    name="kode"
                    placeholder="Contoh: DOC-001"
                    value="<?= h($_POST['kode'] ?? '') ?>"
                    required
                >
            </div>

            <div>
                <label>Nama Dokumen *</label>
                <input
                    name="nama"
                    placeholder="Nama dokumen"
                    value="<?= h($_POST['nama'] ?? '') ?>"
                    required
                >
            </div>

            <div>
                <label>Kategori *</label>
                <input
                    name="kategori"
                    list="category-list"
                    placeholder="Contoh: Standar Mutu"
                    value="<?= h($_POST['kategori'] ?? '') ?>"
                    required
                >

                <datalist id="category-list">
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= h($c) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div>
                <label>Tanggal Dokumen</label>
                <input
                    type="date"
                    name="tanggal"
                    value="<?= h($_POST['tanggal'] ?? '') ?>"
                >
            </div>

            <div>
                <label>Status Dokumen</label>
                <select name="status">
                    <option>Tersimpan</option>
                    <option>Aktif</option>
                    <option>Dalam Pemeriksaan</option>
                    <option>Perlu Pembaruan</option>
                </select>
            </div>

            <div class="upload-area">
                <label>File PDF *</label>
                <input
                    type="file"
                    name="pdf"
                    accept="application/pdf,.pdf"
                    required
                >
                <small>Format PDF, maksimal 10 MB.</small>
            </div>

        </div>

        <div class="form-actions">

            <a href="documents.php" class="btn outline">
                Batal
            </a>

            <button class="btn primary">
                Simpan Dokumen
            </button>

        </div>

    </form>

</section>

<?php require 'footer.php'; ?>
