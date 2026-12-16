<?php

// ===============================
// KONFIGURASI DATABASE
// ===============================

$host = 'localhost';
$user = 'root';
$pass = '';

try {

    // ===============================
    // KONEKSI KE MYSQL
    // ===============================

    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );


    // ===============================
    // MEMBUAT DATABASE
    // ===============================

    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS arsip_lpm
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );

    // Memilih database
    $pdo->exec("USE arsip_lpm");


    // ===============================
    // MEMBUAT TABEL USERS
    // ===============================

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (

            id INT AUTO_INCREMENT PRIMARY KEY,

            username VARCHAR(50) UNIQUE NOT NULL,

            password VARCHAR(255) NOT NULL,

            nama_lengkap VARCHAR(100)
            NOT NULL DEFAULT 'Administrator',

            role VARCHAR(20)
            NOT NULL DEFAULT 'pengguna'

        )"
    );


    // ===============================
    // UPGRADE DATABASE LAMA
    // ===============================

    // Memeriksa kolom pada tabel users
    $columns = $pdo->query(
        "SHOW COLUMNS FROM users"
    )->fetchAll(PDO::FETCH_COLUMN);

    // Menambahkan kolom role jika belum tersedia
    if (!in_array('role', $columns, true)) {

        $pdo->exec(
            "ALTER TABLE users
             ADD role VARCHAR(20) NOT NULL DEFAULT 'admin'"
        );

    }


    // ===============================
    // MEMBUAT TABEL DOCUMENTS
    // ===============================

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS documents (

            id INT AUTO_INCREMENT PRIMARY KEY,

            kode VARCHAR(50) NOT NULL,

            nama VARCHAR(150) NOT NULL,

            kategori VARCHAR(100) NOT NULL,

            tanggal DATE NULL,

            status VARCHAR(50)
            NOT NULL DEFAULT 'Tersimpan',

            file_pdf VARCHAR(255) NOT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )"
    );


    // ===============================
    // MEMBUAT AKUN ADMIN AWAL
    // ===============================

    $q = $pdo->query(
        'SELECT COUNT(*) FROM users'
    );

    // Membuat akun jika belum ada pengguna
    if (!(int)$q->fetchColumn()) {

        $stmt = $pdo->prepare(
            'INSERT INTO users
            (username, password, nama_lengkap, role)
            VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            'admin',
            password_hash('admin123', PASSWORD_DEFAULT),
            'Administrator LPM',
            'admin'
        ]);

    }


    // ===============================
    // TAMPILAN SETUP BERHASIL
    // ===============================

    echo '

    <!doctype html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <title>Setup Berhasil</title>
    </head>

    <body style="
        font-family: Arial;
        background: #eef3f7;
        padding: 40px;
    ">

        <div style="
            max-width: 650px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            margin: auto;
        ">

            <h1>Setup berhasil!</h1>

            <p>
                Database dan fitur hak akses pengguna
                sudah siap. Data lama tidak dihapus.
            </p>

            <p>
                <b>Jika ini instalasi baru:</b>
                <br>
                Username: admin
                <br>
                Password: admin123
            </p>

            <p>
                <a href="login.php">
                    Masuk ke aplikasi
                </a>
            </p>

            <p style="color: #b33">
                Hapus file setup.php setelah selesai
                untuk keamanan.
            </p>

        </div>

    </body>
    </html>

    ';


} catch (Exception $e) {

    // ===============================
    // PESAN JIKA SETUP GAGAL
    // ===============================

    echo 'Setup gagal: ' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        );

}

?>
