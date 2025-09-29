<?php
include '../config/db.php';
session_start();

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil data shift
$query = $db->query("
    SELECT shift.*, siswa.nama 
    FROM shift 
    JOIN siswa ON shift.nis = siswa.nis 
    ORDER BY shift.tanggal DESC, shift.jam_mulai ASC
");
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
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --primary-dark: #3a56d4;
            --secondary: #2c3e50;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #343a40;
            --sidebar-width: 250px;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #333;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: var(--secondary);
            color: white;
            padding: 20px;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 30px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar h4 img {
            height: 40px;
        }
        
        .sidebar a {
            display: block;
            color: #b0bec5;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: all 0.3s;
            text-decoration: none;
            font-weight: 500;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar a i {
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .content {
            margin-left: var(--sidebar-width);
            padding: 80px 30px 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Modern Card Design */
        .card-custom {
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .card-header-custom {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-body-custom {
            padding: 25px;
        }

        /* Table Styles */
        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-custom th {
            background-color: #f1f5f9;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--secondary);
            border-bottom: 2px solid #e2e8f0;
        }
        
        .table-custom td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .table-custom tr:last-child td {
            border-bottom: none;
        }
        
        .table-custom tr:hover {
            background-color: #f8fafc;
        }

        /* Button Styles */
        .btn-custom {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
        }

        /* Top Bar */
        .top-bar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 60px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            z-index: 100;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
        }
        
        .top-bar .search-box {
            width: 300px;
            position: relative;
        }
        
        .top-bar .search-box input {
            padding-left: 35px;
            border-radius: 20px;
            border: 1px solid #ddd;
        }
        
        .top-bar .search-box i {
            position: absolute;
            left: 12px;
            top: 10px;
            color: #aaa;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-profile img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Mobile Top Bar */
        .mobile-top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1100;
            display: none;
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
            color: var(--secondary);
        }

        /* Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            backdrop-filter: blur(2px);
        }

        /* Status Badges */
        .badge-active {
            background-color: #10b981;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-inactive {
            background-color: #ef4444;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
                padding-top: 60px;
            }
            
            .top-bar {
                display: none;
            }
            
            .mobile-top-bar {
                display: flex;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            .table-responsive-custom {
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
            .card-body-custom {
                padding: 15px;
            }
            
            .card-header-custom {
                padding: 15px 20px;
                font-size: 16px;
            }
            
            .btn-custom, .btn-outline-custom {
                padding: 8px 15px;
                font-size: 14px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade {
            animation: fadeIn 0.4s ease-out forwards;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }
        
        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #cbd5e1;
        }
        
        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Mobile Top Bar -->
<div class="mobile-top-bar">
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>
    <div class="mobile-top-title">Data Shift</div>
    <div class="user-profile">
        <img src="https://ui-avatars.com/api/?name=Admin&background=3498db&color=fff" alt="User">
    </div>
</div>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Top Bar -->
<div class="top-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Search...">    
    </div>
    <div class="user-profile">
        <img src="https://ui-avatars.com/api/?name=Admin&background=3498db&color=fff" alt="User">
        <span>Admin</span>
    </div>
</div>

<!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>
            <img src="../assets/img/logo.webp" alt="Logo">
            <span>Absensi PKL</span>
        </h4>
        <a href="siswa_absen.php"><i class="fas fa-database"></i> <span>Data Absensi</span></a>
        <a href="siswa_shift.php" class="active"><i class="fas fa-clock"></i> <span>Input Shift</span></a>
        <a href="../controller/logout.php" class="mt-5"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>
<!-- Main Content -->
<div class="content">
    <div class="animate-fade">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <i class="fas fa-clock me-2"></i> Data Shift Siswa
                </div>
                <a href="shift_tambah.php" class="btn-outline-custom">
                    <i class="fas fa-plus"></i> Tambah Shift
                </a>
            </div>
            <div class="card-body-custom">
                <?php if (count($shifts) > 0): ?>
                <div class="table-responsive-custom">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Tanggal</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($shifts as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['nis']) ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($row['jam_mulai']) ?></td>
                                <td><?= htmlspecialchars($row['jam_selesai']) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="shift_edit.php?id=<?= $row['id'] ?>" class="btn-outline-custom btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../controller/shift_hapus.php?id=<?= $row['id'] ?>" class="btn-outline-custom btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-clock"></i>
                    <p>Belum ada data shift</p>
                    <a href="shift_tambah.php" class="btn-custom">
                        <i class="fas fa-plus me-2"></i> Tambah Shift Pertama
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile menu toggle
const sidebar = document.getElementById('sidebar');
const mobileBtn = document.getElementById('mobileMenuBtn');
const overlay = document.getElementById('sidebarOverlay');

function toggleSidebar() {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
}

mobileBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    toggleSidebar();
});

overlay.addEventListener('click', function() {
    toggleSidebar();
});

// Close sidebar when clicking a link
document.querySelectorAll('.sidebar a').forEach(link => {
    link.addEventListener('click', function() {
        if (window.innerWidth <= 992) {
            toggleSidebar();
        }
    });
});

// Close sidebar when window is resized to desktop size
window.addEventListener('resize', function() {
    if (window.innerWidth > 992 && sidebar.classList.contains('show')) {
        toggleSidebar();
    }
});
</script>
</body>
</html>