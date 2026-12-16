<?php

require 'config.php';
require_admin();

// ===============================
// MEMERIKSA METODE REQUEST
// ===============================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: documents.php');
    exit;
}

// ===============================
// MEMERIKSA KEAMANAN CSRF
// ===============================

check_csrf();

// ===============================
// MENGAMBIL ID DOKUMEN
// ===============================

$id = (int)($_POST['id'] ?? 0);

// ===============================
// MENGAMBIL NAMA FILE PDF
// ===============================

$s = $pdo->prepare(
    'SELECT file_pdf FROM documents WHERE id = ?'
);

$s->execute([$id]);

$d = $s->fetch();

// ===============================
// MENGHAPUS DATA DOKUMEN
// ===============================

if ($d) {

    $del = $pdo->prepare(
        'DELETE FROM documents WHERE id = ?'
    );

    $del->execute([$id]);

    // Menghapus file PDF dari folder uploads
    if (is_file('uploads/' . $d['file_pdf'])) {
        unlink('uploads/' . $d['file_pdf']);
    }

    // Menampilkan pesan berhasil
    flash('Dokumen berhasil dihapus.');
}

// ===============================
// KEMBALI KE HALAMAN DOKUMEN
// ===============================

header('Location: documents.php');
exit;

?>
