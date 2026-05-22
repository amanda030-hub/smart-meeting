<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Untuk mengecek tombol simpan sudah ditekan
if(isset($_POST['simpan'])){
    // Mengambil data dari form
    $nama = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    // Validasi nama ruangan yang sudah ada
    $cek = mysqli_query($koneksi,
    "SELECT * FROM m_ruangan
    WHERE nama_ruangan='$nama'");

    if(mysqli_num_rows($cek) > 0){
        echo "
        <script>
            alert('Nama ruangan sudah terdaftar di sistem!');
        </script>
        ";

    } else {

        mysqli_query($koneksi,
        "INSERT INTO m_ruangan VALUES(
            NULL,
            '$nama',
            '$kapasitas',
            '$fasilitas'
        )");

        echo "
        <script>
            alert('Data ruangan berhasil ditambahkan');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<div class="container mt-5" style="max-width: 550px;">
    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
        <h4 class="mb-4 text-purple fw-bold">Tambah Ruangan</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Ruangan</label>
                <input type="text" name="nama_ruangan" class="form-control border-1 rounded-3" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                    <input type="number"
                    name="kapasitas"
                    class="form-control"
                    min="1" max="10"
                    placeholder="Maksimal 10 orang."
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea
                    name="fasilitas"
                    class="form-control"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-secondary flex-fill">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-primary flex-fill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>