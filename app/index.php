<?php
// Untuk menghubungkan komponen header bawaan sistem
include 'config/database.php';
include 'includes/header.php';
?>

<div class="container my-5 text-center">
    <div class="mb-5">
        <h1 class="display-5 main-title mb-2">Smart-Meeting System</h1>
        <p class="text-muted">Selamat datang! Silakan pilih menu di bawah untuk mengelola sistem ruang rapat anda</p>
    </div>

    <div class="row g-4 justify-content-center">
        
        <div class="col-md-4">
            <a href="modules/ruangan/index.php" class="menu-card shadow-sm">
                <div class="icon-box">🚪</div>
                <h5 class="menu-title">Data Ruangan</h5>
                <p class="menu-desc">Kelola daftar ruangan, kapasitas, fasilitas, dan status operasional ruangan.</p>
            </a>
        </div>

        <div class="col-md-4">
            <a href="modules/karyawan/index.php" class="menu-card shadow-sm">
                <div class="icon-box">👥</div>
                <h5 class="menu-title">Data Karyawan</h5>
                <p class="menu-desc">Kelola data profil staf pengguna sistem beserta divisinya.</p>
            </a>
        </div>

        <div class="col-md-4">
            <a href="modules/booking/index.php" class="menu-card shadow-sm">
                <div class="icon-box">📅</div>
                <h5 class="menu-title">Data peminjaman</h5>
                <p class="menu-desc">Kelola jadwal peminjaman ruang rapat anda.</p>
            </a>
        </div>

    </div>
</div>

<?php 

include 'includes/footer.php'; 
?>