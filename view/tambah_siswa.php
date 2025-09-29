<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $nis = trim($_POST['nis']);
    
    if ($nama === '' || $nis === '') {
        $message = "Nama dan NIS wajib diisi!";
    } else {
        // Cek apakah NIS sudah ada
        $stmt = $db->prepare("SELECT id FROM siswa WHERE nis = ?");
        $stmt->bind_param("s", $nis);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $message = "NIS sudah terdaftar!";
        } else {
            // Insert siswa baru
            $insert = $db->prepare("INSERT INTO siswa (nama, nis) VALUES (?, ?)");
            $insert->bind_param("ss", $nama, $nis);
            
            if ($insert->execute()) {
                $message = "Siswa berhasil ditambahkan!";
                
                // Optional: generate QR Code untuk siswa baru
                include '../vendor/phpqrcode/qrlib.php';
                $folder = '../assets/qr/';
                if (!file_exists($folder)) mkdir($folder, 0777, true);
                
                $file = $folder . $nis . '.png';
                QRcode::png($nis, $file, QR_ECLEVEL_L, 4);
                
                $update = $db->prepare("UPDATE siswa SET qr_code = ? WHERE nis = ?");
                $update->bind_param("ss", $file, $nis);
                $update->execute();
                
                $nama = $nis = ''; // reset form
            } else {
                $message = "Gagal menambahkan siswa: " . $db->error;
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Tambah Siswa Baru</h3>
    
    <?php if($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($nis ?? '') ?>" required>
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="data_siswa.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
