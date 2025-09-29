<?php
include '../config/db.php'; 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Default bulan & tahun
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$target_omset = 100000000;

// Query total omset bulan terpilih
$sql_total = $db->prepare("SELECT SUM(omset) as total FROM penjualan WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?");
$sql_total->bind_param("ii", $bulan, $tahun);
$sql_total->execute();
$result_total = $sql_total->get_result()->fetch_assoc();
$total_tercapai = $result_total['total'] ?? 0;

// Hitung persentase & sisa
$persentase = $target_omset > 0 ? round(($total_tercapai / $target_omset) * 100, 2) : 0;
$sisa = $target_omset - $total_tercapai;
if ($sisa < 0) $sisa = 0;

// Ranking penjualan
$sql_ranking = $db->prepare("SELECT nama, omset, bonus FROM penjualan WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? ORDER BY omset DESC");
$sql_ranking->bind_param("ii", $bulan, $tahun);
$sql_ranking->execute();
$data_ranking = $sql_ranking->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Bulanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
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
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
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
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 30px;">
                <img src="../assets/img/logo.webp" alt="Logo" style="height: 50px;">
                <h4 style="margin: 0; font-size: 18px;">Absensi PKL</h4>
            </div>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="data_absensi.php"><i class="fas fa-database"></i> Data Absensi</a>
            <a href="tambah_izin.php"><i class="fas fa-notes-medical"></i> Izin/Sakit</a>
            <a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a>
 <li class="nav-item">
            <a class="nav-link" href="rekap_bulanan.php">
             <i class="fas fa-calendar-alt"></i>
              <span>Rekap Bulanan</span>
            </a>
        </li>            <a href="../controller/logout.php" class="mt-5 d-block"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Konten -->
        <div class="col-md-9 py-4 px-4">
            <h2 class="mb-4">Rekap Bulanan</h2>

            <!-- Filter -->
            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-3">
                    <select name="bulan" class="form-select">
                        <?php
                        for ($m = 1; $m <= 12; $m++) {
                            $selected = ($m == $bulan) ? 'selected' : '';
                            echo "<option value='$m' $selected>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="tahun" class="form-select">
                        <?php
                        for ($y = date('Y') - 5; $y <= date('Y'); $y++) {
                            $selected = ($y == $tahun) ? 'selected' : '';
                            echo "<option value='$y' $selected>$y</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>

            <!-- Billboard Game Style -->
<div class="billboard mb-4 text-center text-white p-4" 
     style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0,255,200,0.7);
            position: relative;
            overflow: hidden;">
    <h2 style="font-weight: 900; font-size: 2rem; letter-spacing: 2px; text-transform: uppercase; color: #00ffd5; text-shadow: 0 0 10px #00ffd5, 0 0 20px #00ffd5;">
        Target Bulan Ini
    </h2>
    <div style="font-size: 1.5rem; margin-top: 10px; color: #ffea00; font-weight: bold; text-shadow: 0 0 10px #ffea00;">
        Rp <?= number_format($target_omset, 0, ',', '.') ?>
    </div>

    <hr style="border-color: rgba(255,255,255,0.2); margin: 15px 0;">

    <div style="font-size: 1.2rem; color: #00ff88; font-weight: bold;">
        Tercapai:
        <span style="color: #ffffff;">
            Rp <?= number_format($total_tercapai, 0, ',', '.') ?>
        </span>
        <span style="color: #00ffd5;">(<?= $persentase ?>%)</span>
    </div>

    <div style="font-size: 1.2rem; color: #ff5555; font-weight: bold; margin-top: 5px;">
        Sisa:
        <span style="color: #ffffff;">
            Rp <?= number_format($sisa, 0, ',', '.') ?>
        </span>
    </div>

    <div style="background: rgba(255,255,255,0.1); border-radius: 50px; margin-top: 20px; height: 25px; overflow: hidden;">
        <div style="width: <?= $persentase ?>%; height: 100%; background: linear-gradient(90deg, #00ffd5, #00ff88); box-shadow: 0 0 15px #00ffd5;">
        </div>
    </div>
</div>


            <!-- Ranking Omset -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Ranking Omset</h5>
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama</th>
                                <th>Bonus</th>
                                <th>Omset</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $data_ranking->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td>Rp <?= number_format($row['bonus'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($row['omset'], 0, ',', '.') ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /.col-md-9 -->

    </div><!-- /.row -->
</div><!-- /.container-fluid -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
