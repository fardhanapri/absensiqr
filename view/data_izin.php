<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Set timezone sesuai lokasi (misal: Jakarta)
date_default_timezone_set('Asia/Jakarta');

$message = "";
$alert_type = "info";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nis = $_POST['nis'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $jam = date('H:i:s'); // Ambil jam REAL TIME saat admin submit

    // Validasi tanggal
    $dateObj = DateTime::createFromFormat('Y-m-d', $tanggal);
    $validDate = $dateObj && $dateObj->format('Y-m-d') === $tanggal;

    $today = new DateTime();
    $minDate = (clone $today)->modify('-30 days');
    $maxDate = (clone $today)->modify('+30 days');

    if (!$validDate) {
        $message = "Format tanggal tidak valid. Gunakan format YYYY-MM-DD";
        $alert_type = "danger";
    } elseif ($dateObj < $minDate || $dateObj > $maxDate) {
        $message = "Tanggal di luar range! Maksimal ±30 hari dari hari ini (" . $today->format('d/m/Y') . ")";
        $alert_type = "danger";
    } else {
        // Ambil data siswa
        $stmt = $db->prepare("SELECT nama FROM siswa WHERE nis = ?");
        $stmt->bind_param("s", $nis);
        $stmt->execute();
        $stmt->bind_result($nama);
        $stmt->fetch();
        $stmt->close();

        if ($nama) {
            // Mulai transaksi database
            $db->begin_transaction();
            
            try {
                // 1. Cek dulu apakah sudah ada data untuk NIS dan tanggal ini
                $check = $db->prepare("SELECT id FROM izin WHERE nis = ? AND tanggal = ?");
                $check->bind_param("ss", $nis, $tanggal);
                $check->execute();
                $check->store_result();
                
                if ($check->num_rows > 0) {
                    $message = "Data izin untuk siswa ini pada tanggal tersebut sudah ada";
                    $alert_type = "warning";
                } else {
                    // 2. Simpan ke tabel izin (TANPA jam)
                    $query = $db->prepare("INSERT INTO izin (nis, nama, keterangan, tanggal) VALUES (?, ?, ?, ?)");
                    $query->bind_param("ssss", $nis, $nama, $keterangan, $tanggal);
                    $query->execute();
                    
                    // 3. Simpan ke tabel absensi/absensi_history DENGAN jam realtime
                    if ($tanggal == date('Y-m-d')) {
                        // Untuk hari ini - update jika sudah ada
                        $query = $db->prepare("INSERT INTO absensi (nis, nama, tanggal, jam, status) 
                                            VALUES (?, ?, ?, ?, ?)
                                            ON DUPLICATE KEY UPDATE 
                                            jam = VALUES(jam), 
                                            status = VALUES(status)");
                    } else {
                        // Untuk tanggal lain
                        $query = $db->prepare("INSERT INTO absensi_history (nis, nama, tanggal, jam, status) 
                                            VALUES (?, ?, ?, ?, ?)");
                    }
                    $query->bind_param("sssss", $nis, $nama, $tanggal, $jam, $keterangan);
                    $query->execute();
                    
                    $db->commit();
                    $message = "Data izin berhasil disimpan! Jam dicatat: $jam";
                    $alert_type = "success";
                    
                    // Reset form tapi tetap pertahankan tanggal hari ini
                    echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            document.getElementById('form-izin').reset();
                            document.getElementById('tanggal').value = '".date('Y-m-d')."';
                        });
                    </script>";
                }
            } catch (Exception $e) {
                $db->rollback();
                $message = "Gagal menyimpan: " . $e->getMessage();
                $alert_type = "danger";
            }
        } else {
            $message = "NIS tidak ditemukan dalam database";
            $alert_type = "danger";
        }
    }
}

