<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];

// ----------------------------------------------------
// AMBIL DATA BARANG + CEK SEDANG DIPINJAM / BOOKING
// ----------------------------------------------------
$sql = "
    SELECT 
        b.*,
        CASE 
          WHEN EXISTS (
              SELECT 1 FROM peminjaman p
              WHERE p.barang_id = b.id
                AND p.status IN ('menunggu','disetujui')
                AND p.tgl_kembali >= NOW()
          )
          THEN 'sedang_dipinjam'
          ELSE b.status
        END AS status_pinjam
    FROM barang b
    ORDER BY b.kode_barang ASC
";

$listBarang = mysqli_query($conn, $sql);

// header layout (sidebar, topbar, dll)
include 'includes/header.php';
?>

<div class="main-content">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">Daftar Infokus / Proyektor</h5>
                    <small class="text-muted">
                        Pilih barang yang tersedia untuk diajukan peminjaman
                    </small>
                </div>

                <a href="peminjaman_saya.php" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-clock-history"></i> Peminjaman Saya
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle table-nowrap">
                    <thead class="table-primary">
                        <tr>
                            <th style="width:50px;">#</th>
                            <th style="width:90px;">Foto</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th style="width:140px;">Status</th>
                            <th style="width:240px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if ($listBarang && mysqli_num_rows($listBarang) > 0):
                            while ($row = mysqli_fetch_assoc($listBarang)):
                                $statusPinjam = $row['status_pinjam']; // 'aktif', 'rusak', 'hilang', atau 'sedang_dipinjam'
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>

                            <!-- FOTO BARANG -->
                            <td>
                                <?php if (!empty($row['foto'])): ?>
                                    <?php $imgSrc = 'uploads/barang/' . $row['foto']; ?>
                                    <img src="<?= htmlspecialchars($imgSrc); ?>"
                                         alt="Foto Barang"
                                         style="width:70px;height:50px;object-fit:cover;border-radius:6px;">
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>

                            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>

                            <!-- STATUS -->
                            <td>
                                <?php if ($statusPinjam === 'sedang_dipinjam'): ?>
                                    <span class="badge bg-warning text-dark">
                                        sedang dipinjam
                                    </span>
                                <?php elseif ($row['status'] === 'aktif'): ?>
                                    <span class="badge bg-success">aktif</span>
                                <?php elseif ($row['status'] === 'rusak'): ?>
                                    <span class="badge bg-warning text-dark">rusak</span>
                                <?php elseif ($row['status'] === 'hilang'): ?>
                                    <span class="badge bg-danger">hilang</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- AKSI -->
                            <td>
                                <?php
                                // hanya boleh diajukan jika barang 'aktif' dan tidak sedang dipinjam
                                if ($row['status'] === 'aktif' && $statusPinjam !== 'sedang_dipinjam'):
                                ?>
                                    <a href="peminjaman_form.php?id=<?= $row['id']; ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-square"></i> Ajukan Peminjaman
                                    </a>
                                <?php elseif ($statusPinjam === 'sedang_dipinjam'): ?>
                                    <span class="text-muted small">
                                        Sedang dipinjam / sudah dibooking
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">
                                        Barang tidak dapat dipinjam
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data barang.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
