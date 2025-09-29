<?php
session_start();
if (!isset($_SESSION['siswa'])) {
    header("Location: index.php");
    exit;
}

$siswa = $_SESSION['siswa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Sistem Absensi PKL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        .header {
            background-color: #3498db;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .header .logo {
            font-weight: bold;
            font-size: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
            cursor: pointer;
            transition: background 0.3s;
        }

        .sidebar-menu li:hover, 
        .sidebar-menu li.active {
            background-color: #34495e;
        }

        .sidebar-menu li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .content {
            flex: 1;
            padding: 20px;
            background-color: white;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .page-title {
            margin-bottom: 20px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #f4f4f4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Sistem Absensi PKL - Siswa</div>
        <div class="user-info">
            <span>Halo, <?php echo $siswa['nama']; ?> (<?php echo $siswa['nis']; ?>)</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li class="active" data-target="data-absensi"><a href="#">Data Absensi</a></li>
                <li data-target="input-shift"><a href="#">Input Shift</a></li>
            </ul>
        </div>

        <div class="content">
            <!-- Data Absensi Section -->
            <div id="data-absensi" class="content-section active">
                <h2 class="page-title">Data Absensi</h2>
                
                <?php
                // Contoh data absensi (dalam implementasi nyata, data ini akan diambil dari database)
                $absensi = [
                    ['tanggal' => date('Y-m-d', strtotime('-3 days')), 'jam_masuk' => '08:00', 'jam_keluar' => '16:00', 'status' => 'Hadir'],
                    ['tanggal' => date('Y-m-d', strtotime('-2 days')), 'jam_masuk' => '08:15', 'jam_keluar' => '16:30', 'status' => 'Hadir'],
                    ['tanggal' => date('Y-m-d', strtotime('-1 days')), 'jam_masuk' => '08:05', 'jam_keluar' => '15:45', 'status' => 'Hadir'],
                    ['tanggal' => date('Y-m-d'), 'jam_masuk' => '-', 'jam_keluar' => '-', 'status' => 'Belum Absen'],
                ];
                ?>
                
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($absensi as $absen): ?>
                        <tr>
                            <td><?php echo $absen['tanggal']; ?></td>
                            <td><?php echo $absen['jam_masuk']; ?></td>
                            <td><?php echo $absen['jam_keluar']; ?></td>
                            <td><?php echo $absen['status']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Input Shift Section -->
            <div id="input-shift" class="content-section">
                <h2 class="page-title">Input Shift Kerja</h2>
                
                <?php
                // Proses form input shift
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_shift'])) {
                    $tanggal = $_POST['tanggal'];
                    $jam_masuk = $_POST['jam_masuk'];
                    $jam_keluar = $_POST['jam_keluar'];
                    $keterangan = $_POST['keterangan'];
                    
                    // Validasi sederhana
                    if (!empty($tanggal) && !empty($jam_masuk) && !empty($jam_keluar)) {
                        $message = "Shift berhasil diinput! Tanggal: $tanggal, Jam: $jam_masuk - $jam_keluar";
                        $message_class = "alert-success";
                    } else {
                        $message = "Semua field harus diisi!";
                        $message_class = "alert-error";
                    }
                }
                ?>
                
                <?php if (isset($message)): ?>
                <div class="alert <?php echo $message_class; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>
                
                <form method="post" action="">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="jam_masuk">Jam Masuk</label>
                        <input type="time" id="jam_masuk" name="jam_masuk" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="jam_keluar">Jam Keluar</label>
                        <input type="time" id="jam_keluar" name="jam_keluar" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan">Keterangan (opsional)</label>
                        <input type="text" id="keterangan" name="keterangan" placeholder="Keterangan tambahan">
                    </div>
                    
                    <button type="submit" name="submit_shift" class="btn">Simpan Shift</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuItems = document.querySelectorAll('.sidebar-menu li');
            const contentSections = document.querySelectorAll('.content-section');
            
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    const target = this.getAttribute('data-target');
                    
                    // Update active menu
                    menuItems.forEach(m => m.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding content
                    contentSections.forEach(section => {
                        section.classList.remove('active');
                        if (section.id === target) {
                            section.classList.add('active');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>