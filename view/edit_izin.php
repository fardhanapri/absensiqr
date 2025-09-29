<?php
// edit_izin.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';
session_start();

// Cek login - hanya admin yang boleh mengedit izin
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$error = '';
$success = '';
$izin = null;

// Ambil data izin berdasarkan ID
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $db->real_escape_string($_GET['id']);
    
    $query = "SELECT * FROM izin WHERE id = '$id'";
    $result = $db->query($query);
    
    if ($result && $result->num_rows > 0) {
        $izin = $result->fetch_assoc();
    } else {
        $error = "Data izin tidak ditemukan";
        // Redirect setelah 2 detik
        header("Refresh: 2; URL=data_izin.php");
    }
} else {
    $error = "ID izin tidak valid";
    // Redirect setelah 2 detik
    header("Refresh: 2; URL=data_izin.php");
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_izin'])) {
    $keterangan = $db->real_escape_string($_POST['keterangan']);
    $tanggal = $db->real_escape_string($_POST['tanggal']);
    $alasan = $db->real_escape_string($_POST['alasan']);
    $status = $db->real_escape_string($_POST['status']);
    
    // Validasi data
    if (empty($keterangan) || empty($tanggal) || empty($alasan) || empty($status)) {
        $error = "Semua field harus diisi";
    } else {
        $update_query = "UPDATE izin SET keterangan = '$keterangan', tanggal = '$tanggal', alasan = '$alasan', status = '$status' WHERE id = '$id'";
        
        if ($db->query($update_query)) {
            if ($db->affected_rows > 0) {
                $success = "Data izin berhasil diperbarui";
                // Refresh data
                $result = $db->query($query);
                $izin = $result->fetch_assoc();
            } else {
                $error = "Tidak ada perubahan data";
            }
        } else {
            $error = "Gagal memperbarui data: " . $db->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Izin/Sakit - Sistem PKL</title>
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
        .page-header {
            background: linear-gradient(to right, #4361ee, #3a56d4);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .admin-badge {
            background-color: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 10px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1><i class="fas fa-edit me-2"></i>Edit Data Izin/Sakit</h1>
                    <p class="lead">
                        Edit data izin/sakit siswa
                        <span class="admin-badge">Admin Mode</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-notes-medical me-2"></i>Form Edit Izin/Sakit</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>
                        
                        <?php if ($izin): ?>
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Siswa</label>
                                        <input type="text" class="form-control" value="<?= htmlspecialchars($izin['nama']) ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nis" class="form-label">NIS</label>
                                        <input type="text" class="form-control" value="<?= htmlspecialchars($izin['nis']) ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="keterangan" class="form-label">Jenis *</label>
                                        <select name="keterangan" class="form-select" required>
                                            <option value="Izin" <?= $izin['keterangan'] == 'Izin' ? 'selected' : '' ?>>Izin</option>
                                            <option value="Sakit" <?= $izin['keterangan'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal *</label>
                                        <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($izin['tanggal']) ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="alasan" class="form-label">Alasan *</label>
                                <textarea name="alasan" class="form-control" rows="3" required><?= htmlspecialchars($izin['alasan']) ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select name="status" class="form-select" required>
                                    <option value="Pending" <?= $izin['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Approved" <?= $izin['status'] == 'Approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="Rejected" <?= $izin['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_izin" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Data
                                </button>
                                <a href="data_izin.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Data Izin
                                </a>
                            </div>
                            
                            <div class="mt-3">
                                <small class="text-muted">* Field wajib diisi</small>
                            </div>
                        </form>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i> 
                                Data tidak ditemukan.
                                <br>Anda akan dialihkan ke halaman Data Izin dalam 2 detik.
                            </div>
                            <a href="data_izin.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Data Izin
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($izin): ?>
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Izin/Sakit</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Tanggal:</strong> <?= date('d F Y', strtotime($izin['tanggal'])) ?></p>
                                <p><strong>Jenis:</strong> <?= $izin['keterangan'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> 
                                    <?php 
                                    $status_class = '';
                                    switch ($izin['status']) {
                                      case 'Approved':
                                        $status_class = 'status-approved';
                                        break;
                                      case 'Rejected':
                                        $status_class = 'status-rejected';
                                        break;
                                      default:
                                        $status_class = 'status-pending';
                                    }
                                    ?>
                                    <span class="status-badge <?= $status_class ?>">
                                      <?= $izin['status'] ?>
                                    </span>
                                </p>
                                <p><strong>Dibuat pada:</strong> 
                                    <?= isset($izin['created_at']) ? date('d/m/Y H:i', strtotime($izin['created_at'])) : 'N/A' ?>
                                </p>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <p><strong>Alasan:</strong></p>
                                <div class="border p-3 rounded bg-light">
                                    <?= nl2br(htmlspecialchars($izin['alasan'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>