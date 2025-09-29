<?php
// ambil config
$settings = include __DIR__ . "/config/pengaturan.php";
if (!is_array($settings)) {
    die("Config pengaturan.php bermasalah, cek formatnya.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cek Pengaturan Aplikasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4">⚙️ Cek Pengaturan</h1>
    <table class="table table-bordered">
      <tr><th>Nama Aplikasi</th><td><?= $settings['app_name'] ?></td></tr>
      <tr><th>Batas Jam Masuk</th><td><?= $settings['batas_jam_masuk'] ?></td></tr>
      <tr>
        <th>Lokasi PKL</th>
        <td>Lat: <?= $settings['lokasi_pkl']['lat'] ?> <br>Lng: <?= $settings['lokasi_pkl']['lng'] ?></td>
      </tr>
      <tr><th>Radius Maksimal</th><td><?= $settings['radius'] ?> km</td></tr>
      <tr>
        <th>Allowed IP</th>
        <td>
          <ul>
            <?php foreach ($settings['allowed_ips'] as $ip): ?>
              <li><?= $ip ?></li>
            <?php endforeach; ?>
          </ul>
        </td>
      </tr>
      <tr><th>Validasi SSID</th><td><?= $settings['validate_by_ssid'] ? 'Ya' : 'Tidak' ?></td></tr>
      <tr><th>Allowed SSID</th><td><?= $settings['allowed_ssid'] ?></td></tr>
    </table>
  </div>
</body>
</html>
