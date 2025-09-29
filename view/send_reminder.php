<?php
include '../config/db.php';
header('Content-Type: application/json');

$nis = isset($_GET['nis']) ? trim($_GET['nis']) : '';
if ($nis === '') {
  echo json_encode(['success' => false, 'message' => 'NIS tidak ditemukan']);
  exit;
}

// Contoh cek nama dari salah satu tabel (absensi hari ini dulu, fallback ke history)
$stmt = $db->prepare("SELECT nama FROM absensi WHERE nis = ? LIMIT 1");
$stmt->bind_param("s", $nis);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
  $stmt->close();
  $stmt = $db->prepare("SELECT nama FROM absensi_history WHERE nis = ? LIMIT 1");
  $stmt->bind_param("s", $nis);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
}
$stmt->close();

if ($row) {
  // Di sini kamu bisa integrasi WhatsApp/Email. Untuk sekarang, dummy sukses.
  echo json_encode(['success' => true, 'message' => 'Pengingat dikirim ke ' . $row['nama']]);
} else {
  echo json_encode(['success' => false, 'message' => 'Siswa tidak ditemukan']);
}
