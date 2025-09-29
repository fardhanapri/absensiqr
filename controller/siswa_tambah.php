<?php
include '../config/db.php';
include '../lib/qrlib.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$lat = $_POST['lat'];
$lng = $_POST['lng'];

// Simpan ke database
$query = $koneksi->query("INSERT INTO siswa (nis, nama, lokasi_lat, lokasi_lng) VALUES ('$nis', '$nama', '$lat', '$lng')");

if ($query) {
    // Buat folder jika belum ada
    if (!file_exists("../siswa_qr")) {
        mkdir("../siswa_qr", 0777, true);
    }

    // Generate QR Code
    QRcode::png($nis, "../siswa_qr/{$nis}.png", QR_ECLEVEL_L, 4);
    echo "Siswa berhasil ditambahkan. QR Code disimpan di folder siswa_qr/<br>";
    echo "<img src='../siswa_qr/{$nis}.png'><br>";
    echo "<a href='../view/tambah_siswa.php'>Tambah Lagi</a> | <a href='../view/dashboard.php'>Kembali</a>";
} else {
    echo "Gagal menambahkan siswa.";
}
?>
