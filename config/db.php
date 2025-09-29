<?php
// Deteksi apakah berjalan di localhost (Laragon/XAMPP) atau di hosting
if ($_SERVER['HTTP_HOST'] === 'localhost') {
    // Koneksi untuk Local (Laragon/XAMPP)
    $host     = "localhost";
    $user     = "root";
    $pass     = "";
    $dbname   = "absensi_pkl";
} else {
    // Koneksi untuk Hosting
    $host     = "localhost"; // di cPanel biasanya tetap localhost
    $user     = "absendb";      // ganti dengan user database hosting
    $pass     = "3iNpFMK7sc6sKncf";          // ganti dengan password database hosting
    $dbname   = "absenadtdb";// ganti dengan nama database hosting
}

// Buat koneksi
$db = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($db->connect_error) {
    die("Koneksi database gagal: " . $db->connect_error);
}
?>
