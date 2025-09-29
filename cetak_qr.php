<?php
include '../config/db.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Siswa - Satu per Halaman</title>
    <style>
        :root {
            --primary: #1a365d;
            --secondary: #2a4a7f;
            --accent: #d4af37;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #28a745;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            width: 100%;
        }
        
        .header h1 {
            color: var(--primary);
            font-size: 2.2rem;
            margin-bottom: 10px;
            font-weight: 600;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .header p {
            color: #6c757d;
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .controls {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        
        .btn-secondary:hover {
            background: #f8f9fa;
        }
        
        .cards-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
            width: 100%;
        }
        
        .id-card {
            width: 380px;
            height: 560px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .id-card.selected {
            outline: 3px solid var(--accent);
            outline-offset: 3px;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 25px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 60%);
            transform: rotate(30deg);
        }
        
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border: 3px solid var(--accent);
            position: relative;
            z-index: 2;
        }
        
        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 2;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .card-body {
            padding: 30px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .qr-container {
            width: 240px;
            height: 240px;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }
        
        .qr-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .student-info {
            text-align: center;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .student-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 2px dashed #e9ecef;
        }
        
        .student-nis {
            font-size: 18px;
            color: #495057;
            background: #f8f9fa;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 600;
            border: 1px solid #e9ecef;
            margin-bottom: 15px;
        }
        
        .card-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .footer-text {
            font-size: 14px;
            color: #6c757d;
            font-style: italic;
        }
        
        .card-watermark {
            position: absolute;
            bottom: 120px;
            right: 20px;
            opacity: 0.03;
            font-size: 80px;
            font-weight: bold;
            color: var(--primary);
            transform: rotate(-30deg);
            user-select: none;
            pointer-events: none;
        }
        
        .card-id {
            position: absolute;
            bottom: 30px;
            left: 30px;
            font-size: 12px;
            color: #adb5bd;
        }
        
        .card-strip {
            height: 30px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
            margin-bottom: 20px;
        }
        
        .scan-instruction {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #6c757d;
            font-style: italic;
            margin-bottom: 20px;
        }
        
        /* Untuk mode print */
        @media print {
            @page {
                size: A4;
                margin: 0;
            }
            
            body, html {
                width: 100%;
                height: 100%;
                margin: 0;
                padding: 0;
                background: white;
            }
            
            .header, .controls {
                display: none;
            }
            
            .cards-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                gap: 0;
            }
            
            .id-card {
                width: 380px;
                height: 560px;
                border-radius: 16px;
                box-shadow: none;
                border: 1px solid #ddd;
                page-break-after: always;
                margin: 0 auto;
                position: relative;
                top: auto;
                left: auto;
                transform: none !important;
            }
            
            /* Menghilangkan efek khusus untuk cetak */
            .id-card:hover {
                transform: none !important;
            }
        }
        
        @media (max-width: 768px) {
            .cards-container {
                gap: 20px;
            }
            
            .id-card {
                width: 100%;
                max-width: 380px;
            }
            
            .controls {
                flex-direction: column;
                align-items: center;
            }
            
            /* Untuk cetak di mobile */
            @media print {
                .id-card {
                    width: 90%;
                    max-width: 380px;
                    height: auto;
                    min-height: 560px;
                }
                
                .qr-container {
                    width: 200px;
                    height: 200px;
                }
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kartu Absensi QR Code Siswa</h1>
        <p>Cetak kartu identitas siswa dengan kode QR untuk keperluan absensi digital</p>
    </div>
    
    <div class="controls">
        <button onclick="printAllCards()" class="btn btn-primary">
            Cetak Semua Kartu
        </button>
        <button onclick="printSingleCard()" class="btn btn-primary">
            Cetak Satu Kartu (Dipilih)
        </button>
        <button onclick="window.history.back()" class="btn btn-secondary">
            Kembali
        </button>
    </div>

    <div class="cards-container">
        <?php
        $query = mysqli_query($db, "SELECT * FROM siswa ORDER BY id ASC");
        while ($row = mysqli_fetch_assoc($query)) {
            echo '
            <div class="id-card" id="card-'.htmlspecialchars($row['id']).'">
                <div class="card-header">
                    <div class="logo-container">
                        <div class="logo">
                            <img src="../assets/img/logo.webp" alt="Logo Sekolah">
                        </div>
                    </div>
                    <div class="company-name">PT Aplikasi Dagang Teknologi</div>
                    <div class="card-title">KARTU IDENTITAS SISWA & ABSENSI</div>
                </div>
                
                <div class="card-strip"></div>
                
                <div class="card-body">
                    <div class="qr-container">
                        <img src="../assets/img/qrcode/' . htmlspecialchars($row['qr_code']) . '" alt="QR Code">
                    </div>
                    
                    <div class="scan-instruction">Scan QR code untuk melakukan absensi</div>
                    
                    <div class="student-info">
                        <div class="student-name">' . htmlspecialchars($row['nama']) . '</div>
                        <div class="student-nis">NIS: ' . htmlspecialchars($row['nis']) . '</div>
                    </div>
                    
                    <div class="card-watermark">ABSENSI</div>
                    <div class="card-id">ID: ' . htmlspecialchars($row['id']) . '</div>
                </div>
                
                <div class="card-footer">
                    <div class="footer-text">Kartu ini merupakan identitas resmi untuk keperluan absensi dan akses sekolah</div>
                </div>
            </div>';
        }
        ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tambahkan efek hover pada kartu
            const cards = document.querySelectorAll('.id-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-10px)';
                    card.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
                
                // Tambahkan event click untuk memilih kartu
                card.addEventListener('click', function() {
                    cards.forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
        });
        
        // Fungsi untuk mencetak semua kartu
        function printAllCards() {
            const originalBodyStyle = document.body.style.cssText;
            
            // Atur body untuk cetakan
            document.body.style.display = 'block';
            document.body.style.background = 'white';
            document.body.style.padding = '0';
            document.body.style.margin = '0';
            
            window.print();
            
            // Setelah cetak, kembalikan style body
            setTimeout(() => {
                document.body.style.cssText = originalBodyStyle;
            }, 100);
        }
        
        // Fungsi untuk mencetak satu kartu yang dipilih
        function printSingleCard() {
            const selectedCard = document.querySelector('.id-card.selected');
            
            if (!selectedCard) {
                alert('Pilih satu kartu dengan mengkliknya terlebih dahulu');
                return;
            }
            
            // Simpan semua kartu
            const allCards = document.querySelectorAll('.id-card');
            const originalDisplay = [];
            const originalBodyStyle = document.body.style.cssText;
            
            // Simpan status display asli dan sembunyikan semua kartu
            allCards.forEach((card, index) => {
                originalDisplay[index] = card.style.display;
                card.style.display = 'none';
            });
            
            // Tampilkan hanya kartu yang dipilih
            selectedCard.style.display = 'block';
            
            // Atur body untuk cetakan
            document.body.style.display = 'flex';
            document.body.style.justifyContent = 'center';
            document.body.style.alignItems = 'center';
            document.body.style.height = '100vh';
            document.body.style.margin = '0';
            document.body.style.padding = '20px';
            document.body.style.background = 'white';
            
            // Cetak
            window.print();
            
            // Setelah cetak, kembalikan semua ke semula
            setTimeout(() => {
                allCards.forEach((card, index) => {
                    card.style.display = originalDisplay[index] || 'block';
                });
                
                // Kembalikan style body
                document.body.style.cssText = originalBodyStyle;
            }, 100);
        }
    </script>
</body>
</html>