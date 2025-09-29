<!-- Di bagian atas file, pastikan path include benar -->
<?php
// Pastikan path ini sesuai dengan struktur folder Anda
include '../config/db.php';
session_start();

// ... kode PHP lainnya ...
?>

<!-- Di bagian HTML, tambahkan elemen untuk menampilkan hasil -->
<div class="mb-4">
    <label class="form-label required-field">Nama Lengkap Siswa</label>
    <div class="icon-input autocomplete">
        <i class="fas fa-user"></i>
        <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" required 
               value="<?= isset($_POST['nama_siswa']) ? htmlspecialchars($_POST['nama_siswa']) : (isset($_SESSION['siswa']['nama']) ? htmlspecialchars($_SESSION['siswa']['nama']) : '') ?>"
               placeholder="Masukkan nama lengkap Anda sesuai data sekolah" autocomplete="off">
    </div>
    <div id="nis-result" class="mt-2">
        <?php if (isset($_SESSION['siswa']['nis']) && !empty($_SESSION['siswa']['nis'])): ?>
            <div class="alert alert-success py-2">
                <i class="fas fa-check-circle"></i> NIS: <?= $_SESSION['siswa']['nis'] ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info py-2">
                <i class="fas fa-info-circle"></i> NIS akan muncul setelah nama diisi dengan benar
            </div>
        <?php endif; ?>
    </div>
    <input type="hidden" name="nis" id="inputNis" value="<?= isset($_SESSION['siswa']['nis']) ? $_SESSION['siswa']['nis'] : '' ?>">
    <div class="form-text">Harap isi nama lengkap Anda sesuai dengan data yang terdaftar di sekolah.</div>
</div>

<!-- Di bagian script, tambahkan kode AJAX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const namaSiswaInput = document.getElementById('nama_siswa');
    const nisResult = document.getElementById('nis-result');
    const inputNis = document.getElementById('inputNis');
    
    // Fungsi AJAX untuk mencari NIS berdasarkan nama
    function cariNis(nama) {
        // Tampilkan loading indicator
        nisResult.innerHTML = '<div class="alert alert-warning py-2"><i class="fas fa-spinner fa-spin"></i> Mencari data...</div>';
        
        // Buat objek XMLHttpRequest
        var xhr = new XMLHttpRequest();
        
        // Siapkan request GET ke file cari_nis.php
        // Path menyesuaikan struktur folder: dari view ke ajax
        xhr.open('GET', '../ajax/cari_nis.php?nama=' + encodeURIComponent(nama), true);
        
        // Atur apa yang terjadi ketika response diterima
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    // Parse response JSON
                    var response = JSON.parse(xhr.responseText);
                    
                    if (response.status === 'success') {
                        // Jika ditemukan, tampilkan NIS dan nama siswa
                        var hasilHTML = '';
                        response.siswa.forEach(function(siswa) {
                            hasilHTML += '<div class="alert alert-success py-2">' + 
                                        '<i class="fas fa-check-circle"></i> ' +
                                        'NIS: ' + siswa.nis + ' - ' + siswa.nama +
                                        '</div>';
                        });
                        nisResult.innerHTML = hasilHTML;
                        inputNis.value = response.siswa[0].nis; // Ambil NIS pertama
                    } else {
                        nisResult.innerHTML = '<div class="alert alert-danger py-2"><i class="fas fa-times-circle"></i> ' + response.message + '</div>';
                        inputNis.value = '';
                    }
                } catch (e) {
                    nisResult.innerHTML = '<div class="alert alert-danger py-2"><i class="fas fa-exclamation-triangle"></i> Error parsing response</div>';
                    inputNis.value = '';
                }
            } else {
                nisResult.innerHTML = '<div class="alert alert-danger py-2"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan server</div>';
                inputNis.value = '';
            }
        };
        
        // Atur apa yang terjadi jika terjadi error
        xhr.onerror = function() {
            nisResult.innerHTML = '<div class="alert alert-danger py-2"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan koneksi</div>';
            inputNis.value = '';
        };
        
        // Kirim request
        xhr.send();
    }

    // Event listener untuk input nama (hanya untuk siswa)
    <?php if (!$is_admin): ?>
    let debounceTimer;
    namaSiswaInput.addEventListener('input', function() {
        const nama = this.value.trim();
        
        // Clear timer sebelumnya
        clearTimeout(debounceTimer);
        
        if (nama.length < 2) {
            nisResult.innerHTML = '<div class="alert alert-info py-2"><i class="fas fa-info-circle"></i> NIS akan muncul setelah nama diisi (minimal 2 karakter)</div>';
            inputNis.value = '';
            return;
        }
        
        // Gunakan debounce untuk mengurangi request yang tidak perlu
        debounceTimer = setTimeout(function() {
            // Panggil fungsi AJAX
            cariNis(nama);
        }, 500); // Tunggu 500ms setelah user berhenti mengetik
    });
    <?php endif; ?>
    
    // Validasi form sebelum submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const jamMulai = document.querySelector('input[name="jam_mulai"]').value;
        const jamSelesai = document.querySelector('input[name="jam_selesai"]').value;
        
        if (jamMulai && jamSelesai && jamSelesai <= jamMulai) {
            e.preventDefault();
            alert('Error: Jam selesai harus setelah jam mulai!');
            return false;
        }
        
        // Validasi untuk siswa: pastikan nama diisi dan NIS sudah terisi
        <?php if (!$is_admin): ?>
        const namaSiswa = namaSiswaInput.value;
        if (!namaSiswa.trim()) {
            e.preventDefault();
            alert('Error: Nama siswa harus diisi!');
            return false;
        }
        
        if (!inputNis.value) {
            e.preventDefault();
            alert('Error: Nama tidak valid atau tidak terdaftar. Silakan periksa kembali penulisan nama Anda.');
            return false;
        }
        <?php endif; ?>
    });
});
</script>