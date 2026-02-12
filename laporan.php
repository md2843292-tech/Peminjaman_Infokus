<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$bulanTahun = $_GET['bulan'] ?? date('Y-m'); // format: YYYY-MM
list($tahun, $bulan) = explode('-', $bulanTahun);

// data peminjaman per bulan
$sql = "SELECT p.*, u.nama AS nama_user, b.nama_barang, b.kode_barang
        FROM peminjaman p
        JOIN users u ON p.user_id = u.id
        JOIN barang b ON p.barang_id = b.id
        WHERE YEAR(p.tgl_pinjam) = $tahun
          AND MONTH(p.tgl_pinjam) = $bulan
        ORDER BY p.tgl_pinjam ASC";
$data = mysqli_query($conn, $sql);

// ringkasan per barang
$sqlSum = "SELECT b.nama_barang, b.kode_barang, COUNT(*) AS total
           FROM peminjaman p
           JOIN barang b ON p.barang_id = b.id
           WHERE YEAR(p.tgl_pinjam) = $tahun
             AND MONTH(p.tgl_pinjam) = $bulan
           GROUP BY b.id
           ORDER BY total DESC";
$sumData = mysqli_query($conn, $sqlSum);

include 'includes/header.php';
?>

<h5 class="mb-3">Laporan Peminjaman Per Bulan</h5>

<div class="row mb-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="get">
          <label class="form-label">Pilih Bulan</label>
          <input type="month" name="bulan" class="form-control mb-2"
                 value="<?= htmlspecialchars($bulanTahun); ?>">
          <button class="btn btn-primary btn-sm" type="submit">
            <i class="bi bi-funnel"></i> Tampilkan
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <h6 class="mb-1 fw-semibold">Ringkasan Pemakaian Per Barang</h6>
    <small class="text-muted">
      Bulan: <?= date('F Y', strtotime($bulanTahun . '-01')); ?>
    </small>

    <div class="table-responsive mt-3">
      <table class="table table-striped table-hover align-middle table-nowrap">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Barang</th>
            <th>Total Peminjaman</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while ($row = mysqli_fetch_assoc($sumData)): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['nama_barang']); ?> (<?= $row['kode_barang']; ?>)</td>
              <td><?= $row['total']; ?></td>
            </tr>
          <?php endwhile; ?>
          <?php if ($no === 1): ?>
            <tr>
              <td colspan="3" class="text-center text-muted">
                Belum ada data peminjaman pada bulan ini.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h6 class="mb-1 fw-semibold">Detail Peminjaman Bulan Ini</h6>
    <small class="text-muted">Semua transaksi peminjaman pada bulan terpilih</small>

    <div class="table-responsive mt-3">
      <table class="table table-striped table-hover align-middle table-nowrap">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Peminjam</th>
            <th>Barang</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while ($row = mysqli_fetch_assoc($data)): ?>
            <?php
            $badge = [
              'menunggu'    => 'secondary',
              'disetujui'   => 'success',
              'ditolak'     => 'danger',
              'dikembalikan'=> 'info'
            ][$row['status']] ?? 'secondary';
            ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['nama_user']); ?></td>
              <td><?= htmlspecialchars($row['nama_barang']); ?> (<?= $row['kode_barang']; ?>)</td>
              <td><?= $row['tgl_pinjam']; ?></td>
              <td><?= $row['tgl_kembali']; ?></td>
              <td>
                <span class="badge badge-status bg-<?= $badge; ?>">
                  <?= $row['status']; ?>
                </span>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if ($no === 1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted">
                Belum ada data peminjaman pada bulan ini.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
