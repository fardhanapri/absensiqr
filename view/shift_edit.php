<?php
include '../config/db.php';
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';
$shift = null;

// Ambil data shift berdasarkan ID
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $db->real_escape_string($_GET['id']);
    $query = "SELECT shift.*, siswa.nama FROM shift JOIN siswa ON shift.nis = siswa.nis WHERE shift.id = '$id'";
    $result = $db->query($query);
    
    if ($result->num_rows > 0) {
        $shift = $result->fetch_assoc();
    } else {
        $error = "Data shift tidak ditemukan";
    }
} else {
    $error = "ID shift tidak valid";
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_shift'])) {
    $tanggal = $db->real_escape_string($_POST['tanggal']);
    $jam_mulai = $db->real_escape_string($_POST['jam_mulai']);
    $jam_selesai = $db->real_escape_string($_POST['jam_selesai']);
    
    // Validasi data
    if (empty($tanggal) || empty($jam_mulai) || empty($jam_selesai)) {
        $error = "Semua field harus diisi";
    } else {
        $update_query = "UPDATE shift SET tanggal = '$tanggal', jam_mulai = '$jam_mulai', jam_selesai = '$jam_selesai' WHERE id = '$id'";
        
        if ($db->query($update_query)) {
            $success = "Data shift berhasil diperbarui";
            // Refresh data
            $result = $db->query($query);
            $shift = $result->fetch_assoc();
        } else {
            $error = "Gagal memperbarui data: " . $db->error;
        }
    }
}

// Ambil data siswa untuk dropdown (jika perlu)
$siswa_query = $db->query("SELECT nis, nama FROM siswa ORDER BY nama");
$siswa_list = $siswa_query->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shift - Sistem PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }
        .btn-primary:hover {
            background-color: #3a56d4;
            border-color: #3a56d4;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Data Shift</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>
                        
                        <?php if ($shift): ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Siswa</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($shift['nama']) ?>" disabled>
                                <small class="text-muted">Tidak dapat mengubah nama siswa</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($shift['nis']) ?>" disabled>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($shift['tanggal']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" class="form-control" name="jam_mulai" value="<?= htmlspecialchars($shift['jam_mulai']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" class="form-control" name="jam_selesai" value="<?= htmlspecialchars($shift['jam_selesai']) ?>" required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_shift" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update
                                </button>
                                <a href="shift.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </form>
                        <?php else: ?>
                            <div class="alert alert-warning">Data tidak ditemukan</div>
                            <a href="shift.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>