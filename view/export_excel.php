<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get month and year from parameters
$bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : date('n');
$tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$bulan = max(1, min(12, $bulan));

// Calculate days in month
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
$tanggal_awal = "$tahun-$bulan-01";
$tanggal_akhir = "$tahun-$bulan-$jumlah_hari";

// Set Excel headers
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Absensi_PKL_".date('F_Y', strtotime($tanggal_awal)).".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Start HTML table for Excel
echo "<html>";
echo "<head><meta charset='UTF-8'></head>";
echo "<body>";
echo "<table border='1'>";
echo "<tr style='background-color: #2c3e50; color: white; font-weight: bold;'>";
echo "  <th>No</th>";
echo "  <th>NIS</th>";
echo "  <th>Nama</th>";
echo "  <th>Tanggal</th>";
echo "  <th>Jam</th>";
echo "  <th>Status</th>";
echo "  <th>Keterangan</th>";
echo "  <th>Lokasi</th>";
echo "</tr>";

$no = 1;

// Query for attendance data
$sql = "SELECT 
        a.nis, a.nama, a.tanggal, a.jam, a.status, 
        a.latitude, a.longitude, '' AS keterangan, 'absensi' AS jenis
        FROM absensi a
        WHERE a.tanggal BETWEEN ? AND ?
        
        UNION ALL
        
        SELECT 
        i.nis, i.nama, i.tanggal, '' AS jam, i.keterangan AS status, 
        NULL AS latitude, NULL AS longitude, i.keterangan, 'izin' AS jenis
        FROM izin i
        WHERE i.tanggal BETWEEN ? AND ?
        
        ORDER BY tanggal, jam";

$stmt = $db->prepare($sql);
$stmt->bind_param("ssss", $tanggal_awal, $tanggal_akhir, $tanggal_awal, $tanggal_akhir);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $status = strtoupper($row['status']);
    $jam = !empty($row['jam']) ? date("H:i", strtotime($row['jam'])) : '-';
    $lokasi = ($row['latitude'] && $row['longitude']) ? 
              "Lat: ".$row['latitude']." Long: ".$row['longitude'] : '-';
    
    // Determine row color based on status
    $color = '';
    switch(strtolower($row['status'])) {
        case 'hadir': $color = 'background-color: #2ecc71; color: white;'; break;
        case 'terlambat': $color = 'background-color: #f39c12; color: white;'; break;
        case 'izin': $color = 'background-color: #3498db; color: white;'; break;
        case 'sakit': $color = 'background-color: #e74c3c; color: white;'; break;
    }
    
    echo "<tr style='{$color}'>";
    echo "  <td>{$no}</td>";
    echo "  <td>{$row['nis']}</td>";
    echo "  <td>{$row['nama']}</td>";
    echo "  <td>".date("d-m-Y", strtotime($row['tanggal']))."</td>";
    echo "  <td>{$jam}</td>";
    echo "  <td>{$status}</td>";
    echo "  <td>{$row['keterangan']}</td>";
    echo "  <td>{$lokasi}</td>";
    echo "</tr>";
    
    $no++;
}

echo "</table>";
echo "</body>";
echo "</html>";
exit;
?>