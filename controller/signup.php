<?php
include __DIR__ . '/../config/db.php'; // aman untuk path di hosting & local

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Cek apakah data dikirim via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid");
}

if (!isset($_POST['username'], $_POST['password'])) {
    die("Form tidak lengkap");
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Validasi input sederhana
if ($username === '' || $password === '') {
    die("Username dan Password wajib diisi");
}       

// Enkripsi password (gunakan password_hash agar aman)
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah username sudah ada
$stmt = $db->prepare("SELECT id FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Username sudah digunakan. <a href='../view/signup.php'>Coba lagi</a>";
    exit;
}
$stmt->close();

// Simpan admin baru
$stmt = $db->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashPassword);

if ($stmt->execute()) {
    echo "Pendaftaran berhasil. <a href='../view/login.php'>Login sekarang</a>";
} else {
    echo "Gagal mendaftar: " . $stmt->error;
}

$stmt->close();
$db->close();
?>
