<?php
require_once __DIR__ . '/../config/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$tahun_list = [];
$start_year = 2025;
$end_year = date('Y') + 5;

for ($y = $start_year; $y <= $end_year; $y++) {
    $tahun_list[] = $y; 
}

$tahun = $_GET['tahun'] ?? date('Y');
$bulan = $_GET['bulan'] ?? date('m');
$tanggal_default = $_GET['tanggal'] ?? '';

$filter_sql = "WHERE YEAR(tanggal) = '$tahun' AND MONTH(tanggal) = '$bulan'";
if ($tanggal_default != '') {
    $filter_sql .= " AND DAY(tanggal) = '$tanggal_default'";
}

$statistik = [];
$query = $db->query("SELECT tanggal, COUNT(*) as jumlah_hadir FROM absensi $filter_sql GROUP BY tanggal ORDER BY tanggal ASC");
while ($row = $query->fetch_assoc()) {
    $statistik[$row['tanggal']] = $row['jumlah_hadir'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Statistik Kehadiran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      background-color: #1f2d3d;
      min-height: 100vh;
      padding: 20px;
      color: white;
    }
    .sidebar a {
      display: block;
      color: #ccc;
      padding: 12px;
      margin-bottom: 10px;
      border-radius: 8px;
      transition: 0.3s;
      text-decoration: none;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background-color: #2c3e50;
      color: white;
    }
    .btn-export {
      margin-bottom: 20px;
    }
    .card {
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      border-radius: 12px;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 30px;">
        <img src="../assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" style="height: 50px;">
        <h4 style="margin: 0; font-size: 18px;">Absensi PKL</h4>
      </div>
      <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
      <a href="data_absensi.php"><i class="fas fa-database"></i> Data Absensi</a>
      <a href="tambah_izin.php"><i class="fas fa-notes-medical"></i> Izin/Sakit</a>
      <a href="statistik.php" class="active" style="background-color: #2c3e50; color: white;"><i class="fas fa-chart-line"></i> Statistik</a>
      <li class="nav-item">
            <a class="nav-link" href="rekap_bulanan.php">
             <i class="fas fa-calendar-alt"></i>
              <span>Rekap Bulanan</span>
            </a>
        </li>
      <a href="../controller/logout.php" class="mt-5 d-block"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Konten -->
    <div class="col-md-9 py-4 px-4">
      <h3 class="text-primary fw-bold mb-4">📊 Statistik Kehadiran Siswa</h3>
      
      <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" class="row g-3 w-100">
          <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select">
              <?php foreach ($tahun_list as $t): ?>
                <option value="<?= $t ?>" <?= ($t == $tahun) ? 'selected' : '' ?>><?= $t ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="bulan" class="form-label">Bulan</label>
            <select name="bulan" id="bulan" class="form-select">
              <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>" <?= ($bulan == str_pad($i, 2, '0', STR_PAD_LEFT)) ? 'selected' : '' ?>>
                  <?= date('F', mktime(0, 0, 0, $i, 10)) ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="tanggal" class="form-label">Tanggal (Opsional)</label>
            <input type="number" min="1" max="31" class="form-control" name="tanggal" id="tanggal" value="<?= $tanggal_default ?>">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
          </div>
        </form>
      </div>

      <a href="export_excel.php?tahun=<?= $tahun ?>&bulan=<?= $bulan ?>&tanggal=<?= $tanggal_default ?>" class="btn btn-success btn-export">
        <i class="fa fa-file-excel"></i> Export ke Excel
      </a>

      <div class="card">
        <div class="card-header bg-primary text-white fw-bold">📈 Grafik Jumlah Kehadiran</div>
        <div class="card-body">
          <?php if (empty($statistik)): ?>
            <p class="text-muted">Belum ada data kehadiran untuk bulan/tanggal ini.</p>
          <?php else: ?>
            <canvas id="chartKehadiran"></canvas>
          <?php endif; ?>
        </div>
      </div>
    </div> <!-- /.col-md-9 -->

  </div> <!-- /.row -->
</div> <!-- /.container-fluid -->

<script>
<?php if (!empty($statistik)): ?>
const ctx = document.getElementById('chartKehadiran').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($statistik)) ?>,
        datasets: [{
            label: 'Jumlah Hadir',
            data: <?= json_encode(array_values($statistik)) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
<?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
