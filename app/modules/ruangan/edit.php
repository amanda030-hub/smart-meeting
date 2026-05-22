<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Cek id
if(!isset($_GET['id'])){
    die("ID tak ditemukan");
}

// Mengambil id dari URL
$id = $_GET['id'];

// Mengambil data berdasarkan id
$data = mysqli_query($koneksi,
"SELECT * FROM m_ruangan
WHERE id_ruangan='$id'");

// Mengambil hasil query menjadi array agar bisa ditampilkan di form
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    // Mengambil data baru dari form
    $nama = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    // Kapasitas tidak melebihi 10
    if($kapasitas > 10 || $kapasitas < 1){
        echo "
        <script>
            alert('Kapasitas ruangan tidak valid! Maksimal 10 orang.');
            window.history.back();
        </script>
        ";
    } else {

    // Menjalankan query update data
    mysqli_query($koneksi,
    "UPDATE m_ruangan SET
    nama_ruangan='$nama',
    kapasitas='$kapasitas',
    fasilitas='$fasilitas'
    WHERE id_ruangan='$id'");

    echo "
    <script>
        alert('Data ruangan berhasil diupdate');
        window.location='index.php';
    </script>
    ";
    }
}
?>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm p-4">
        <h4 class="mb-4 text-warning fw-bold">Edit Ruangan</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Ruangan</label>
                <input type="text" name="nama_ruangan" class="form-control" value="<?= $d['nama_ruangan']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number" 
                name="kapasitas" 
                class="form-control" 
                value="<?= $d['kapasitas']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Fasilitas</label>
                <textarea name="fasilitas" class="form-control" rows="3" required><?= $d['fasilitas']; ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-secondary flex-fill">Kembali</a>
                <button type="submit" name="update" class="btn btn-warning text-white flex-fill">Update</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>