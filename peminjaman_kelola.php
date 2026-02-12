<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
$admin = $_SESSION['user'];

/* ================== AKSI ADMIN ================== */

// setujui
if (isset($_GET['setujui'])) {
    $id = (int) $_GET['setujui'];
    mysqli_query($conn, "UPDATE peminjaman SET status='disetujui' WHERE id=$id");
    setFlash('success','Disetujui','Peminjaman berhasil disetujui.');
    header("Location: peminjaman_kelola.php");
    exit;
}

// tolak
if (isset($_GET['tolak'])) {
    $id = (int) $_GET['tolak'];
    mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id=$id");
    setFlash('success','Ditolak','Peminjaman ditolak.');
    header("Location: peminjaman_kelola.php");
    exit;
}

// tandai dikembalikan
if (isset($_GET['kembali'])) {
    $id = (int) $_GET['kembali'];
    mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan' WHERE id=$id");
    setFlash('success','Dikembalikan','Barang sudah dikembalikan.');
    header("Location: peminjaman_kelola.php");
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id=$id");
    setFlash('success','Dihapus','Data peminjaman berhasil dihapus.');
    header("Location: peminjaman_kelola.php");
    exit;
}

/* ================== FILTER & PENCARIAN ================== */

$statusFilter = $_GET['status'] ?? 'all';
$keyword      = trim($_GET['q'] ?? '');

$where = "1=1";
if ($statusFilter !== 'all') {
    $statusSafe = mysqli_real_escape_string($conn, $statusFilter);
    $where .= " AND p.status = '$statusSafe'";
}
if ($keyword !== '') {
    $kw = mysqli_real_escape_string($conn, $keyword);
    $where .= " AND (p.nama_peminjam LIKE '%$kw%' 
                 OR b.nama_barang LIKE '%$kw%' 
                 OR b.kode_barang LIKE '%$kw%')";
}

/* ================== AMBIL DATA ================== */

$sql = "SELECT p.*, b.nama_barang, b.kode_barang
        FROM peminjaman p
        JOIN barang b ON p.barang_id = b.id
        WHERE $where
        ORDER BY p.created_at DESC";

$data = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<h5 class="mb-3">Kelola Peminjaman (Admin)</h5>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h6 class="mb-1 fw-semibold">Data Peminjaman</h6>
        <small class="text-muted">Kelola semua pengajuan peminjaman infokus / proyektor</small>
      </div>

      <!-- Filter & Search -->
      <form class="d-flex gap-2" method="get">
        <select name="status" class="form-select form-select-sm" style="max-width:160px;">
          <option value="all" <?= $statusFilter==='all'?'selected':''; ?>>Semua Status</option>
          <option value="menunggu" <?= $statusFilter==='menunggu'?'selected':''; ?>>Menunggu</option>
          <option value="disetujui" <?= $statusFilter==='disetujui'?'selected':''; ?>>Disetujui</option>
          <option value="ditolak" <?= $statusFilter==='ditolak'?'selected':''; ?>>Ditolak</option>
          <option value="dikembalikan" <?= $statusFilter==='dikembalikan'?'selected':''; ?>>Dikembalikan</option>
        </select>
        <div class="input-group input-group-sm" style="max-width:220px;">
          <input type="text" name="q" class="form-control" placeholder="Cari nama / barang..."
                 value="<?= htmlspecialchars($keyword); ?>">
          <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle table-nowrap">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Peminjam</th>
            <th>Barang</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th style="width: 230px;">Aksi</th>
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
                     style="width:45px;height:45px;object-fit:cover;border-radius:50%;">
              <?php else: ?>
                <span class="text-muted small">-</span>
              <?php endif; ?>
            </td>

            <!-- NAMA PEMINJAM -->
            <td><?= htmlspecialchars($row['nama_peminjam'] ?: '-'); ?></td>

            <!-- BARANG -->
            <td>
              <?= htmlspecialchars($row['nama_barang']); ?>
              (<?= htmlspecialchars($row['kode_barang']); ?>)
            </td>

            <td><?= htmlspecialchars($row['tgl_pinjam']); ?></td>
            <td><?= htmlspecialchars($row['tgl_kembali']); ?></td>

            <!-- STATUS -->
            <td>
              <?php
              $badge = [
                'menunggu'     => 'secondary',
                'disetujui'    => 'success',
                'ditolak'      => 'danger',
                'dikembalikan' => 'info'
              ][$row['status']] ?? 'secondary';
              ?>
              <span class="badge bg-<?= $badge; ?> text-capitalize">
                <?= htmlspecialchars($row['status']); ?>
              </span>
            </td>

            <!-- AKSI -->
            <td class="d-flex flex-wrap gap-1">
              <?php if ($row['status'] === 'menunggu'): ?>
                <a href="peminjaman_kelola.php?setujui=<?= $row['id']; ?>"
                   class="btn btn-sm btn-success">
                  <i class="bi bi-check-circle"></i> Setujui
                </a>
                <a href="peminjaman_kelola.php?tolak=<?= $row['id']; ?>"
                   class="btn btn-sm btn-warning">
                  <i class="bi bi-x-circle"></i> Tolak
                </a>
              <?php elseif ($row['status'] === 'disetujui'): ?>
                <a href="peminjaman_kelola.php?kembali=<?= $row['id']; ?>"
                   class="btn btn-sm btn-primary">
                  <i class="bi bi-arrow-return-left"></i> Tandai Kembali
                </a>
              <?php else: ?>
                <span class="text-muted small">-</span>
              <?php endif; ?>

              <a href="peminjaman_kelola.php?hapus=<?= $row['id']; ?>"
                 class="btn btn-sm btn-danger ms-auto">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
