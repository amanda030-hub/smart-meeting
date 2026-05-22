<?php
// Untuk menghubungkan file dengan database.php dan header.php
include '../../config/database.php';
include '../../includes/header.php';

$ruangan = mysqli_query($koneksi, "SELECT * FROM m_ruangan");
$karyawan = mysqli_query($koneksi, "SELECT * FROM m_karyawan");

// Untuk mengecek tombol simpan sudah ditekan
if(isset($_POST['simpan'])){
    // Mengambil data dari form
    $id_karyawan = $_POST['id_karyawan'];
    $id_ruangan = $_POST['id_ruangan'];
    $tanggal = $_POST['tanggal_rapat'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $agenda = $_POST['agenda'];

    // Validasi jam mulai dan selesai
    if($jam_mulai >= $jam_selesai){
        echo "
        <script>
            alert('Jam mulai tidak valid!');
        </script>
        ";
    } else {
        
        // Validasi Ruangan
        $cek_ruangan = mysqli_query($koneksi,
        "SELECT t_booking.*, m_karyawan.divisi FROM t_booking
        JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
        WHERE id_ruangan='$id_ruangan'
        AND tanggal_rapat='$tanggal'
        AND ('$jam_mulai' < jam_selesai AND '$jam_selesai' > jam_mulai)");

        // Validasi Karyawan
        // Mengecek apakah karyawan yang sama sudah memesan ruangan lain di waktu yang sama
        $cek_karyawan = mysqli_query($koneksi,
        "SELECT t_booking.*, m_karyawan.nama_karyawan FROM t_booking
        JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
        WHERE t_booking.id_karyawan='$id_karyawan'
        AND tanggal_rapat='$tanggal'
        AND ('$jam_mulai' < jam_selesai AND '$jam_selesai' > jam_mulai)");

        if(mysqli_num_rows($cek_ruangan) > 0){
            // Jika ruangan sudah digunakan
            $b = mysqli_fetch_array($cek_ruangan);
            echo "
            <script>
                alert('Maaf, ruangan sudah digunakan oleh Divisi [".$b['divisi']."] untuk agenda [".$b['agenda']."]!');
            </script>
            ";

        } elseif(mysqli_num_rows($cek_karyawan) > 0) {

            // Jika karyawan sudah memiliki booking
            $k = mysqli_fetch_array($cek_karyawan);
            echo "
            <script>
                alert('Gagal! Karyawan [".$k['nama_karyawan']."] sudah melakukan peminjaman ruangan lain pada waktu yang sama!');
            </script>
            ";

        } else {
            // Jika data sesuai maka data disimpan ke t_booking
            mysqli_query($koneksi, "INSERT INTO t_booking VALUES(
                NULL,
                '$id_karyawan',
                '$id_ruangan',
                '$tanggal',
                '$jam_mulai',
                '$jam_selesai',
                '$agenda',
                'Pinjam'
            )");

            echo "
            <script>
                alert('Booking berhasil!');
                window.location='index.php';
            </script>
            ";
        }
    }
}

// Reset pointer data agar list select/dropdown tidak kosong saat halaman merender alert
if(mysqli_num_rows($ruangan) > 0) { mysqli_data_seek($ruangan, 0); }
if(mysqli_num_rows($karyawan) > 0) { mysqli_data_seek($karyawan, 0); }

?>

<div class="container mt-5" style="max-width: 550px;">
    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
        <h4 class="mb-4 text-purple fw-bold">Tambah Peminjaman</h4>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Nama Ruangan</label>
                <select name="id_ruangan" class="form-select border-1 rounded-3" required>
                    <option value="">-- Pilih Ruangan --</option>
                    <?php while($r = mysqli_fetch_array($ruangan)){ ?>
                        <option value="<?= $r['id_ruangan']; ?>"><?= $r['nama_ruangan']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Nama Karyawan</label>
                <select name="id_karyawan" id="pilihKaryawan" class="form-select border-1 rounded-3" required onchange="isiDivisiOtomatis()">
                    <option value="">-- Pilih Karyawan --</option>
                    <?php while($k = mysqli_fetch_array($karyawan)){ ?>
                        <option value="<?= $k['id_karyawan']; ?>" data-divisi="<?= $k['divisi']; ?>"><?= $k['nama_karyawan']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Divisi</label>
                <input type="text" id="inputDivisi" class="form-control bg-light border-1 rounded-3 text-muted" disabled placeholder="Terisi otomatis oleh sistem...">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Tanggal Rapat</label>
                <input type="date" name="tanggal_rapat" class="form-control border-1 rounded-3" required>
            </div>

            <div class="row g-2 mb-3">
                <div class="col">
                    <label class="form-label fw-semibold text-secondary small">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control border-1 rounded-3" required>
                </div>
                <div class="col">
                    <label class="form-label fw-semibold text-secondary small">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control border-1 rounded-3" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">Agenda</label>
                <textarea name="agenda" class="form-control border-1 rounded-3" rows="3" placeholder="Tuliskan tujuan atau topik rapat..." required></textarea>
            </div>

            <div class="d-flex gap-2 pt-2">
                <a href="index.php" class="btn btn-light text-secondary border rounded-3 flex-fill fw-semibold py-2">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-purple rounded-3 flex-fill fw-semibold py-2 shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
// Fungsi lokal untuk auto-fill data divisi karyawan saat dipilih
function isiDivisiOtomatis() {
    var selectKaryawan = document.getElementById('pilihKaryawan');
    var opsiTerpilih = selectKaryawan.options[selectKaryawan.selectedIndex];
    var divisi = opsiTerpilih.getAttribute('data-divisi') || '';
    document.getElementById('inputDivisi').value = divisi;
}
</script>

<?php include '../../includes/footer.php'; ?>