<?php
include '../config/db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 40px;
        }
        h2 {
            color: #2c3e50;
        }
        table {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        td, th {
            vertical-align: middle !important;
            text-align: center;
        }
        a.btn-back {
            margin-bottom: 20px;
            display: inline-block;
            color: #fff;
            background-color: #2c3e50;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }
        a.btn-back:hover {
            background-color: #34495e;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4">Data Siswa</h2>
    <a href="dashboard.php" class="btn-back">&larr; Kembali ke Dashboard</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Lokasi (Lat, Lng)</th>
                <th>QR Code</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = $koneksi->query("SELECT * FROM siswa");
            while ($siswa = $query->fetch_assoc()) {
                echo "<tr>
                    <td>{$siswa['nis']}</td>
                    <td>{$siswa['nama']}</td>
                    <td>{$siswa['lokasi_lat']}, {$siswa['lokasi_lng']}</td>
                    <td><img src='../siswa_qr/{$siswa['nis']}.png' width='80'></td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
