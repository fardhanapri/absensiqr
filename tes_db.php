<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";  // ubah sesuai host database dari cPanel
$user = "absendb";
$pass = "3iNpFMK7sc6sKncf";
$dbname = "absenadtdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "✅ Koneksi berhasil!";
}
?>
