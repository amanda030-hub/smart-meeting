<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Mengambil id dari URL
$id = $_GET['id'];

if(isset($_POST['hapus'])){
    $kode = $_POST['kode'];

    if($kode == "HAPUS"){
        //Mengumpulkan data sebelum dihapus
        $detail = mysqli_fetch_array(mysqli_query($koneksi, 
        "SELECT b.*, k.nama_karyawan, r.nama_ruangan FROM t_booking b 
        JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan 
        JOIN m_ruangan r ON b.id_ruangan = r.id_ruangan 
        WHERE b.id_booking = '$id'"));

        if($detail){
            $log = "Booking ID $id (Peminjam: ".$detail['nama_karyawan'].", Ruang: ".$detail['nama_ruangan'].") dihapus pada " . date('Y-m-d H:i:ss');

            // Hapus data dari tabel t_booking
            mysqli_query($koneksi, "DELETE FROM t_booking WHERE id_booking='$id'");
            mysqli_query($koneksi, "INSERT INTO t_log_aktivitas (id_log, keterangan) VALUES (NULL, '$log')");

            echo "
            <script>
                alert('Data berhasil dihapus');
                window.location='index.php';
            </script>
            ";
        }
    } else {
        echo "
        <script>
            alert('Kode veritifikasi salah! Data tidak dihapus.');
        </script>
        ";
    }
}
?>

<div class="container mt-5" style="max-width: 400px;">
    <div class="card border-danger shadow-sm">
        <div class="card-header bg-danger text-white">
            <h6 class="m-0 fw-bold">Konfirmasi Hapus Peminjaman</h6>
        </div>
        
        <form method="POST" class="card-body text-center small">
            <p>Apakah Anda yakin ingin membatalkan booking ini?</p>
            <p class="text-muted">Ketik kata <strong class="text-danger">HAPUS</strong> dalam huruf kapital untuk menyetujui:</p>
            
            <input type="text" name="kode" class="form-control text-center fw-bold mb-3" placeholder="Ketik di sini" required autocomplete="off">
            
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-sm btn-secondary flex-fill">Batal</a>
                <button type="submit" name="hapus" class="btn btn-sm btn-danger flex-fill">Ya, Hapus Data</button>
            </div>

        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>