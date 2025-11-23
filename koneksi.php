<?php
// Ganti nilai host, user, pass, dan dbname sesuai konfigurasi Laragon Anda
$host = 'localhost'; 
$user = 'root'; // Biasanya 'root' di Laragon
$pass = '';     // Biasanya kosong di Laragon
$dbname = 'db_restoran'; // PASTIKAN nama ini benar

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// Cek koneksi
if (!$koneksi) {
    // Jika gagal, tampilkan pesan error detail
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
}
?>