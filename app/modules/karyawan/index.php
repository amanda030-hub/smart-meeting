<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Ambil input filter cari karyawan dari URL
$cari_karyawan = isset($_GET['cari_karyawan']) ? $_GET['cari_karyawan'] : '';

// Menyaring data menggunakan LIKE (Nama atau NIK)
if (!empty($cari_karyawan)) {
    $keyword = mysqli_real_escape_string($koneksi, $cari_karyawan);
    $query_karyawan = "SELECT * FROM m_karyawan WHERE nama_karyawan LIKE '%$keyword%' OR nik LIKE '%$keyword%' ORDER BY nama_karyawan ASC";
} else {
    $query_karyawan = "SELECT * FROM m_karyawan ORDER BY nama_karyawan ASC";
}

$data = mysqli_query($koneksi, $query_karyawan);

// Menghitung total karyawan dan total divisi
$total_karyawan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM m_karyawan"));
$total_divisi = mysqli_num_rows(mysqli_query($koneksi, "SELECT DISTINCT divisi FROM m_karyawan"));
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="main-title m-0 mb-1">Data Karyawan</h2>
            <p class="text-muted small m-0">Kelola data profil staf pengguna sistem beserta divisinya.</p>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="custom-card card-purple text-white p-3 shadow-sm rounded-3 bg-primary">
                <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Total Karyawan</h6>
                <h1 class="display-5 fw-bold m-0"><?= $total_karyawan; ?></h1>
            </div>
        </div>

        <div class="col-md-4">
            <div class="custom-card card-mixed text-white p-3 shadow-sm rounded-3 bg-info">
                <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Jumlah Divisi</h6>
                <h1 class="display-5 fw-bold m-0"><?= $total_divisi; ?></h1>
            </div>
        </div>
    </div>

    <div class="row align-items-center mb-4 g-3">
        <div class="col-sm-6 col-md-5">
            <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
                <div class="input-group input-group-sm border rounded-3 p-1 bg-white shadow-sm">
                    <span class="input-group-text bg-transparent border-0 text-secondary small fw-bold">Filter:</span>
                    <input type="text" 
                           name="cari_karyawan" 
                           class="form-control border-0 bg-transparent text-secondary" 
                           placeholder="Ketik nama atau NIK..."
                           value="<?= ($cari_karyawan); ?>">
                </div>

                <?php if (!empty($cari_karyawan)): ?>
                    <a href="index.php" class="btn btn-sm btn-light text-secondary border rounded-3 px-3 py-2 fw-semibold small">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="col-sm-6 col-md-7 text-sm-end">
            <a href="tambah.php" class="btn btn-purple btn-sm px-4 py-2 shadow-sm">+ Tambah Karyawan</a>
        </div>
    </div>

    <div class="table-responsive table-container p-2 shadow-sm">
        <table class="table align-middle m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td class="fw-bold text-secondary"><?= $no++; ?></td>
                    <td class="fw-semibold text-dark"><?= $d['nik']; ?></td>
                    <td><?= $d['nama_karyawan']; ?></td>
                    <td><span class="badge badge-divisi"><?= $d['divisi']; ?></span></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm rounded-3 overflow-hidden">
                            <a href="edit.php?id=<?= $d['id_karyawan']; ?>" class="btn btn-action-edit px-3">Edit</a>
                            <a href="hapus.php?id=<?= $d['id_karyawan']; ?>" class="btn btn-action-hapus px-3">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-5 small bg-white rounded-3">
                        Belum ada data karyawan yang tersimpan di sistem.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>