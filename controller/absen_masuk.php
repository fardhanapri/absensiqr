<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR untuk Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        body {
            background-color: #f4f6f9;
        }
        .scanner {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="scanner text-center">
        <h4>Scan QR Code untuk Absen</h4>
        <div id="reader" style="width:100%; height: 400px;"></div>
        <p id="status" class="mt-3 text-muted">Mengaktifkan kamera...</p>
    </div>

    <script>
        let latitude = null;
        let longitude = null;

        // Ambil lokasi
        navigator.geolocation.getCurrentPosition(position => {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
        }, error => {
            document.getElementById("status").innerText = "Gagal mengambil lokasi!";
        });

        function kirimData(nis) {
            fetch('../controller/absen_masuk.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nis=${nis}&lat=${latitude}&lng=${longitude}`
            }).then(res => res.text()).then(msg => {
                document.getElementById("status").innerText = msg;
            });
        }

        function isInRadius(lat1, lon1, lat2, lon2, km) {
            function toRad(x) { return x * Math.PI / 180; }
            let R = 6371;
            let dLat = toRad(lat2 - lat1);
            let dLon = toRad(lon2 - lon1);
            let a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
            let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            let d = R * c;
            return d <= km;
        }

        const lokasiPKL = { lat: -6.200000, lng: 106.816666 }; // Ganti dengan lokasi PKL kamu

        const html5QrCode = new Html5Qrcode("reader");
        Html5Qrcode.getCameras().then(devices => {
            if (devices && devices.length) {
                html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: 250 },
                    (decodedText, decodedResult) => {
                        html5QrCode.stop();
                        if (isInRadius(latitude, longitude, lokasiPKL.lat, lokasiPKL.lng, 0.5)) {
                            kirimData(decodedText);
                        } else {
                            document.getElementById("status").innerText = "Kamu belum berada di lokasi PKL (radius 0.5 km)";
                        }
                    },
                    errorMessage => {
                        // ignore
                    }
                );
            }
        }).catch(err => {
            document.getElementById("status").innerText = "Kamera tidak ditemukan.";
        });
    </script>
</body>
</html>
