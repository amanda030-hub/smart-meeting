<?php
include 'config/database.php';
include 'includes/header.php';

$query = mysqli_query($koneksi, "SELECT * FROM t_log_aktivitas ORDER BY id_log DESC");
?>

<div class="container mt-5" style="max-width: 800px;">
    <div class="mb-4">
        <h2 class="main-title m-0 mb-1">Log Aktivitas Sistem</h2>
        <p class="text-muted small">Rekaman riwayat perubahan data peminjaman ruangan</p>
    </div>

    <div class="table-responsive table-container p-2">
        <table class="table align-middle m-0">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th class="text-center">Riwayat Keterangan Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while($data = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td class="fw-bold text-secondary"><?= $no++ ?></td>
                    <td class="text-dark small"><?= $data['keterangan'] ?></td>
                </tr>
                <?php } ?>
                
                <?php if (mysqli_num_rows($query) == 0): ?>
                <tr>
                    <td colspan="2" class="text-center text-muted py-4 small">Belum ada rekaman aktivitas log.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>