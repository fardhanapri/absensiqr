<?php
include '../config/db.php';
session_start();

// Cek login - untuk admin dan siswa
if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    header("Location: login.php");
    exit;
}

// Tentukan role pengguna
$is_admin = isset($_SESSION['admin']);
$user_role = $is_admin ? 'admin' : 'siswa';

// Dapatkan nama pengguna
if ($is_admin) {
    $nama_pengguna = $_SESSION['admin']['nama'] ?? 'Admin';
} else {
    $nis_siswa = $_SESSION['siswa']['nis'];
    $query_siswa = $db->query("SELECT nama FROM siswa WHERE nis = '$nis_siswa'");
    $siswa_data = $query_siswa->fetch_assoc();
    $nama_pengguna = $siswa_data['nama'] ?? 'Siswa';
}

// Ambil data shift
if ($is_admin) {
    // Admin bisa melihat semua shift
    $query = $db->query("
        SELECT shift.*, siswa.nama 
        FROM shift 
        JOIN siswa ON shift.nis = siswa.nis 
        ORDER BY shift.tanggal DESC, shift.jam_mulai ASC
    ");
} else {
   // Siswa hanya bisa melihat shift miliknya
    $nis_siswa = $_SESSION['siswa']['nis'];
    $query = $db->query("
        SELECT shift.*, siswa.nama 
        FROM shift 
        JOIN siswa ON shift.nis = siswa.nis 
        WHERE shift.nis = '$nis_siswa'
        ORDER BY shift.tanggal DESC, shift.jam_mulai ASC
    ");
}

$shifts = $query->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Shift Siswa - Sistem PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --accent: #4895ef;
      --success: #4cc9f0;
      --warning: #f72585;
      --danger: #e63946;
      --info: #560bad;
      --light: #f8f9fa;
      --dark: #212529;
      --sidebar-width: 280px;
      --sidebar-bg: #1e1e2d;
      --sidebar-color: #cdcdde;
      --sidebar-hover: #2d2d40;
      --sidebar-active: #3699ff;
      --sidebar-border: #2d2d40;
      --sidebar-header-bg: #1a1a27;
      --card-bg: #ffffff;
      --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      --text-primary: #181c32;
      --text-secondary: #5e6278;
      --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
      --gradient-success: linear-gradient(135deg, #4cc9f0 0%, #3a0ca3 100%);
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f8fa;
      color: var(--text-primary);
      overflow-x: hidden;
    }
    
    /* Loading Indicator */
    #loadingIndicator {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.8);
      z-index: 9999;
      display: none;
      justify-content: center;
      align-items: center;
    }
    
    /* Mobile Top Bar - Only shows on mobile */
    .mobile-top-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: white;
      box-shadow: 0 2px 15px rgba(0,0,0,0.1);
      z-index: 1100;
      display: flex;
      align-items: center;
      padding: 0 15px;
      justify-content: space-between;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    
    .mobile-menu-btn {
      background: none;
      border: none;
      font-size: 20px;
      color: var(--secondary);
      padding: 10px;
      cursor: pointer;
    }
    
    .mobile-top-title {
      font-weight: 600;
      font-size: 18px;
      color: var(--text-primary);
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
      border: 2px solid var(--accent);
    }
    
    .admin-badge {
      background: var(--gradient-primary);
      color: white;
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      margin-left: 8px;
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

    /* Responsive adjustments */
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


        /* Main Content */
        .main-content {
            margin-left: 0;
            padding: 20px;
            padding-top: 80px;
            transition: all 0.3s ease;
        }

        /* Mobile Top Bar - Tampil hanya di mobile */
        .mobile-top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
            color: var(--primary);
            padding: 10px;
        }
        
        .mobile-top-title {
            font-weight: 600;
            font-size: 18px;
            color: var(--primary);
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

        /* Overlay untuk mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
        }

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
            
            .sidebar-overlay {
                display: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }
            
            .mobile-top-bar {
                display: flex;
            }
        }

        /* Modern Card Design - Formal Style */
        .card-modern {
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .card-header-modern {
            background: var(--primary);
            color: white;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .card-body-modern {
            padding: 25px;
        }

        /* Table Styles - Formal */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table-modern th {
            background-color: #f8f9fa;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
            border-bottom: 2px solid #e9ecef;
            font-size: 14px;
        }
        
        .table-modern td {
            padding: 16px 20px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
            font-size: 14px;
        }
        
        .table-modern tr:last-child td {
            border-bottom: none;
        }
        
        .table-modern tr {
            transition: background-color 0.2s ease;
        }
        
        .table-modern tr:hover {
            background-color: #f8f9fa;
        }

        /* Button Styles - Formal */
        .btn-primary-modern {
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary-modern:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-1px);
        }

        /* Status Badges - Formal */
        .badge-status {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .badge-upcoming {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .badge-completed {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Content Header */
        .content-header {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Stats Cards - Formal */
        .stat-card {
            border-left: 4px solid;
            padding: 20px;
            margin-bottom: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            height: 100%;
            transition: transform 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card.primary { border-color: var(--primary); }
        .stat-card.success { border-color: var(--success); }
        .stat-card.info { border-color: var(--secondary); }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--primary);
        }

        .stat-title {
            font-size: 14px;
            color: 6c757d;
            font-weight: 500;
        }

        .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            opacity: 0.2;
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .empty-state h4 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #495057;
        }
        
        .empty-state p {
            font-size: 14px;
            margin-bottom: 20px;
            color: #6c757d;
        }

        /* Floating Action Button */
        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--secondary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
            z-index: 99;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 20px;
        }
        
        .floating-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(52, 152, 219, 0.4);
            color: white;
        }

        /* Date highlight for current day */
        .current-date {
            background: var(--success);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 11px;
        }

        /* Animation */
        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        .animate-fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
                padding-top: 70px;
            }
            
            .card-body-modern {
                padding: 20px;
            }
            
            .card-header-modern {
                padding: 15px 20px;
                font-size: 16px;
            }
            
            .table-modern th, 
            .table-modern td {
                padding: 12px 15px;
            }

            .content-header {
                padding: 15px;
            }

            .page-title {
                font-size: 20px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-number {
                font-size: 20px;
            }
            
            .floating-btn {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 18px;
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
    <div class="mobile-top-title">Siswa Shift</div>
    <div class="mobile-user-profile">
      <img src="https://ui-avatars.com/api/?name=<?= urlencode($nama_pengguna) ?>&background=3498db&color=fff" alt="User">
    </div>
  </div>  

<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar Navigation -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <h4>
        <img src="../assets/img/logo.webp" alt="Logo">
        <span>Absensi PKL</span>
      </h4>
    </div>
      
      <a href="siswa_absen.php">
        <i class="fas fa-database"></i> 
        <span>Data Absensi</span>
      </a>

       <a href="siswa_shift.php" class="active">
        <i class="fas fa-database"></i> 
        <span>Input Shift</span>
      </a>

      <a href="siswa_izin.php">
        <i class="fas fa-database"></i> 
        <span>Input Izin</span>
      </a>

    <div class="sidebar-logout">
      <a href="../controller/logout.php">
        <i class="fas fa-sign-out-alt"></i> 
        <span>Logout</span>
      </a>
    </div>
  </div>

<!-- Floating Action Button -->
<a href="tambah_shift.php" class="floating-btn">
    <i class="fas fa-plus"></i>
</a>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <div class="animate-fade-up">
        <!-- Header -->
        <div class="content-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h1 class="page-title"><i class="fas fa-clock"></i> Data Shift Kerja</h1>
                <a href="tambah_shift.php" class="btn-primary-modern d-none d-md-inline-flex">
                    <i class="fas fa-plus-circle"></i> Tambah Shift Baru
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card primary">
                    <div class="stat-number"><?php echo count($shifts); ?></div>
                    <div class="stat-title">Total Shift</div>
                    <i class="fas fa-clock stat-icon"></i>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card success">
                    <div class="stat-number"><?php echo count($shifts); ?></div>
                    <div class="stat-title">Shift Aktif</div>
                    <i class="fas fa-check-circle stat-icon"></i>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card info">
                    <div class="stat-number"><?php echo $is_admin ? 'Admin' : 'Siswa'; ?></div>
                    <div class="stat-title">Role Pengguna</div>
                    <i class="fas fa-user-tag stat-icon"></i>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card-modern">
            <div class="card-header-modern">
                <div>
                    <i class="fas fa-list-alt me-2"></i> Daftar Shift Kerja
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark">Total: <?php echo count($shifts); ?></span>
                </div>
            </div>
            <div class="card-body-modern">
                <?php if (count($shifts) > 0): ?>
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Tanggal</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Durasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($shifts as $row): 
                                $start = new DateTime($row['jam_mulai']);
                                $end = new DateTime($row['jam_selesai']);
                                $duration = $start->diff($end);
                                $duration_str = $duration->format('%h jam %i menit');
                                
                                $is_today = date('Y-m-d') == $row['tanggal'];
                            ?>
                            <tr>
                                <td><strong><?= $no++ ?></strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama']) ?>&background=2c3e50&color=fff" alt="Avatar" width="36" height="36" class="rounded-circle">
                                        </div>
                                        <div class="flex-grow-1">
                                            <?= htmlspecialchars($row['nama']) ?>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="bg-light p-1 rounded"><?= htmlspecialchars($row['nis']) ?></code></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                        <?php if ($is_today): ?>
                                        <span class="current-date ms-2">Hari Ini</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><span class="badge-status badge-upcoming"><i class="fas fa-play-circle"></i> <?= htmlspecialchars($row['jam_mulai']) ?></span></td>
                                <td><span class="badge-status badge-completed"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($row['jam_selesai']) ?></span></td>
                                <td><span class="text-muted"><?= $duration_str ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h4>Belum ada data shift</h4>
                    <p>Mulai dengan menambahkan shift pertama Anda</p>
                    <a href="tambah_shift.php" class="btn-primary-modern">
                        <i class="fas fa-plus me-2"></i> Tambah Shift
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
});

// Event listener untuk resize window
window.addEventListener('resize', function() {
    if (window.innerWidth > 991.98 && sidebar.classList.contains('show')) {
        toggleSidebar();
    }
});

// Add animation to table rows
document.addEventListener('DOMContentLoaded', function() {
    const tableRows = document.querySelectorAll('.table-modern tbody tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
        row.classList.add('animate__animated', 'animate__fadeIn');
    });
});
</script>
</body>
</html>