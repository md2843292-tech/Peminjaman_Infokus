<?php
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

// ---------------------------
// HAPUS BARANG
// ---------------------------
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    // hapus foto juga kalau ada
    $qFoto = mysqli_query($conn, "SELECT foto FROM barang WHERE id = $id");
    if ($qFoto && mysqli_num_rows($qFoto) === 1) {
        $rowFoto = mysqli_fetch_assoc($qFoto);
        if (!empty($rowFoto['foto'])) {
            $path = 'uploads/barang/' . $rowFoto['foto'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    mysqli_query($conn, "DELETE FROM barang WHERE id = $id");
    setFlash('success', 'Berhasil', 'Data barang berhasil dihapus.');
    header('Location: barang.php');
    exit;
}

// ---------------------------
// SIMPAN / UPDATE BARANG
// ---------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $kode_barang  = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang  = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $status       = mysqli_real_escape_string($conn, $_POST['status']);

    // handle upload foto (opsional) - hanya file gambar
    $fotoBaru = null;
    if (!empty($_FILES['foto']['name'])) {
        $ext      = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif']; // gambar umum

        if (in_array($ext, $allowed)) {
            if (!is_dir('uploads/barang')) {
                mkdir('uploads/barang', 0777, true);
            }
            // simpan hanya nama file di DB
            $fotoBaru = 'barang_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/barang/' . $fotoBaru);
        } else {
            setFlash('error', 'Gagal', 'Format foto harus berupa gambar (JPG, PNG, WEBP, GIF).');
            header('Location: barang.php');
            exit;
        }
    }

    if ($id > 0) {
        // UPDATE
        if ($fotoBaru !== null) {
            // hapus foto lama
            $qLama = mysqli_query($conn, "SELECT foto FROM barang WHERE id = $id");
            if ($qLama && mysqli_num_rows($qLama) === 1) {
                $lama = mysqli_fetch_assoc($qLama);
                if (!empty($lama['foto'])) {
                    $pathLama = 'uploads/barang/' . $lama['foto'];
                    if (file_exists($pathLama)) {
                        @unlink($pathLama);
                    }
                }
            }
            $sql = "UPDATE barang SET 
                        kode_barang='$kode_barang',
                        nama_barang='$nama_barang',
                        status='$status',
                        foto='$fotoBaru'
                    WHERE id=$id";
        } else {
            $sql = "UPDATE barang SET 
                        kode_barang='$kode_barang',
                        nama_barang='$nama_barang',
                        status='$status'
                    WHERE id=$id";
        }

        mysqli_query($conn, $sql);
        setFlash('success', 'Berhasil', 'Data barang berhasil diperbarui.');
    } else {
        // INSERT
        $sql = "INSERT INTO barang (kode_barang, nama_barang, status, foto)
                VALUES ('$kode_barang', '$nama_barang', '$status', " . ($fotoBaru ? "'$fotoBaru'" : "NULL") . ")";
        mysqli_query($conn, $sql);
        setFlash('success', 'Berhasil', 'Data barang baru berhasil disimpan.');
    }

    header('Location: barang.php');
    exit;
}

// ---------------------------
// AMBIL DATA UNTUK EDIT (JIKA ADA)
// ---------------------------
$editMode = false;
$editData = [
    'id'          => '',
    'kode_barang' => '',
    'nama_barang' => '',
    'status'      => 'aktif',
    'foto'        => ''
];

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $q  = mysqli_query($conn, "SELECT * FROM barang WHERE id = $id");
    if ($q && mysqli_num_rows($q) === 1) {
        $editMode = true;
        $editData = mysqli_fetch_assoc($q);
    }
}

// ---------------------------
// AMBIL SEMUA DATA BARANG
// ---------------------------
$listBarang = mysqli_query($conn, "SELECT * FROM barang ORDER BY kode_barang ASC");

// include header (HTML mulai di sini)
include 'includes/header.php';
?>

<div class="main-content">
    <div class="row g-4">
        <!-- FORM TAMBAH / EDIT -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">
                        <?= $editMode ? 'Edit Barang' : 'Tambah Barang'; ?>
                    </h5>

                    <form method="post" enctype="multipart/form-data">
                        <?php if ($editMode): ?>
                            <input type="hidden" name="id" value="<?= $editData['id']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control"
                                   value="<?= htmlspecialchars($editData['kode_barang']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control"
                                   value="<?= htmlspecialchars($editData['nama_barang']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif"   <?= $editData['status']=='aktif'   ? 'selected' : ''; ?>>Aktif</option>
                                <option value="rusak"   <?= $editData['status']=='rusak'   ? 'selected' : ''; ?>>Rusak</option>
                                <option value="hilang"  <?= $editData['status']=='hilang'  ? 'selected' : ''; ?>>Hilang</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Barang (opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">

                            <div class="mt-2">
                                <?php
                                $previewSrc = '';
                                if ($editMode && !empty($editData['foto'])) {
                                    $previewSrc = 'uploads/barang/' . $editData['foto'];
                                    if (!file_exists($previewSrc)) {
                                        $previewSrc = '';
                                    }
                                }
                                ?>
                                <img id="preview-foto"
                                     src="<?= htmlspecialchars($previewSrc); ?>"
                                     alt="Preview Foto"
                                     style="max-width: 150px; max-height: 110px; border-radius: 8px; border:1px solid #ddd;
                                            <?= $previewSrc ? '' : 'display:none;'; ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            <?= $editMode ? 'Update' : 'Simpan'; ?>
                        </button>

                        <?php if ($editMode): ?>
                            <a href="barang.php" class="btn btn-secondary ms-2">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABEL BARANG -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">Data Barang Infokus / Proyektor</h5>
                            <small class="text-muted">Daftar perangkat yang dapat dipinjam</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width:50px;">#</th>
                                    <th>KODE</th>
                                    <th>FOTO</th>
                                    <th>NAMA</th>
                                    <th>STATUS</th>
                                    <th style="width:120px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if ($listBarang && mysqli_num_rows($listBarang) > 0):
                                    while ($row = mysqli_fetch_assoc($listBarang)): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                                            <td>
                                                <?php
                                                // cukup cek kolom foto, jangan pakai file_exists di sini
                                                if (!empty($row['foto'])):
                                                    $imgSrc = 'uploads/barang/' . $row['foto'];
                                                ?>
                                                    <img src="<?= htmlspecialchars($imgSrc); ?>" alt="foto"
                                                         style="width:70px;height:50px;object-fit:cover;border-radius:6px;">
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                            <td>
                                                <?php if ($row['status'] == 'aktif'): ?>
                                                    <span class="badge bg-success">aktif</span>
                                                <?php elseif ($row['status'] == 'rusak'): ?>
                                                    <span class="badge bg-warning text-dark">rusak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">hilang</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="barang.php?edit=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="barang.php?hapus=<?= $row['id']; ?>"
                                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                   class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile;
                                else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data barang.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script preview gambar -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.querySelector('input[name="foto"]');
    const preview   = document.getElementById('preview-foto');

    if (inputFoto && preview) {
        inputFoto.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
