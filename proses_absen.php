<?php
include '../config/db.php';
date_default_timezone_set('Asia/Jakarta');

if (isset($_GET['id_siswa']) && isset($_GET['lat']) && isset($_GET['lng'])) {
    $id_siswa = $_GET['id_siswa'];
    $latitude = $_GET['lat'];
    $longitude = $_GET['lng'];

    // Ambil data siswa berdasarkan ID
    $siswa = $db->query("SELECT * FROM siswa WHERE id = '$id_siswa'")->fetch_assoc();

    if (!$siswa) {
        die("Siswa tidak ditemukan");
    }

    $nama = $siswa['nama'];
    $nis = $siswa['nis'];
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');
    $status = ($jam <= '09:00:00') ? 'tepat waktu' : 'terlambat';

    // Cek apakah sudah absen hari ini
    $cek = $db->query("SELECT * FROM absensi WHERE nis = '$nis' AND tanggal = '$tanggal'");
    if ($cek->num_rows > 0) {
        echo "Sudah absen hari ini";
    } else {
        // Simpan ke tabel absensi
        $stmt = $db->prepare("INSERT INTO absensi (nama, nis, tanggal, jam, status, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nama, $nis, $tanggal, $jam, $status, $latitude, $longitude);
        if ($stmt->execute()) {
            echo "Absen berhasil";
        } else {
            echo "Gagal absen: " . $stmt->error;
        }
    }
} else {
    echo "Data tidak lengkap";
}
