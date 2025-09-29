<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil daftar siswa
$siswa_query = $db->query("SELECT nis, nama FROM siswa ORDER BY nama ASC");
$siswa = $siswa_query->fetch_all(MYSQLI_ASSOC);

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $tanggal = $_POST['tanggal'];

    $stmt = $db->prepare("INSERT INTO shift (nis, jam_mulai, jam_selesai, tanggal) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nis, $jam_mulai, $jam_selesai, $tanggal);

    if ($stmt->execute()) {
        header("Location: shift.php?success=1");
        exit;
    } else {
        $error = "Gagal menambahkan shift: " . $db->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Shift</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-4">Tambah Shift Siswa</h3>
    <a href="shift.php" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card shadow">
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Siswa</label>
                    <select name="nis" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php foreach($siswa as $row): ?>
                            <option value="<?= $row['nis'] ?>"><?= $row['nama'] ?> (<?= $row['nis'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Shift</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