$siswa = $db->query("SELECT nis, nama FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Absensi PKL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  
  <style>
    :root {
      --primary: #2c3e50;
      --secondary: #34495e;
      --accent: #3498db;
      --success: #27ae60;
      --warning: #f39c12;
      --danger: #e74c3c;
      --info: #2980b9;
      --light: #ecf0f1;
      --dark: #2c3e50;
      --sidebar-width: 280px;
      --sidebar-bg: #2c3e50;
      --sidebar-color: #ecf0f1;
      --sidebar-hover: #34495e;
      --sidebar-active: #3498db;
      --sidebar-border: #34495e;
      --sidebar-header-bg: #1a2530;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      color: #333;
      overflow-x: hidden;
    }
    
    /* Mobile Top Bar - Only shows on mobile */
    .mobile-top-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 1100;
      display: flex;
      align-items: center;
      padding: 0 15px;
      justify-content: space-between;
    }
    
    .mobile-menu-btn {
      background: none;
      border: none;
      font-size: 20px;
      color: var(--secondary);
      padding: 10px;
    }
    
    .mobile-top-title {
      font-weight: 600;
      font-size: 18px;
    }
    
    .mobile-user-profile {
      display: flex;
      align-items: center;
    }
    
    .mobile-user-profile img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
    }
    
    /* Sidebar Modern Styles - Professional Version */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: var(--sidebar-width);
      background: var(--sidebar-bg);
      color: var(--sidebar-color);
      padding: 0;
      overflow-y: auto;
      z-index: 1000;
      transform: translateX(-100%);
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
      border-right: 1px solid var(--sidebar-border);
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
    }

    .sidebar.show {
      transform: translateX(0);
    }

    /* Sidebar Header */
    .sidebar-header {
      padding: 25px 20px;
      background-color: var(--sidebar-header-bg);
      border-bottom: 1px solid var(--sidebar-border);
      text-align: center;
      margin-bottom: 15px;
    }

    .sidebar-header h4 {
      font-weight: 700;
      margin-bottom: 0;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      color: white;
    }

    .sidebar-header h4 img {
      height: 40px;
      width: 40px;
      border-radius: 8px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .sidebar-header h4:hover img {
      transform: rotate(5deg) scale(1.05);
    }

    /* Navigation Items */
    .sidebar-nav {
      padding: 0 15px;
      flex-grow: 1;
    }

    .sidebar a {
      display: flex;
      color: var(--sidebar-color);
      padding: 14px 16px;
      margin-bottom: 8px;
      border-radius: 8px;
      transition: all 0.3s ease;
      text-decoration: none;
      font-weight: 500;
      align-items: center;
      position: relative;
      overflow: hidden;
      background: transparent;
      border: none;
      opacity: 0.8;
    }

    .sidebar a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transition: left 0.5s;
    }

    .sidebar a:hover::before {
      left: 100%;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: var(--sidebar-hover);
      color: white;
      transform: translateX(5px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
      opacity: 1;
    }

    .sidebar a.active {
      background: linear-gradient(90deg, var(--accent), rgba(52, 152, 219, 0.7));
      color: white;
      font-weight: 600;
      opacity: 1;
      border-left: 4px solid white;
    }

    .sidebar a i {
      width: 24px;
      text-align: center;
      font-size: 18px;
      margin-right: 12px;
      color: #bdc3c7;
      transition: all 0.3s ease;
    }

    .sidebar a:hover i,
    .sidebar a.active i {
      color: white;
      transform: scale(1.1);
    }

    /* Submenu styling */
    .sidebar .nav-item {
      margin-bottom: 5px;
    }

    .sidebar .nav-link {
      padding: 12px 15px;
      border-radius: 6px;
    }

    /* Logout Button */
    .sidebar-logout {
      margin-top: auto;
      padding: 20px 15px;
      border-top: 1px solid var(--sidebar-border);
    }

    .sidebar-logout a {
      background-color: rgba(231, 76, 60, 0.2);
      color: #e74c3c;
      border: 1px solid rgba(231, 76, 60, 0.3);
      justify-content: center;
      font-weight: 600;
    }

    .sidebar-logout a:hover {
      background-color: rgba(231, 76, 60, 0.3);
      color: #ff6b6b;
      transform: none;
    }

    /* Badge for notifications */
    .sidebar-badge {
      background-color: var(--accent);
      color: white;
      font-size: 10px;
      padding: 2px 6px;
      border-radius: 10px;
      margin-left: auto;
      font-weight: bold;
    }

    /* Scrollbar Styling */
    .sidebar::-webkit-scrollbar {
      width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
      background: rgba(0, 0, 0, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: #34495e;
      border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
      background: #2c3e50;
    }

    /* Collapsible submenu */
    .submenu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      padding-left: 20px;
    }

    .submenu.show {
      max-height: 500px;
    }

    .submenu a {
      font-size: 0.9rem;
      padding: 10px 15px;
      margin-bottom: 5px;
      background-color: rgba(255, 255, 255, 0.05);
    }

    .has-submenu > a::after {
      content: '\f107';
      font-family: 'Font Awesome 5 Free';
      font-weight: 900;
      margin-left: auto;
      transition: transform 0.3s;
    }

    .has-submenu.active > a::after {
      transform: rotate(180deg);
    }

    /* Responsive adjustments */
    @media (min-width: 992px) {
      .sidebar {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: var(--sidebar-width);
      }
    }
        
        /* Main Content */
        .main-content {
            margin-left: 0;
            padding: 20px;
            padding-top: 80px;
            transition: all 0.3s ease;
        }
        
        /* Form Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .card-header {
            background-color: var(--primary);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 500;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ddd;
        }
        
        .btn-submit {
            background-color: var(--success);
            border: none;
            padding: 10px 20px;
            font-weight: 500;
        }
        
        /* Responsive Styles */
        @media (min-width: 992px) {
            .sidebar {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: var(--sidebar-width);
                padding-top: 20px;
            }
            
            .mobile-top-bar {
                display: none;
            }
        }
        
        @media (max-width: 576px) {
            .card-header {
                padding: 15px;
            }
            
            .form-control, .form-select {
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Top Bar (Only visible on mobile) -->
  <div class="mobile-top-bar">
    <button class="mobile-menu-btn" id="mobileMenuBtn">
      <i class="fas fa-bars"></i>
    </button>
    <div class="mobile-top-title">Izin/Sakit</div>
    <div class="mobile-user-profile">
      <img src="https://ui-avatars.com/api/?name=Admin&background=3498db&color=fff" alt="Admin">
    </div>
  </div>

  <!-- Sidebar Navigation -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <h4>
        <img src="../assets/img/logo.webp" alt="Logo">
        <span>Absensi PKL</span>
      </h4>
    </div>
    
    <div class="sidebar-nav">
      <a href="dashboard.php" class="active">
        <i class="fas fa-home"></i> 
        <span>Dashboard</span>
      </a>
      
      <a href="data_absensi.php">
        <i class="fas fa-database"></i> 
        <span>Data Absensi</span>
      </a>
      
      <div class="nav-item has-submenu">
        <a href="#" data-bs-toggle="collapse" data-bs-target="#izinSubmenu">
          <i class="fas fa-notes-medical"></i> 
          <span>Izin/Sakit</span>
        </a>
        <div class="submenu collapse" id="izinSubmenu">
          <a href="tambah_izin.php">Input Izin/Sakit</a>
          <a href="data_izin.php">Data Izin/Sakit</a>
        </div>
      </div>
      
      <a href="statistik.php">
        <i class="fas fa-chart-line"></i> 
        <span>Statistik</span>
      </a>
      
      <a href="rekap_bulanan.php">
        <i class="fas fa-calendar-alt"></i> 
        <span>Rekap Bulanan</span>
      </a>
      
      <div class="nav-item has-submenu">
        <a href="#" data-bs-toggle="collapse" data-bs-target="#dataSubmenu">
          <i class="fas fa-table"></i> 
          <span>Manajemen Data</span>
        </a>
        <div class="submenu collapse" id="dataSubmenu">
          <a href="input_omset.php">Input Omset</a>
          <a href="shift.php">Data Shift</a>
          <a href="cetak_qr.php">Data QR</a>
        </div>
      </div>
    </div>
    
    <div class="sidebar-logout">
      <a href="../controller/logout.php">
        <i class="fas fa-sign-out-alt"></i> 
        <span>Logout</span>
      </a>
    </div>
  </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">
                    <i class="fas fa-notes-medical me-2"></i>
                    Tambah Izin/Sakit
                </h3>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show" role="alert">
                    <strong><?= $message ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-plus-circle me-2"></i>
                    Formulir Izin/Sakit
                </div>
                <div class="card-body">
                    <form method="POST" id="form-izin">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label">Nama Siswa</label>
                                <select name="nis" id="nis" class="form-control select2" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php while ($row = $siswa->fetch_assoc()): ?>
                                        <option value="<?= $row['nis'] ?>"><?= $row['nama'] ?> (NIS: <?= $row['nis'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <select name="keterangan" id="keterangan" class="form-control" required>
                                    <option value="">-- Pilih Keterangan --</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" required 
                                       value="<?= date('Y-m-d') ?>"
                                       min="<?= date('Y-m-d', strtotime('-30 days')) ?>" 
                                       max="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-submit text-white">
                                <i class="fas fa-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Mobile Sidebar Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
      const mobileMenuBtn = document.getElementById('mobileMenuBtn');
      const sidebar = document.getElementById('sidebar');
      
      // Toggle sidebar on mobile menu button click
      mobileMenuBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        sidebar.classList.toggle('show');
      });
      
      // Close sidebar when clicking outside
      document.addEventListener('click', function() {
        if (sidebar.classList.contains('show')) {
          sidebar.classList.remove('show');
        }
      });
      
      // Prevent sidebar from closing when clicking inside it
      sidebar.addEventListener('click', function(e) {
        e.stopPropagation();
      });
      
      // Handle submenu toggle
      const submenuToggles = document.querySelectorAll('.has-submenu > a');
      submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
          e.preventDefault();
          const target = this.getAttribute('data-bs-target');
          const submenu = document.querySelector(target);
          
          // Close other submenus
          document.querySelectorAll('.submenu').forEach(menu => {
            if (menu.id !== target.substring(1) && menu.classList.contains('show')) {
              menu.classList.remove('show');
              menu.previousElementSibling.classList.remove('active');
            }
          });
          
          // Toggle current submenu
          submenu.classList.toggle('show');
          this.parentElement.classList.toggle('active');
        });
      });
            
            // Initialize Select2
            $('.select2').select2({
                placeholder: "Pilih Siswa",
                allowClear: true
            });
            
            // Set default date picker
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
        });
    </script>
</body>
</html>