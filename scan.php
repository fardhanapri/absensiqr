<?php
include 'config/db.php';
include 'lokasi_pkl.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    function haversine($lat1, $lon1, $lat2, $lon2) {
        $radius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $radius * $c;
    }

    $query = $koneksi->query("SELECT * FROM siswa WHERE nis='$nis'");
    $siswa = $query->fetch_assoc();
    if (!$siswa) {
        die("Siswa tidak ditemukan.");
    }

    $jarak = haversine($lat, $lng, PKL_LAT, PKL_LNG);
    if ($jarak > 0.5) {
        die("Kamu terlalu jauh dari lokasi PKL. Jarakmu: " . round($jarak, 2) . " km");
    }

    $waktu = date("Y-m-d H:i:s");
    $jam = date("H:i:s");

    $status = ($jam <= "09:00:00") ? "Tepat Waktu" : "Terlambat";

    $koneksi->query("INSERT INTO absen (id_siswa, waktu, status, latitude, longitude)
                     VALUES ('{$siswa['id']}', '$waktu', '$status', '$lat', '$lng')");
    echo "Absen berhasil dengan status: $status";
}
?>
