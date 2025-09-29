<?php
include '../config/db.php';

date_default_timezone_set('Asia/Jakarta');
$today = new DateTime('2025-07-25');

$nis = $_GET['nis'] ?? '';

$nis_sekolah = ['10001', '10002', '10003'];

$query_siswa = mysqli_query($db, "SELECT * FROM siswa_pkl WHERE nis='$nis'");
$data_siswa = mysqli_fetch_assoc($query_siswa);

if (!$data_siswa) {
    echo "Siswa tidak ditemukan.";
    exit;
}

$jenjang = in_array($nis, $nis_sekolah) ? 'sekolah' : 'kuliah';

$nama     = $data_siswa['nama'];
$jurusan  = $data_siswa['jurusan'] ?? '-';
$sekolah  = $data_siswa['sekolah'] ?? '-';
$industri = $data_siswa['industri'] ?? '-';

$bulan = date('m');
$tahun = date('Y');
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

$mulai = new DateTime("$tahun-$bulan-01");
$akhir = new DateTime("$tahun-$bulan-$jumlah_hari");
    
$interval = new DateInterval('P1D');
$periode  = new DatePeriod($mulai, $interval, $akhir->modify('+1 day'));

// Ambil data absensi
$query_absensi = mysqli_query($db, "SELECT tanggal, jam, status FROM absensi WHERE nis='$nis' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
$absensi = [];
while ($row = mysqli_fetch_assoc($query_absensi)) {
    $absensi[$row['tanggal']] = $row;
}

// Ambil data izin/sakit
$query_izin = mysqli_query($db, "SELECT tanggal, jenis, keterangan FROM izin WHERE nis='$nis' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
$izin = [];
while ($row = mysqli_fetch_assoc($query_izin)) {
    $izin[$row['tanggal']] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kehadiran Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        h4 {
            text-align: center;
            margin: 2px 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }
        .info-table {
            margin-top: 10px;
            margin-bottom: 5px;
            width: 100%;
        }
        .info-table td {
            border: none;
            padding: 2px 4px;
        }
        td.text-left {
            text-align: left;
        }
        td.paraf {
            height: 22px;
        }
        .hadir { color: green; font-weight: bold; }
        .terlambat { color: orange; font-weight: bold; }
        .bolos { color: red; font-weight: bold; }
        .izin { color: blue; font-weight: bold; }
        .sakit { color: purple; font-weight: bold; }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0.5cm;
            }
            body {
                zoom: 90%;
                margin: 0;
                padding: 0;
            }
            .table {
                font-size: 11px; 
            }
            p, td, th {
                font-size: 11px !important;
            }
            .no-print {
                display: none !important; 
            }
        }
    </style>
</head>
<body>
    <div style="text-align: right; margin: 20px;" class="no-print">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Cetak / Print Laporan
        </button>
    </div>

    <?php if ($jenjang == 'kuliah'): ?>
        <div style="text-align: center;">
            <h4>POLITEKNIK NEGERI INDRAMAYU</h4>
            <h4>DAFTAR HADIR MAHASISWA – PROGRAM MAGANG INDUSTRI</h4>
            <h4>TAHUN AKADEMIK 2025/2026</h4>
        </div>
    <?php endif; ?>

    <table class="info-table">
        <tr><td width="28%">NIS / Nama</td><td>: <?= $nis ?> / <?= $nama ?></td></tr>
        <tr><td>Jurusan</td><td>: <?= $jurusan ?></td></tr>
        <tr><td>Sekolah / Kampus</td><td>: <?= $sekolah ?></td></tr>
        <tr><td>Industri</td><td>: <?= $industri ?></td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari / Tanggal</th>
                <th>H</th>
                <th>I</th>
                <th>S</th>
                <th>B</th>
                <th>T</th>
                <th>Ket.</th>
                <th>Paraf Pembimbing Lapangan</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $total_hadir = 0;
        $total_izin = 0;
        $total_sakit = 0;
        $total_bolos = 0;
        $total_terlambat = 0;
        
        foreach ($periode as $tanggal) {
            $tgl = $tanggal->format('Y-m-d');
            $hari_en = $tanggal->format('l');
            $hari_id = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            if ($hari_en == 'Sunday') continue; 
            $hari = $hari_id[$hari_en];
            $indo = $tanggal->format('d M Y');
            
            // Inisialisasi variabel status
            $hadir = '';
            $izin = '';
            $sakit = '';
            $bolos = '';
            $terlambat = '';
            $keterangan = '';
            
            // Cek data absensi
            if (isset($absensi[$tgl])) {
                if ($absensi[$tgl]['status'] == 'tepat waktu') {
                    $hadir = '✓';
                    $total_hadir++;
                } elseif ($absensi[$tgl]['status'] == 'terlambat') {
                    $terlambat = '✓';
                    $total_terlambat++;
                    $keterangan = 'Terlambat ' . $absensi[$tgl]['jam'];
                }
            } 
            // Cek data izin/sakit
            elseif (isset($izin[$tgl])) {
                if ($izin[$tgl]['jenis'] == 'izin') {
                    $izin = '✓';
                    $total_izin++;
                    $keterangan = $izin[$tgl]['keterangan'];
                } elseif ($izin[$tgl]['jenis'] == 'sakit') {
                    $sakit = '✓';
                    $total_sakit++;
                    $keterangan = $izin[$tgl]['keterangan'];
                }
            }
            // Jika tidak ada data sama sekali (dianggap alfa)
            else {
                $bolos = '✗';
                $total_bolos++;
            }
            
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td class='text-left'>$hari / $indo</td>";
            echo "<td class='hadir'>$hadir</td>";
            echo "<td class='izin'>$izin</td>";
            echo "<td class='sakit'>$sakit</td>";
            echo "<td class='bolos'>$bolos</td>";
            echo "<td class='terlambat'>$terlambat</td>";
            echo "<td>$keterangan</td>";
            echo "<td class='paraf'></td>";
            echo "</tr>";
            
            $no++;
        }
        ?>
        <tr>
            <td colspan="2"><b>Total</b></td>
            <td><b><?= $total_hadir ?></b></td>
            <td><b><?= $total_izin ?></b></td>
            <td><b><?= $total_sakit ?></b></td>
            <td><b><?= $total_bolos ?></b></td>
            <td><b><?= $total_terlambat ?></b></td>
            <td colspan="2"></td>
        </tr>
        </tbody>
    </table>

    <p style="margin-top: 10px; font-size: 11px;">
        <b>Catatan:</b><br>
        ✓ = Hadir, I = Ijin, S = Sakit, ✗ = Bolos/Alfa, T = Terlambat<br>
        - Bagi yang Ijin atau Sakit, harap konfirmasi ke Pembimbing Magang / Industri.
        <?php if (in_array($nis, ['10004','10005','10006','10007','10008','10009','10010'])): ?>
        <br>- Kirim salinan daftar hadir mingguan/bulanan ke dosen pembimbing.
        <?php endif; ?>
    </p>

    <p style="text-align: right; margin-top: 30px; font-size: 11px;">
        Bandung, <?= date('d F Y') ?><br>
        Pembimbing Industri<br><br><br> 
        <b>Agam Gusriyandi, S.T</b><br>
        CTO PT. Aplikasi Dagang Teknologi
    </p>
</body>
</html>