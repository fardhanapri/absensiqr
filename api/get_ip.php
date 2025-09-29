<?php
// api/get-ip.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

function getExternalIP() {
    // Prioritaskan layanan yang biasanya memberikan hasil sama dengan whatismyipaddress.com
    $services = [
        'https://api.ipify.org',           // Sering digunakan dan reliable
        'https://icanhazip.com',           // Layanan populer
        'https://checkip.amazonaws.com',   // Layanan Amazon
        'https://ident.me',                // Layanan alternatif
        'https://ifconfig.me/ip',          // Layanan tambahan
        'https://ipecho.net/plain'         // Layanan tambahan
    ];
    
    // Coba setiap layanan secara berurutan
    foreach ($services as $service) {
        try {
            $options = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
                'http' => [
                    'timeout' => 5, // Timeout 5 detik
                    'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n"
                ]
            ];
            
            $context = stream_context_create($options);
            $ip = @file_get_contents($service, false, $context, 0, 100);
            
            if ($ip !== false) {
                $ip = trim($ip);
                // Validasi format IP
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        } catch (Exception $e) {
            continue;
        }
    }
    
    return false;
}

// Coba dapatkan IP
$ip = getExternalIP();

if ($ip) {
    echo json_encode([
        'success' => true, 
        'ip' => $ip,
        'timestamp' => date('Y-m-d H:i:s'),
        'source' => 'external_api'
    ]);
} else {
    // Fallback: coba dapatkan IP dari server (mungkin tidak akurat)
    $server_ip = $_SERVER['REMOTE_ADDR'] ?? 'Tidak dapat mendapatkan IP';
    
    echo json_encode([
        'success' => false, 
        'error' => 'Tidak dapat mendapatkan IP eksternal',
        'server_ip' => $server_ip,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}