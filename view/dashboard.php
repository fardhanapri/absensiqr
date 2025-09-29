<?php

include '../config/db.php';

session_start();

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit;

}



ini_set('display_errors', 1);

ini_set('display_startup_errors', 1);

error_reporting(E_ALL);





$total_siswa_query = $db->query("SELECT COUNT(DISTINCT nis) as total FROM absensi WHERE WEEK(tanggal, 1) = WEEK(NOW(), 1) AND YEAR(tanggal) = YEAR(NOW())");

$total_siswa_data = $total_siswa_query->fetch_assoc();

$total_siswa = $total_siswa_data['total'] ?? 0;







$kehadiran_per_hari = ["Senin" => 0, "Selasa" => 0, "Rabu" => 0, "Kamis" => 0, "Jumat" => 0, "Sabtu" => 0];

$query = $db->query("SELECT tanggal FROM absensi WHERE WEEK(tanggal, 1) = WEEK(NOW(), 1) AND YEAR(tanggal) = YEAR(NOW())");

while ($row = $query->fetch_assoc()) {

    $hari = date('l', strtotime($row['tanggal']));

    switch ($hari) {

        case 'Monday':    $kehadiran_per_hari['Senin']++; break;

        case 'Tuesday':   $kehadiran_per_hari['Selasa']++; break;

        case 'Wednesday': $kehadiran_per_hari['Rabu']++; break;

        case 'Thursday':  $kehadiran_per_hari['Kamis']++; break;

        case 'Friday':    $kehadiran_per_hari['Jumat']++; break;

        case 'Saturday':  $kehadiran_per_hari['Sabtu']++; break;

    }

}



$status_data = ["Tepat Waktu" => 0, "Terlambat" => 0];

$status_query = $db->query("SELECT status FROM absensi WHERE WEEK(tanggal, 1) = WEEK(NOW(), 1) AND YEAR(tanggal) = YEAR(NOW())");

while ($row = $status_query->fetch_assoc()) {

    $status = strtolower($row['status']);   

    if ($status === 'tepat waktu') {

        $status_data['Tepat Waktu']++;

    } elseif ($status === 'terlambat') {

        $status_data['Terlambat']++;

    }

}



$izin_sakit_mingguan = ['Izin' => 0, 'Sakit' => 0];

$query_izin = $db->query("SELECT keterangan FROM izin WHERE WEEK(tanggal, 1) = WEEK(NOW(), 1) AND YEAR(tanggal) = YEAR(NOW())");

while ($row = $query_izin->fetch_assoc()) {

    $ket = ucfirst(strtolower(trim($row['keterangan'])));

    if (isset($izin_sakit_mingguan[$ket])) {

        $izin_sakit_mingguan[$ket]++;

    }

}



$total_siswa_query = $db->query("SELECT COUNT(*) as total FROM siswa_pkl");

$total_siswa = $total_siswa_query->fetch_assoc()['total'];

?>



<!DOCTYPE html>

<html lang="id">

