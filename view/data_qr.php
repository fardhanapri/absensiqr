<?php
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT nis, nama FROM siswa");
echo "<h2>Daftar QR Code Siswa</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>NIS</th><th>Nama</th><th>QR Code</th></tr>";
while ($s = mysqli_fetch_array($data)) {
    echo "<tr>
            <td>{$s['nis']}</td>
            <td>{$s['nama']}</td>
            <td><img src='../assets/qrcode/{$s['nis']}.png' width='100'></td>
         </tr>";
}
echo "</table>";
?>
