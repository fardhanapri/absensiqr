<?php
include '../config/db.php';

ini_set('display_errors', 1);   
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['nis'], $_POST['lat'], $_POST['lng'])) {
    $nis = $_POST['nis'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];
    date_default_timezone_set('Asia/Jakarta');
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');

    $batas_jam = "09:00:00";
    $status = ($jam <= $batas_jam) ? "tepat waktu" : "terlambat";

    $cek = $db->prepare("SELECT id FROM absensi WHERE nis = ? AND tanggal = ?");
    $cek->bind_param("ss", $nis, $tanggal);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
      echo "Kamu sudah absen hari ini.";
      exit;
    }

    $q = $db->prepare("SELECT nama FROM siswa WHERE nis = ?");
    $q->bind_param("s", $nis);
    $q->execute();
    $q->bind_result($nama);
    $q->fetch();
    $q->close();

    $stmt = $db->prepare("INSERT INTO absensi (nama, nis, tanggal, jam, status, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nama, $nis, $tanggal, $jam, $status, $lat, $lng);

    if ($stmt->execute()) {
      echo "Absensi berhasil disimpan!";
    } else {
      echo "Gagal menyimpan absensi.";
    }
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Scan QR - Absensi PKL</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

  <style>
    body { background-color: #f4f6f9; }
    #map { height: 300px; margin-top: 20px; border-radius: 8px; }
    #qr-reader { width: 100%; max-width: 400px; margin: 0 auto; }
  </style>
</head>
<body>

<div class="container py-5">
  <h4 class="text-center mb-4">Scan QR & Validasi Lokasi</h4>

  <div class="card mt-3">
    <div class="card-body text-center">
      <div id="qr-reader"></div>

      <div class="mt-3">
        <p><strong>Status Lokasi:</strong> <span id="lokasi-status" class="badge bg-secondary">Menunggu lokasi...</span></p>
      </div>

      <div id="map"></div>
    </div>
  </div>
</div>

<script>
  const lokasiPKL = [-6.882511026364964, 107.62855645592121];
  const maxDistance = 0.5;
  let posisiValid = false;
  let userLat = null, userLng = null;

  function hitungJarak(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
  }

  function tampilkanMap(lat, lng) {
    const map = L.map('map').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup("Lokasi Anda").openPopup();
    L.marker(lokasiPKL).addTo(map).bindPopup("Lokasi PKL");
    L.circle(lokasiPKL, {
      color: 'red', fillColor: '#f03', fillOpacity: 0.3,
      radius: maxDistance * 1000
    }).addTo(map);
  }

  navigator.geolocation.getCurrentPosition(function(position) {
    userLat = position.coords.latitude;
    userLng = position.coords.longitude;

    const jarak = hitungJarak(userLat, userLng, lokasiPKL[0], lokasiPKL[1]);
    const status = document.getElementById("lokasi-status");

    if (jarak <= maxDistance) {
      posisiValid = true;
      status.textContent = "Dalam Radius Lokasi";
      status.className = "badge bg-success";
    } else {
      posisiValid = false;
      status.textContent = "Di Luar Radius!";
      status.className = "badge bg-danger";
    }

    tampilkanMap(userLat, userLng);
  }, function() {
    alert("Gagal mendapatkan lokasi. Pastikan GPS aktif.");
  });

  function onScanSuccess(decodedText, decodedResult) {
    if (!posisiValid) {
      alert("Anda di luar radius lokasi PKL.");
      return;
    }

    const sekarang = new Date();
    const jam = sekarang.getHours();
    const menit = sekarang.getMinutes();
    const totalMenit = jam * 60 + menit;

    const mulaiAbsensi = 8 * 60;
    const akhirAbsensi = 9 * 60;

    if (totalMenit < mulaiAbsensi) {
      alert("Absensi hanya dapat dilakukan mulai pukul 08:00 sampai 09:00 WIB.");
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      alert(this.responseText);
    };  

    xhr.send("nis=" + encodeURIComponent(decodedText) +
             "&lat=" + userLat + "&lng=" + userLng);
  }

  const html5QrcodeScanner = new Html5QrcodeScanner(
    "qr-reader", { fps: 10, qrbox: 250 }
  );
  html5QrcodeScanner.render(onScanSuccess);
</script>
</body>
</html>
