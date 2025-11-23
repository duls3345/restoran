<?php
// logout.php
include 'koneksi.php'; 

// Hancurkan semua data sesi
$_SESSION = array();

// Hancurkan sesi
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login.php?status=AndaDiTendang");
exit;
?>