<?php
// Menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

// Cek apakah parameter id ada
if(!isset($_GET['id'])){
    echo "
    <script>
        alert('ID booking tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

// Mengambil id booking dari URL
$id = $_GET['id'];

// Mengambil data booking berdasarkan id
$data = mysqli_query($koneksi,
"SELECT * FROM t_booking 
WHERE id_booking='$id'");

// Ambil hasil query menjadi array agar bisa ditampilkan di form
$d = mysqli_fetch_array($data);

// Jika data booking tidak ditemukan
if(!$d){
    echo "
    <script>
        alert('Data booking tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

// Mengambil data ruangan
$ruangan = mysqli_query($koneksi, "SELECT * FROM m_ruangan");

// Mengambil data karyawan
$karyawan = mysqli_query($koneksi, "SELECT * FROM m_karyawan");

// Jika tombol update ditekan
if(isset($_POST['update'])){
    // Ambil data baru dari form
    $id_karyawan = $_POST['id_karyawan'];
    $id_ruangan = $_POST['id_ruangan'];
    $tanggal = $_POST['tanggal_rapat'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $agenda = $_POST['agenda'];

    // Validasi jam mulai dan selesai
    if($jam_mulai >= $jam_selesai){
        echo "<script>alert('Jam mulai tidak valid!');</script>";
    } else {
        // Cek irisan waktu dengan mengecualikan ID booking saat ini
        $cek = mysqli_query($koneksi, 
        "SELECT t_booking.*, m_karyawan.divisi FROM t_booking 
        JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
        WHERE id_ruangan='$id_ruangan' 
        AND tanggal_rapat='$tanggal' 
        AND ('$jam_mulai' < jam_selesai AND '$jam_selesai' > jam_mulai)
        AND id_booking != '$id'");

        // Jika jadwal bentrok
        if(mysqli_num_rows($cek) > 0){
            $b = mysqli_fetch_array($cek);
            echo "<script>alert('Maaf, update gagal. Ruangan sudah digunakan oleh Divisi [".$b['divisi']."]');</script>";
        } else {
            mysqli_query($koneksi, "UPDATE t_booking SET id_karyawan='$id_karyawan', id_ruangan='$id_ruangan', tanggal_rapat='$tanggal', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai', agenda='$agenda' WHERE id_booking='$id'");
            echo "<script>alert('Booking berhasil diupdate'); window.location='index.php';</script>";
        }
    }
}
?>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm p-4">
        <h4 class="mb-4 text-warning fw-bold">Edit Jadwal Peminjaman Ruangan</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Ruangan</label>
                <select name="id_ruangan" class="form-select" required>
                    <?php while($r = mysqli_fetch_array($ruangan)){ ?>
                        <option value="<?= $r['id_ruangan']; ?>" <?= ($r['id_ruangan'] == $d['id_ruangan']) ? 'selected' : ''; ?>>
                            <?= $r['nama_ruangan']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Karyawan</label>
                <select name="id_karyawan" class="form-select" required>
                    <?php while($k = mysqli_fetch_array($karyawan)){ ?>
                        <option value="<?= $k['id_karyawan']; ?>" <?= ($k['id_karyawan'] == $d['id_karyawan']) ? 'selected' : ''; ?>>
                            <?= $k['nama_karyawan']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal_rapat" class="form-control" value="<?= $d['tanggal_rapat']; ?>" required>
            </div>

            <div class="row g-2 mb-3">
                <div class="col">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="<?= substr($d['jam_mulai'],0,5); ?>" required>
                </div>
                <div class="col">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="<?= substr($d['jam_selesai'],0,5); ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Agenda</label>
                <textarea name="agenda" class="form-control" rows="2" required><?= $d['agenda']; ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-secondary flex-fill">Kembali</a>
                <button type="submit" name="update" class="btn btn-warning text-white flex-fill">Update</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>