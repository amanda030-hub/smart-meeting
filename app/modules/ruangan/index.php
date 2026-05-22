<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Ambil input filter cari ruangan dari URL
$cari_ruangan = isset($_GET['cari_ruangan']) ? $_GET['cari_ruangan'] : '';

// Menyaring data menggunakan LIKE
if (!empty($cari_ruangan)) {
    $keyword = mysqli_real_escape_string($koneksi, $cari_ruangan);
    $query_ruangan = "SELECT * FROM m_ruangan WHERE nama_ruangan LIKE '%$keyword%' ORDER BY nama_ruangan ASC";
} else {
    $query_ruangan = "SELECT * FROM m_ruangan ORDER BY nama_ruangan ASC";
}

$data = mysqli_query($koneksi, $query_ruangan);

// Menghitung total ruangan
$total_ruangan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM m_ruangan"));
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="main-title m-0 mb-1">Data Ruangan</h2>
            <p class="text-muted small m-0">Kelola daftar ruangan, kapasitas, fasilitas, dan status operasional ruangan.</p>
        </div>
    </div>

    <div class="custom-card card-mixed text-white mb-4" style="max-width: 320px;">
        <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Total Ruangan</h6>
        <h1 class="display-5 fw-bold m-0"><?= $total_ruangan; ?></h1>
    </div>

    <div class="row align-items-center mb-4 g-3">
        <div class="col-sm-6 col-md-5">
            <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
                <div class="input-group input-group-sm border rounded-3 p-1 bg-white">
                    <span class="input-group-text bg-transparent border-0 text-secondary small fw-bold">Filter:</span>
                    <input type="text" 
                           name="cari_ruangan" 
                           class="form-control border-0 bg-transparent text-secondary" 
                           placeholder="Cari nama ruangan..."
                           value="<?= ($cari_ruangan); ?>">
                </div>
                
                <?php if (!empty($cari_ruangan)): ?>
                    <a href="index.php" class="btn btn-sm btn-light text-secondary border rounded-3 px-3 py-2 fw-semibold small">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="col-sm-6 col-md-7 text-sm-end">
            <a href="tambah.php" class="btn btn-purple btn-sm px-4 py-2 shadow-sm">+ Tambah Data Ruangan</a>
        </div>
    </div>

    <div class="table-responsive table-container p-2">
        <table class="table align-middle m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Ruangan</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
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
                    <td class="fw-bold text-dark"><?= $d['nama_ruangan']; ?></td>
                    <td><span class="fw-semibold"><?= $d['kapasitas']; ?> Orang</span></td>
                    <td class="text-wrap" style="max-width: 300px;"><?= $d['fasilitas']; ?></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm rounded-3 overflow-hidden">
                            <a href="edit.php?id=<?= $d['id_ruangan']; ?>" class="btn btn-action-edit px-3">Edit</a>
                            <a href="hapus.php?id=<?= $d['id_ruangan']; ?>" class="btn btn-action-hapus px-3">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                
                <?php if (mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4 small">
                        Ruangan yang Anda cari tidak ditemukan.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>