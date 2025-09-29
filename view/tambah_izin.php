<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nis = $_POST['nis'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';

    // Validasi tanggal
    $dateObj = DateTime::createFromFormat('Y-m-d', $tanggal);
    $validDate = $dateObj && $dateObj->format('Y-m-d') === $tanggal;

    $today = new DateTime();
    $minDate = (clone $today)->modify('-30 days');
    $maxDate = (clone $today)->modify('+30 days');

    if (!$validDate) {
        $message = "❌ Format tanggal tidak valid. Gunakan format YYYY-MM-DD";
    } elseif ($dateObj < $minDate || $dateObj > $maxDate) {
        $message = "❌ Tanggal di luar range! Maksimal ±30 hari dari hari ini";
    } else {
        // Ambil data siswa
        $stmt = $db->prepare("SELECT nama FROM siswa WHERE nis = ?");
        $stmt->bind_param("s", $nis);
        $stmt->execute();
        $stmt->bind_result($nama);
        $stmt->fetch();
        $stmt->close();

        if ($nama) {
            // Mulai transaksi database
            $db->begin_transaction();
            
            // Bagian INSERT yang perlu diubah (dalam blok try)
try {
    // 1. Cek dulu apakah sudah ada data di tabel absensi/izin untuk NIS dan tanggal ini
    $check = $db->prepare("SELECT id FROM izin WHERE nis = ? AND tanggal = ?");
    $check->bind_param("ss", $nis, $tanggal);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        $message = "Data izin untuk siswa ini pada tanggal tersebut sudah ada";
        $alert_type = "warning";
    } else {
        // 2. Simpan ke tabel izin
        $query = $db->prepare("INSERT INTO izin (nis, nama, keterangan, tanggal) VALUES (?, ?, ?, ?)");
        $query->bind_param("ssss", $nis, $nama, $keterangan, $tanggal);
        $query->execute();
        
        // 3. Simpan ke tabel absensi/absensi_history
        $jam = date('H:i:s');
        
        if ($tanggal == date('Y-m-d')) {
            $query = $db->prepare("INSERT INTO absensi (nis, nama, tanggal, jam, status) VALUES (?, ?, ?, ?, ?)");
        } else {
            $query = $db->prepare("INSERT INTO absensi_history (nis, nama, tanggal, jam, status) VALUES (?, ?, ?, ?, ?)");
        }
        $query->bind_param("sssss", $nis, $nama, $tanggal, $jam, $keterangan);
        $query->execute();
        
        $db->commit();
        $message = "Data izin berhasil disimpan!";
        $alert_type = "success";
        
        // Reset form
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('form-izin').reset();
            });
        </script>";
    }
} catch (Exception $e) {
    $db->rollback();
    $message = "Gagal menyimpan: " . $e->getMessage();
    $alert_type = "danger";
}
        } else {
            $message = "❌ NIS tidak ditemukan";
        }
    }
}

$siswa = $db->query("SELECT nis, nama FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Izin/Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Tetap gunakan style yang sama */
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            height: 100vh;
            background-color: #2c3e50;
            padding: 20px;
            color: white;
            position: fixed;
            width: 250px;
        }
        /* ... (style lainnya tetap sama) ... */
    </style>
</head>
<body>
<!-- Sidebar (tetap sama) -->
<div class="sidebar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <img src="../assets/img/logo.webp" alt="Logo" style="height: 60px;">
        <h4 style="margin: 0; font-size: 22px;">Absensi PKL</h4>
    </div>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="data_absensi.php"><i class="fas fa-database"></i> Data Absensi</a>
    <a href="tambah_izin.php" class="active"><i class="fas fa-notes-medical"></i> Izin/Sakit</a>
    <a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a>
    <li class="nav-item">
        <a class="nav-link" href="rekap_bulanan.php">
            <i class="fas fa-calendar-alt"></i>
            <span>Rekap Bulanan</span>
        </a>
    </li>
    <a class="nav-link" href="input_omset.php">
        <i class="fas fa-calculator"></i>
        <span>Input Omset</span>
    </a>
    <a href="../controller/logout.php" class="mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Konten Utama -->
<div class="content">
    <h3 class="mb-4">Tambah Izin / Sakit</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Form Input Izin/Sakit
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="nis" class="form-label">Nama Siswa</label>
                    <select name="nis" id="nis" class="form-control" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php while ($row = $siswa->fetch_assoc()): ?>
                            <option value="<?= $row['nis'] ?>"><?= $row['nama'] ?> (<?= $row['nis'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <select name="keterangan" id="keterangan" class="form-control" required>
                        <option value="">-- Pilih Keterangan --</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required 
                           value="<?= date('Y-m-d') ?>"
                           min="<?= date('Y-m-d', strtotime('-30 days')) ?>" 
                           max="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>