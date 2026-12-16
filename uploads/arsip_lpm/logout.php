<?php

require 'config.php';

// ===============================
// PROSES LOGOUT
// ===============================

// Menghapus seluruh data session
session_destroy();

// Mengarahkan pengguna ke halaman login
header('Location: login.php');
exit;

?>
