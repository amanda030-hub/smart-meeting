<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Mengambil id dari URL
$id = $_GET['id'];

// Mengambil data karyawan berdasarkan id
$data = mysqli_query($koneksi,
"SELECT * FROM m_karyawan
WHERE id_karyawan='$id'");

// Mengambil hasil query jadi array agar bisa ditampilkan di form
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    // Mengambil data baru dari form
    $nik = $_POST['nik'];
    $nama = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    // Menjalankan query update data
    mysqli_query($koneksi,
    "UPDATE m_karyawan SET
    nik='$nik',
    nama_karyawan='$nama',
    divisi='$divisi'
    WHERE id_karyawan='$id'");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}
?>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm p-4">
        <h4 class="mb-4 text-warning fw-bold">Edit Karyawan</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control" value="<?= $d['nik']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Karyawan</label>
                <input type="text" name="nama_karyawan" class="form-control" value="<?= $d['nama_karyawan']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Divisi</label>
                <input type="text" name="divisi" class="form-control" value="<?= $d['divisi']; ?>" required>
            </div>

            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-secondary flex-fill">Kembali</a>
                <button type="submit" name="update" class="btn btn-warning text-white flex-fill">Update</button>
            </div>
        </form>
    </div>
</div>           

<?php include '../../includes/footer.php'; 