<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Deteksi Koneksi (Wi-Fi / Seluler)</title>
  <style>
    :root { font-family: system-ui, Arial, sans-serif; color-scheme: light dark; }
    body { margin: 0; padding: 24px; }
    .card { max-width: 720px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 16px; }
    h1 { margin-top: 0; font-size: 1.4rem; }
    .grid { display: grid; grid-template-columns: 180px 1fr; gap: 8px 16px; }
    .muted { opacity: .75; }
    .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; border: 1px solid #aaa; }
    footer { margin-top: 16px; font-size: .9rem; }
    code { padding: 2px 6px; border-radius: 6px; background: #f2f2f2; }
    @media (max-width: 520px){ .grid{grid-template-columns:1fr} .grid b{margin-top:10px} }
  </style>
</head>
<body>
  <div class="card">
    <h1>Deteksi Koneksi Jaringan</h1>
    <p class="muted">Halaman ini <b>tidak bisa</b> membaca SSID (nama Wi-Fi). Namun bisa menunjukkan apakah Anda memakai Wi-Fi/seluler dan info jaringan lain dari <code>navigator.connection</code> (jika didukung browser).</p>

    <p>Status koneksi: <span id="status" class="badge">memeriksa…</span></p>

    <div class="grid">
      <b>Jenis koneksi</b><span id="type">-</span>
      <b>Kualitas (effectiveType)</b><span id="effectiveType">-</span>
      <b>Perkiraan downlink</b><span id="downlink">-</span>
      <b>RTT perkiraan</b><span id="rtt">-</span>
      <b>Data Saver aktif</b><span id="saveData">-</span>
      <b>Online</b><span id="online">-</span>
      <b>HTTPS</b><span id="https">-</span>
      <b>User-Agent</b><span id="ua">-</span>
    </div>

    <footer class="muted">
      Catatan: Banyak browser (terutama di iOS & desktop) membatasi akses informasi jaringan, jadi sebagian field bisa kosong atau tidak akurat. SSID hanya bisa dibaca lewat aplikasi native (mis. Android <code>WifiManager</code> atau perintah OS).
    </footer>
  </div>

  <script>
    function supportConn() {
      return navigator.connection || navigator.mozConnection || navigator.webkitConnection || null;
    }

    function fmt(value, unit = "", fallback = "tidak tersedia") {
      if (value === undefined || value === null || value === "") return fallback;
      return unit ? `${value} ${unit}` : String(value);
    }

    function update() {
      const conn = supportConn();
      const statusEl = document.getElementById("status");
      const onlineEl = document.getElementById("online");
      const httpsEl = document.getElementById("https");

      document.getElementById("ua").textContent = navigator.userAgent;
      onlineEl.textContent = navigator.onLine ? "Ya" : "Tidak";
      httpsEl.textContent = location.protocol === "https:" ? "Ya" : "Tidak";

      if (!conn) {
        statusEl.textContent = "API jaringan tidak didukung";
        document.getElementById("type").textContent = "tidak tersedia";
        document.getElementById("effectiveType").textContent = "tidak tersedia";
        document.getElementById("downlink").textContent = "tidak tersedia";
        document.getElementById("rtt").textContent = "tidak tersedia";
        document.getElementById("saveData").textContent = "tidak tersedia";
        return;
      }

      // type: 'wifi' | 'cellular' | 'ethernet' | 'wimax' | 'bluetooth' | 'none' | 'other' | 'unknown'
      document.getElementById("type").textContent = conn.type || "unknown";
      document.getElementById("effectiveType").textContent = conn.effectiveType || "unknown";
      document.getElementById("downlink").textContent = fmt(conn.downlink, "Mbps");
      document.getElementById("rtt").textContent = fmt(conn.rtt, "ms");
      document.getElementById("saveData").textContent = conn.saveData ? "Ya" : "Tidak";

      statusEl.textContent = "berhasil dibaca";
    }

    // Update saat load, koneksi berubah, atau status online/offline berubah
    update();
    const conn = supportConn();
    if (conn) conn.addEventListener("change", update);
    window.addEventListener("online", update);
    window.addEventListener("offline", update);
  </script>
</body>
</html>
