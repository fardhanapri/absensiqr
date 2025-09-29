<?php
// api/fallback-ip.php
// Fallback method untuk mendapatkan IP

// Method 1: Gunakan layanan eksternal dengan curl jika available
function getIPWithCurl() {
    if (!function_exists('curl_init')) {
        return false;
    }
    
    $services = [
        'https://api.ipify.org',
        'https://icanhazip.com',
        'https://checkip.amazonaws.com'
    ];
    
    foreach ($services as $service) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $service);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $ip = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $ip && filter_var(trim($ip), FILTER_VALIDATE_IP)) {
            return trim($ip);
        }
    }
    
    return false;
}

// Coba berbagai method
$ip = getIPWithCurl();

if (!$ip) {
    // Method 2: Coba file_get_contents dengan context yang lebih longgar
    $ip = getExternalIP(); // Fungsi yang sudah ada
}

if (!$ip) {
    // Method 3: Gunakan server IP sebagai fallback (mungkin tidak akurat)
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Tidak dapat mendapatkan IP';
}

echo $ip;