<?php
include '../config/db.php';
session_start();

// Cek login
if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    header("Location: ../login.php");
    exit;
}

$is_admin = isset($_SESSION['admin']);

// Ambil ID shift yang akan dihapus
$id = $_GET['id'] ?? 0;

// Ambil data shift untuk validasi
$query = $db->query("SELECT * FROM shift WHERE id = $id");
if ($query->num_rows == 0) {
    header("Location: ../siswa_shift.php");
    exit;
}

$shift = $query->fetch_assoc();

// Validasi: Siswa hanya bisa menghapus shift miliknya sendiri
if (!$is_admin && $shift['nis'] != $_SESSION['siswa']['nis']) {
    header("Location: ../siswa_shift.php");
    exit;
}

// Hapus shift
$db->query("DELETE FROM shift WHERE id = $id");

// Redirect dengan pesan sukses
$_SESSION['success'] = "Shift berhasil dihapus";
header("Location: ../siswa_shift.php");
exit;
?>