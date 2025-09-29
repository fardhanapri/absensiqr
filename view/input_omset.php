<?php
include "../config/db.php"; // koneksi database

// Proses simpan omset
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis   = $_POST['nis'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $omset = $_POST['omset'];

    // Rumus bonus: 10% dari omset
    $bonus = $omset * 0.10;

    // Cek apakah data omset bulan ini sudah ada
    $cek = $db->prepare("SELECT id FROM omset WHERE nis=? AND bulan=? AND tahun=?");
    $cek->bind_param("sii", $nis, $bulan, $tahun);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        // Update
        $row = $result->fetch_assoc();
        $update = $db->prepare("UPDATE omset SET omset=?, bonus=? WHERE id=?");
        $update->bind_param("ddi", $omset, $bonus, $row['id']);
        $update->execute();
    } else {
        // Insert baru
        $insert = $db->prepare("INSERT INTO omset (nis, bulan, tahun, omset, bonus) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("siidd", $nis, $bulan, $tahun, $omset, $bonus);
        $insert->execute();
    }

    echo "<script>alert('Data omset berhasil disimpan!'); window.location='input_omset.php';</script>";
}

// Ambil daftar siswa
$siswa = $db->query("SELECT nis, nama FROM siswa ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Omset Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #fff; }
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 250px; height: 100%;
            background: #f1f4f8;
            padding: 20px;
            border-right: 1px solid #ddd;
        }
        .sidebar img { height: 50px; margin-bottom: 10px; }
        .sidebar h4 { font-size: 18px; margin-bottom: 20px; }
        .sidebar a {
            display: block;
            padding: 10px;
            margin-bottom: 5px;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #007bff;
            color: #fff;
        }
        .content {
            margin-left: 270px;
            padding: 20px;
        }
        .form-control, .btn {
            border-radius: 8px;
        }
        h3 {
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="d-flex align-items-center mb-4">
        <img src="../assets/img/logo.webp" alt="Logo">
        <h4 class="ms-2">Absensi PKL</h4>
    </div>
    <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="data_absensi.php"><i class="fas fa-database me-2"></i> Data Absensi</a>
    <a href="tambah_izin.php"><i class="fas fa-notes-medical me-2"></i> Izin/Sakit</a>
    <a href="statistik.php"><i class="fas fa-chart-line me-2"></i> Statistik</a>
    <li class="nav-item">
            <a class="nav-link" href="rekap_bulanan.php">
             <i class="fas fa-calendar-alt"></i>
              <span>Rekap Bulanan</span>
            </a>
        </li> 
<li class="nav-item">
            <a class="nav-link" href="input_omset.php">
             <i class="fas fa-calendar-alt"></i>
              <span>Input Om    set</span>
            </a>
        </li> 
    <a href="../controller/logout.php" class="mt-5 d-block"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<!-- Content -->
<div class="content">
    <h3><i class="fas fa-money-bill-wave me-2"></i>Input Omset Siswa</h3>
    <form method="POST" class="shadow p-4 bg-white rounded">
        <div class="mb-3">
            <label class="form-label">Pilih Siswa</label>
            <select name="nis" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                <?php while($row = $siswa->fetch_assoc()): ?>
                    <option value="<?= $row['nis'] ?>"><?= $row['nama'] ?> (<?= $row['nis'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Bulan</label>
            <input type="number" name="bulan" class="form-control" min="1" max="12" value="<?= date('n') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Omset</label>
            <input type="number" name="omset" class="form-control" step="0.01" required>
        </div>
        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan</button>
    </form>
</div>

</body>
</html>
