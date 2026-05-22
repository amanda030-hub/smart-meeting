<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Untuk mengecek tombol simpan sudah ditekan
if(isset($_POST['simpan'])){
    // Mengambil data dari form
    $nik = $_POST['nik'];
    $nama = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    // Validasi panjang nik
    if(strlen($nik) > 20){
        echo "
        <script>
            alert('NIK maksimal 20 karakter!');
            window.history.back();
        </script>
        ";

    } else {

        // Validasi nik ke database
        $cek = mysqli_query($koneksi,
        "SELECT * FROM m_karyawan
        WHERE nik='$nik'");

        // Jika jumlah data lebih dari 0 maka nik sudah digunakan
        if(mysqli_num_rows($cek) > 0){

            echo "
            <script>
                alert('Gagal menambahkan! NIK sudah digunakan!');
                windoe.history.back();
            </script>
            ";

        } else {

            mysqli_query($koneksi,
            "INSERT INTO m_karyawan VALUES(
                NULL,
                '$nik',
                '$nama',
                '$divisi'
            )");

            echo "
            <script>
                alert('Data karyawan berhasil ditambahkan');
                window.location='index.php';
            </script>
            ";
        }
    }
}
?>

<div class="container mt-5" style="max-width: 550px;">
    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
        <h4 class="mb-4 text-purple fw-bold">Tambah Karyawan</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nomor Induk Karyawan (NIK)</label>
                <input type="text" name="nik" class="form-control border-1 rounded-3" placeholder="Masukkan NIK maksimal 20 digit..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap Karyawan</label>
                <input type="text" name="nama_karyawan" class="form-control border-1 rounded-3" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Divisi</label>
                <input type="text" name="divisi" class="form-control border-1 rounded-3" placeholder="IT Support, HRD, Finance..." required>
            </div>

            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-secondary flex-fill">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-primary flex-fill">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>