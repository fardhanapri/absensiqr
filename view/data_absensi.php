<?php

include '../config/db.php';

session_start();

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit;

}



// Validasi dan set tanggal filter (format YYYY-MM-DD)

$tanggal_filter = isset($_GET['tanggal']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['tanggal'])

    ? $_GET['tanggal']

    : date('Y-m-d');

?>

<!DOCTYPE html>

<html lang="id">

<head>

  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

  <meta name="robots" content="noindex, nofollow" />

  <title>Data Absensi</title>



  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>

    body {

        background-color: #f1f4f8;

        font-family: 'Segoe UI', sans-serif;

    }

    .sidebar {

        background-color: #1f2d3d;

        min-height: 100vh;

        padding: 20px;

        color: white;

    }

    .sidebar h4 {

        font-weight: bold;

        margin-bottom: 30px;

    }

    .sidebar a {

        display: block;

        color: #bdc3c7;

        padding: 12px;

        margin-bottom: 10px;

        border-radius: 8px;

        transition: 0.3s;

        text-decoration: none;

    }

    .sidebar a:hover, .sidebar a.active {

        background-color: #2c3e50;

        color: white;

    }

    .content {

        padding: 20px;

    }

    .navbar {

        background-color: #ffffff;

        box-shadow: 0 2px 4px rgba(0,0,0,0.1);

    }

    .table th {

        background-color: #2c3e50;

        color: white;

    }

  </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->

        <div class="col-md-3 sidebar">

            <h4 style="display: flex; align-items: center; gap: 10px;">

                <img src="../assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" style="height: 50px;">

                <span style="font-size: 18px; font-weight: bold;">absensipkl</span>

            </h4>

            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>

            <a href="data_absensi.php" class="active"><i class="fas fa-database"></i> Data Absensi</a>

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

           <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">

              <div class="container-fluid d-flex justify-content-between align-items-center">

                  <span class="navbar-brand mb-0 h1">Data Absensi Lengkap</span>

                  <img src="../assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" style="height: 40px;">

              </div>

           </nav>



           <!-- Filter Tanggal -->

           <form method="GET" class="row mb-3">

              <div class="col-md-4">

                <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal_filter) ?>" class="form-control">

              </div>

              <div class="col-md-4">

                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Filter Tanggal</button>

              </div>

              <div class="col-md-4 text-end">

                <p class="mb-0">Menampilkan data untuk tanggal: <strong><?= date("d-m-Y", strtotime($tanggal_filter)) ?></strong></p>

              </div>

           </form>



            <div class="card">

                <div class="card-header bg-primary text-white">

                    <strong>Data Riwayat Absensi</strong>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                      <table class="table table-bordered table-striped">

                          <thead>

                          <tr>

                              <th>No</th>

                              <th>NIS</th>

                              <th>Nama</th>

                              <th>Jam Masuk</th>

                              <th>Tanggal</th>

                              <th>Status</th>

                              <th>Latitude</th>

                              <th>Longitude</th>

                              <th>Aksi</th>

                          </tr>

                          </thead>

                          <tbody>

<?php

$no = 1;



// Prepared query untuk ambil absensi + izin hari ini

$is_today = ($tanggal_filter === date('Y-m-d'));



if ($is_today) {

    $sql = "

      SELECT nama, nis, jam AS jam_masuk, tanggal, status, latitude AS lat, longitude AS lng, jam AS sort_time 

        FROM absensi 

       WHERE tanggal = ?

      UNION ALL

      SELECT nama, nis, NULL AS jam_masuk, tanggal, keterangan AS status, NULL AS lat, NULL AS lng, '00:00:00' AS sort_time 

        FROM izin 

       WHERE tanggal = ?

      ORDER BY sort_time DESC

    ";

} else {

    $sql = "

      SELECT nama, nis, jam AS jam_masuk, tanggal, status, latitude AS lat, longitude AS lng, jam AS sort_time 

        FROM absensi_history 

       WHERE tanggal = ?

      UNION ALL

      SELECT nama, nis, NULL AS jam_masuk, tanggal, keterangan AS status, NULL AS lat, NULL AS lng, '00:00:00' AS sort_time 

        FROM izin 

       WHERE tanggal = ?

      ORDER BY sort_time DESC

    ";

}







$stmt = $db->prepare($sql);

if (!$stmt) {

    echo "<tr><td colspan='9'>Query preparation failed: " . htmlspecialchars($db->error) . "</td></tr>";

} else {

    $stmt->bind_param("ss", $tanggal_filter, $tanggal_filter);

    $stmt->execute();

    $res = $stmt->get_result();



    while ($row = $res->fetch_assoc()) {

        $tanggal = date("d-m-Y", strtotime($row['tanggal']));

        $jam = $row['jam_masuk'] ? date("H:i", strtotime($row['jam_masuk'])) : '-';

        echo "<tr>

            <td>" . $no . "</td>

            <td>" . htmlspecialchars($row['nis']) . "</td>

            <td>" . htmlspecialchars($row['nama']) . "</td>

            <td>{$jam}</td>

            <td>{$tanggal}</td>

            <td>" . htmlspecialchars($row['status']) . "</td>

            <td>" . ($row['lat'] ?? '-') . "</td>

            <td>" . ($row['lng'] ?? '-') . "</td>

            <td>

                <a href='laporan.php?nis=" . urlencode($row['nis']) . "' target='_blank' class='btn btn-sm btn-primary'>Cek Output</a>

            </td>

        </tr>";

        $no++;

    }



    if ($res->num_rows === 0) {

        echo "<tr><td colspan='9' class='text-center'>Tidak ada data untuk tanggal ini.</td></tr>";

    }

    $stmt->close();

}

?>

                          </tbody>

                      </table>

                    </div>

                </div>

            </div>

        </div> 

    </div> 

</div> 



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

