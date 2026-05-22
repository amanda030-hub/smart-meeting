<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Ambil input filter tanggal dari URL
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';

// Untuk menarik data hanya pada tanggal terpilih
if (!empty($filter_tanggal)) {
    $query_booking = "SELECT t_booking.*, m_ruangan.nama_ruangan, m_karyawan.nama_karyawan, m_karyawan.divisi 
                      FROM t_booking
                      JOIN m_ruangan ON t_booking.id_ruangan = m_ruangan.id_ruangan
                      JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
                      WHERE t_booking.tanggal_rapat = '$filter_tanggal'
                      ORDER BY tanggal_rapat DESC";
} else {
    $query_booking = "SELECT t_booking.*, m_ruangan.nama_ruangan, m_karyawan.nama_karyawan, m_karyawan.divisi 
                      FROM t_booking
                      JOIN m_ruangan ON t_booking.id_ruangan = m_ruangan.id_ruangan
                      JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
                      ORDER BY tanggal_rapat DESC";
}

$data = mysqli_query($koneksi, $query_booking);

// Menghitung total ruangan
$total_ruangan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM m_ruangan"));

// Menghitung ruangan yang sedang dipakai 
$ruangan_digunakan = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT id_ruangan FROM t_booking
    WHERE tanggal_rapat = CURDATE() AND NOW() BETWEEN CONCAT(tanggal_rapat, ' ', jam_mulai) 
    AND CONCAT(tanggal_rapat, ' ', jam_selesai)")
);

$ruangan_tersedia = max(0, $total_ruangan - $ruangan_digunakan);
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="main-title m-0 mb-1">Data Peminjaman</h2>
            <p class="text-muted small m-0">Kelola jadwal pertemuan dan ketersediaan ruangan</p>
        </div>
    </div>

    <div class="wadah-grid-kartu">
        <div class="custom-card card-purple text-white">
            <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Total Ruangan</h6>
            <h1 class="display-5 fw-bold m-0"><?= $total_ruangan; ?></h1>
        </div>

        <div class="custom-card card-mixed text-white">
            <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Ruangan Tersedia</h6>
            <h1 class="display-5 fw-bold m-0"><?= $ruangan_tersedia; ?></h1>
        </div>

        <div class="custom-card card-blue text-white">
            <h6 class="text-uppercase small opacity-75 fw-bold mb-2">Ruangan Digunakan</h6>
            <h1 class="display-5 fw-bold m-0"><?= $ruangan_digunakan; ?></h1>
        </div>
    </div>

    <div class="row align-items-center mb-4 g-3">
        <div class="col-sm-6 col-md-5">
            <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
                <div class="input-group input-group-sm border rounded-3 p-1 bg-white">
                    <span class="input-group-text bg-transparent border-0 text-secondary small fw-bold">Filter:</span>
                    <input type="date" 
                           name="filter_tanggal" 
                           class="form-control border-0 bg-transparent text-secondary" 
                           value="<?= $filter_tanggal; ?>" 
                           onchange="this.form.submit()">
                </div>
                
                <?php if (!empty($filter_tanggal)): ?>
                    <a href="index.php" class="btn btn-sm btn-light text-secondary border rounded-3 px-3 py-2 fw-semibold small">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="col-sm-6 col-md-7 text-sm-end">
            <a href="proses_tambah.php" class="btn btn-purple btn-sm px-4 py-2 shadow-sm">+ Tambah Peminjaman</a>
        </div>
    </div>

    <div class="table-responsive table-container p-2">
        <table class="table align-middle m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Nama Ruangan</th>
                    <th>Nama Peminjam</th>
                    <th>Divisi</th>
                    <th>Agenda</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr class="baris-peminjaman" data-tanggal="<?= $d['tanggal_rapat']; ?>">
                    <td class="fw-bold text-secondary"><?= $no++; ?></td>
                    <td class="fw-semibold"><?= date('d-m-Y', strtotime($d['tanggal_rapat'])); ?></td>
                    
                    <td>
                        <span class="text-dark bg-light px-2 py-1 rounded small border">
                            <?= substr($d['jam_mulai'], 0, 5); ?> - <?= substr($d['jam_selesai'], 0, 5); ?>
                        </span>
                    </td>
                    
                    <td class="fw-bold text-dark"><?= $d['nama_ruangan']; ?></td>
                    <td><?= $d['nama_karyawan']; ?></td>
                    <td><span class="badge badge-divisi"><?= $d['divisi']; ?></span></td>
                    <td class="text-wrap" style="max-width: 200px;"><?= $d['agenda']; ?></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm rounded-3 overflow-hidden">
                            <a href="edit.php?id=<?= $d['id_booking']; ?>" class="btn btn-action-edit px-3">Edit</a>
                            <a href="hapus.php?id=<?= $d['id_booking']; ?>" class="btn btn-action-hapus px-3">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                
                <?php if (mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4 small">Tidak ada jadwal rapat pada tanggal tersebut.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>