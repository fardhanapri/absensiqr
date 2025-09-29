<?php
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak QR Code Siswa - Satu per Halaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .qr-page {
            position: relative;
            page-break-after: always;
            text-align: center;
            padding: 100px 40px 60px;
            background: url('../assets/img/background.webp') no-repeat center;
            background-size: 350px;
            background-position: center;
        }

        .header-logo {
            position: absolute;
            top: 30px;
            left: 30px;
            width: 70px;
        }

        .footer-industri {
            font-size: 16px;
            color: #333;
            text-align: center;
            font-style: italic;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .qr-img {
            margin-top: 20px;
        }

        .qr-img img {
            width: 300px;
            height: 300px;
        }

        .nama {
            font-size: 26px;
            font-weight: bold;
            margin-top: 30px;
            color: #000;
        }

        .nis {
            font-size: 20px;
            margin-top: 5px;
            color: #444;
        }

        .no-print {
            margin: 20px;
            display: block;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

<h2 class="no-print">Cetak QR Code Siswa (Satu per Halaman)</h2>    
<button onclick="window.print()" class="no-print">🖨️ Cetak Sekarang</button>

<?php
$query = mysqli_query($db, "SELECT * FROM siswa ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($query)) {
    echo '<div class="qr-page">';
    echo '<img src="../assets/img/logo.webp" class="header-logo" alt="Logo">';
    echo '<div class="footer-industri">PT Aplikasi Dagang Teknologi</div>';
    echo '<div class="qr-img"><img src="../assets/img/qrcode/' . htmlspecialchars($row['qr_code']) . '" alt="QR Code"></div>';
    echo '<div class="nama">' . htmlspecialchars($row['nama']) . '</div>';
    echo '<div class="nis">NIS: ' . htmlspecialchars($row['nis']) . '</div>';
    echo '</div>';
}
?>

</body>
</html>
