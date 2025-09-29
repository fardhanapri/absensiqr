<?php
include '../config/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=absensi_export.xls");
header("Pragma: no-cache");
header("Expires: 0");

$tahun   = $_GET['tahun'] ?? '';
$bulan   = $_GET['bulan'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

if (!$tahun || !$bulan) {
    echo "Parameter tahun dan bulan wajib diisi!";
    exit;
}

echo "No\tNama\tNIS\tTanggal\tJam\tStatus\tLatitude\tLongitude\n";

$no = 1;

// Ambil dari tabel absensi
$sql1 = "SELECT nama, nis, tanggal, jam, status, latitude, longitude 
         FROM absensi 
         WHERE YEAR(tanggal) = '$tahun' AND MONTH(tanggal) = '$bulan'";
if ($tanggal) {
    $sql1 .= " AND DAY(tanggal) = '$tanggal'";
}
$sql1 .= " ORDER BY tanggal ASC, jam ASC";

$result1 = $db->query($sql1);
if ($result1 && $result1->num_rows > 0) {
    while ($row = $result1->fetch_assoc()) {
        echo $no++ . "\t" .
             $row['nama'] . "\t" .
             $row['nis'] . "\t" .
             $row['tanggal'] . "\t" .
             $row['jam'] . "\t" .
             $row['status'] . "\t" .
             $row['latitude'] . "\t" .
             $row['longitude'] . "\n";
    }
}

// Ambil dari tabel absensi_history
$sql2 = "SELECT nama, nis, tanggal, jam, status, latitude, longitude 
         FROM absensi_history 
         WHERE YEAR(tanggal) = '$tahun' AND MONTH(tanggal) = '$bulan'";
if ($tanggal) {
    $sql2 .= " AND DAY(tanggal) = '$tanggal'";
}
$sql2 .= " ORDER BY tanggal ASC, jam ASC";

$result2 = $db->query($sql2);
if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        echo $no++ . "\t" .
             $row['nama'] . "\t" .
             $row['nis'] . "\t" .
             $row['tanggal'] . "\t" .
             $row['jam'] . "\t" .
             $row['status'] . "\t" .
             $row['latitude'] . "\t" .
             $row['longitude'] . "\n";
    }
}

exit;
