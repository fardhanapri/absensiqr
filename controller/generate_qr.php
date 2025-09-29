<?php
error_reporting(E_ALL & ~E_DEPRECATED);

include '../library/phpqrcode/qrlib.php';
include '../config/db.php';

$base_nis = 10001;

for ($i = 0; $i < 10; $i++) {
    $nis = (string)($base_nis + $i);
    $nama = "Siswa " . ($i + 1);
    $file_name = $nis . ".png";
    $file_path = "../assets/img/qrcode/" . $file_name;

    // 1. Generate QR Code
    QRcode::png($nis, $file_path, QR_ECLEVEL_L, 10);

    // 2. Simpan ke database
    $cek = mysqli_query($db, "SELECT * FROM siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($db, "INSERT INTO siswa (nama, nis, qr_code) VALUES ('$nama', '$nis', '$file_name')");
    } else {
        mysqli_query($db, "UPDATE siswa SET qr_code = '$file_name' WHERE nis = '$nis'");
    }
}

echo "✅ QR Code untuk 10 siswa berhasil dibuat!";
?>
