<?php
include '../config/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ambil semua data dari absensi
$result = $db->query("SELECT * FROM absensi");

if ($result && $result->num_rows > 0) {
    $jumlah = 0;
    while ($row = $result->fetch_assoc()) {

        // Cek apakah data dengan NIS dan tanggal yang sama sudah ada di absensi_history
        $cek = $db->prepare("SELECT id FROM absensi_history WHERE nis = ? AND tanggal = ?");
        $cek->bind_param("ss", $row['nis'], $row['tanggal']);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows == 0) {
            $stmt = $db->prepare("INSERT INTO absensi_history (nama, nis, tanggal, jam, status, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $row['nama'], $row['nis'], $row['tanggal'], $row['jam'], $row['status'], $row['latitude'], $row['longitude']);
            $stmt->execute();
            $jumlah++;
        }
    }
    echo "✅ $jumlah data berhasil disimpan ke absensi_history.";
} else {
    echo "ℹ️ Tidak ada data yang disalin.";
}
?>