<head>

  <meta charset="UTF-8">

  <title>Dashboard Absensi</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
  /* Reset dan basic */
  body {
    background-color: #f1f4f8;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  /* Sidebar */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 250px;
    background-color: #1f2d3d;
    color: white;
    padding: 20px;
    overflow-y: auto;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    z-index: 1000;
  }

  .sidebar h4 {
    font-weight: bold;
    margin-bottom: 30px;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .sidebar h4 img {
    height: 60px;
  }

  .sidebar a {
    display: block;
    color: #b0bec5;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: background-color 0.3s, color 0.3s;
    text-decoration: none;
    font-weight: 600;
  }

  .sidebar a:hover,
  .sidebar a.active {
    background-color: #2c3e50;
    color: white;
  }

  .sidebar a i {
    margin-right: 8px;
  }

  /* Content area */
  .content {
    margin-left: 250px;
    padding: 30px;
    min-height: 100vh;
    background-color: #f1f4f8;
  }

  /* Card Info */
  .card-info {
    padding: 20px;
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  }

  .card-info i {
    font-size: 30px;
  }

  .card-info h3 {
    margin: 0;
    font-size: 24px;
    font-weight: bold;
  }

  .card-info span {
    font-size: 14px;
    opacity: 0.9;
  }

  .chart-card {
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  }

  /* Responsive untuk layar kecil */
  @media (max-width: 768px) {
    .sidebar {
      width: 200px;
      padding: 15px;
    }

    .sidebar h4 {
      font-size: 18px;
    }

    .sidebar h4 img {
      height: 50px;
    }

    .sidebar a {
      padding: 10px;
      font-size: 14px;
    }

    .content {
      margin-left: 200px;
      padding: 20px;
    }

    .card-info {
      flex-direction: column;
      align-items: flex-start;
    }
  }

  /* Responsive untuk layar sangat kecil (hp) */
  @media (max-width: 480px) {
    .sidebar {
      width: 160px;
      padding: 10px;
    }

    .sidebar h4 {
      font-size: 16px;
      gap: 8px;
    }

    .sidebar h4 img {
      height: 40px;
    }

    .sidebar a {
      padding: 8px;
      font-size: 13px;
    }

    .content {
      margin-left: 160px;
      padding: 15px;
    }
  }
</style>

<body>
  <div class="sidebar">
    <h4>
      <img src="../assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" />
      Absensi PKL
    </h4>

    <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="data_absensi.php"><i class="fas fa-database"></i> Data Absensi</a>
    <a href="tambah_izin.php"><i class="fas fa-notes-medical"></i> Izin/Sakit</a>
    <a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a>
    <li class="nav-item">
    <a class="nav-link" href="rekap_bulanan.php">
        <i class="fas fa-calendar-alt"></i>
        <span>Rekap Bulanan</span>
    </a>
</li>
    <a href="../controller/logout.php" class="mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>


        <div class="col-md-9 content">

            <h2 class="mb-4">Dashboard Kehadiran</h2>

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <div class="card-info bg-primary">

                        <i class="fas fa-user-check"></i>

                        <div>

                            <h3><?= array_sum($kehadiran_per_hari); ?></h3>

                            <span>Total Kehadiran Minggu Ini</span>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card-info bg-info">

                        <i class="fas fa-users"></i>

                        <div>

                            <h3><?= $total_siswa; ?></h3>

                            <span>Total Siswa Aktif</span>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card-info bg-success">

                        <i class="fas fa-clock"></i>

                        <div>

                            <h3><?= $status_data['Tepat Waktu']; ?></h3>

                            <span>Siswa Tepat Waktu</span>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card-info bg-danger">

                        <i class="fas fa-clock"></i>

                        <div>

                            <h3><?= $status_data['Terlambat']; ?></h3>

                            <span>Siswa Terlambat</span>

                        </div>

                    </div>

                </div>

            </div>



            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="card chart-card">

                        <div class="card-header bg-primary text-white">Kehadiran / Hari (Minggu Ini)</div>

                        <div class="card-body">

                            <canvas id="kehadiranChart"></canvas>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card chart-card">

                        <div class="card-header bg-success text-white">Perbandingan Status Kehadiran</div>

                        <div class="card-body">

                            <canvas id="statusChart"></canvas>

                        </div>

                    </div>

                </div>

            </div>



            <div class="row g-3">

                <div class="col-md-6">

                    <div class="card-info bg-warning">

                        <i class="fas fa-user-minus"></i>

                        <div>

                            <h3><?= $izin_sakit_mingguan['Izin']; ?></h3>

                            <span>Jumlah Izin Minggu Ini</span>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card-info bg-secondary">

                        <i class="fas fa-user-injured"></i>

                        <div>

                            <h3><?= $izin_sakit_mingguan['Sakit']; ?></h3>

                            <span>Jumlah Sakit Minggu Ini</span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<script>

const ctx1 = document.getElementById('kehadiranChart').getContext('2d');

new Chart(ctx1, {

    type: 'bar',

    data: {

        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],

        datasets: [{

            label: 'Jumlah Hadir',

            data: [

                <?= $kehadiran_per_hari['Senin']; ?>,

                <?= $kehadiran_per_hari['Selasa']; ?>,

                <?= $kehadiran_per_hari['Rabu']; ?>,

                <?= $kehadiran_per_hari['Kamis']; ?>,

                <?= $kehadiran_per_hari['Jumat']; ?>,

                <?= $kehadiran_per_hari['Sabtu']; ?>

            ],

            backgroundColor: '#3498db'

        }]

    },

    options: {

        responsive: true,

        plugins: { legend: { display: false } }

    }

});



const ctx2 = document.getElementById('statusChart').getContext('2d');

new Chart(ctx2, {

    type: 'doughnut',

    data: {

        labels: ['Tepat Waktu', 'Terlambat'],

        datasets: [{

            data: [<?= $status_data['Tepat Waktu']; ?>, <?= $status_data['Terlambat']; ?>],

            backgroundColor: ['#2ecc71', '#e74c3c']

        }]

    },

    options: {

        responsive: true,

        plugins: { legend: { position: 'bottom' } }

    }

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>