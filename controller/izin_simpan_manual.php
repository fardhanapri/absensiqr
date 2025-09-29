<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nis = trim($_POST['nis'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $keterangan = strtolower(trim($_POST['keterangan'] ?? ''));

    if ($nama && $nis && $tanggal && in_array($keterangan, ['izin', 'sakit'])) {

        // Cek apakah siswa ada di database
        $stmtCek = $db->prepare("SELECT id FROM siswa WHERE nama = ? AND nis = ?");
        $stmtCek->bind_param("ss", $nama, $nis);
        $stmtCek->execute();
        $result = $stmtCek->get_result();
        $dataSiswa = $result->fetch_assoc();
        $stmtCek->close();

        if (!$dataSiswa) {
            header("Location: ../view/tambah_izin.php?error=Siswa tidak ditemukan");
            exit;
        }

        // Simpan ke tabel izin saja
        $stmt = $db->prepare("INSERT INTO izin (siswa_id, nama, nis, tanggal, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $dataSiswa['id'], $nama, $nis, $tanggal, $keterangan);
        $stmt->execute();
        $stmt->close();

        header("Location: ../view/tambah_izin.php?success=1");
        exit;

    } else {
        header("Location: ../view/tambah_izin.php?error=Input tidak lengkap atau keterangan tidak valid");
        exit;
    }
} else {
    header("Location: ../view/tambah_izin.php?error=Metode tidak valid");
    exit;
}
