<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
$user = $_SESSION['user'];

// batalkan pengajuan (hapus) jika masih menunggu
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $sql = "DELETE FROM peminjaman 
            WHERE id=$id AND user_id={$user['id']} AND status='menunggu'";
    mysqli_query($conn, $sql);
    setFlash('success', 'Dibatalkan', 'Pengajuan peminjaman berhasil dibatalkan.');
    header("Location: peminjaman_saya.php");
    exit;
}

// ambil data peminjaman user + data barang
$sql = "SELECT p.*, b.nama_barang, b.kode_barang
        FROM peminjaman p
        JOIN barang b ON p.barang_id = b.id
        WHERE p.user_id = {$user['id']}
        ORDER BY p.created_at DESC";
$data = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<h5 class="mb-3">Peminjaman Saya</h5>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h6 class="mb-1 fw-semibold">Riwayat Peminjaman</h6>
        <small class="text-muted">Semua pengajuan peminjaman yang pernah kamu buat</small>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle table-nowrap">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Barang</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th style="width: 170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while ($row = mysqli_fetch_assoc($data)): ?>
            <tr>
              <td><?= $no++; ?></td>

              <!-- FOTO PEMINJAM -->
              <td>
                <?php if (!empty($row['foto_peminjam']) && file_exists('uploads/peminjam/'.$row['foto_peminjam'])): ?>
                  <img src="uploads/peminjam/<?= htmlspecialchars($row['foto_peminjam']); ?>"
                       alt="Foto peminjam"
                       style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                <?php else: ?>
                  <span class="text-muted small">-</span>
                <?php endif; ?>
              </td>

              <!-- BARANG -->
              <td>
                  <?= htmlspecialchars($row['nama_barang']); ?>
                  (<?= htmlspecialchars($row['kode_barang']); ?>)
              </td>

              <!-- TANGGAL -->
              <td><?= htmlspecialchars($row['tgl_pinjam']); ?></td>
              <td><?= htmlspecialchars($row['tgl_kembali']); ?></td>

              <!-- KEPERLUAN -->
              <td><?= htmlspecialchars($row['keperluan']); ?></td>

              <!-- STATUS -->
              <td>
                <?php
                $badge = [
                  'menunggu'    => 'secondary',
                  'disetujui'   => 'success',
                  'ditolak'     => 'danger',
                  'dikembalikan'=> 'info'
                ][$row['status']] ?? 'secondary';
                ?>
                <span class="badge badge-status bg-<?= $badge; ?>">
                  <?= htmlspecialchars($row['status']); ?>
                </span>
              </td>

              <!-- AKSI -->
              <td>
                <?php if ($row['status'] === 'menunggu'): ?>
                  <a href="peminjaman_saya.php?hapus=<?= $row['id']; ?>"
                     class="btn btn-sm btn-danger btn-delete">
                    <i class="bi bi-x-circle"></i> Batalkan
                  </a>
                <?php else: ?>
                  <span class="text-muted small">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
