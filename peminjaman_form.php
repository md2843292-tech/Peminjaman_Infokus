<?php
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user      = $_SESSION['user'];
$user_id   = $user['id'];
$nama_user = $user['nama'];

// AMBIL ID BARANG
$barang_id = $_GET['id'] ?? $_GET['barang_id'] ?? $_GET['barang'] ?? 0;
$barang_id = (int) $barang_id;

if ($barang_id <= 0) {
    setFlash('error', 'Oops', 'Barang tidak ditemukan.');
    header('Location: dashboard.php');
    exit;
}

$qBarang = mysqli_query($conn, "SELECT * FROM barang WHERE id = $barang_id");
if (!$qBarang || mysqli_num_rows($qBarang) === 0) {
    setFlash('error', 'Oops', 'Data barang tidak ditemukan.');
    header('Location: dashboard.php');
    exit;
}
$barang = mysqli_fetch_assoc($qBarang);


// PROSES POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_peminjam = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $raw_pinjam    = $_POST['tgl_pinjam'];
    $raw_kembali   = $_POST['tgl_kembali'];
    $keperluan     = mysqli_real_escape_string($conn, $_POST['keperluan']);

    $tgl_pinjam  = str_replace('T', ' ', $raw_pinjam);
    $tgl_kembali = str_replace('T', ' ', $raw_kembali);

    // Upload Foto Peminjam (opsional)
    $foto_peminjam = null;
    if (!empty($_FILES['foto_peminjam']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto_peminjam']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array($ext, $allowed)) {
            setFlash('error', 'Gagal', 'Format foto harus JPG, JPEG, PNG atau WEBP.');
            header("Location: peminjaman_form.php?id=$barang_id");
            exit;
        }

        if (!is_dir('uploads/peminjam')) {
            mkdir('uploads/peminjam', 0777, true);
        }

        $foto_peminjam = 'peminjam_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['foto_peminjam']['tmp_name'], "uploads/peminjam/$foto_peminjam");
    }

    // INSERT DATABASE
    $sql = "INSERT INTO peminjaman 
            (user_id, nama_peminjam, barang_id, tgl_pinjam, tgl_kembali, keperluan, foto_peminjam, status) 
            VALUES 
            ($user_id, '$nama_peminjam', $barang_id, '$tgl_pinjam', '$tgl_kembali', 
             '$keperluan', " . ($foto_peminjam ? "'$foto_peminjam'" : "NULL") . ", 'menunggu')";

    mysqli_query($conn, $sql);

    setFlash('success', 'Berhasil', 'Pengajuan peminjaman berhasil dikirim!');
    header('Location: peminjaman_saya.php');
    exit;
}

include 'includes/header.php';
?>

<div class="main-content">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3">Form Peminjaman</h4>

                    <p><strong>Barang:</strong> <?= $barang['nama_barang']; ?> (<?= $barang['kode_barang']; ?>)</p>
                    <p><strong>Akun:</strong> <?= $nama_user; ?></p>

                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" class="form-control" value="<?= $nama_user; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Foto Peminjam (opsional)</label>
                            <input type="file" name="foto_peminjam" class="form-control"
                                   accept="image/png,image/jpeg,image/webp">
                        </div>

                        <div class="mb-3">
                            <label>Tanggal & Jam Pinjam</label>
                            <input type="datetime-local" name="tgl_pinjam" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal & Jam Kembali</label>
                            <input type="datetime-local" name="tgl_kembali" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Keperluan</label>
                            <textarea name="keperluan" class="form-control" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>

                        <a href="dashboard.php" class="btn btn-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
