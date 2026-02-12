<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

/* ==== CEK ROLE ADMIN ==== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

/* ==== PROSES APPROVE / REJECT ==== */
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id   = (int) $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi === 'approve') {
        mysqli_query($conn, "UPDATE users SET status='approved' WHERE id=$id");
        setFlash('success', 'Berhasil', 'Akun disetujui dan bisa login.');
    } elseif ($aksi === 'reject') {
        mysqli_query($conn, "UPDATE users SET status='rejected' WHERE id=$id");
        setFlash('error', 'Ditolak', 'Pendaftaran akun ditolak.');
    }

    header("Location: pendaftaran_baru.php");
    exit;
}

/* ==== AMBIL DATA PENDING ==== */
$q = "SELECT id, nama, username, role, status 
      FROM users 
      WHERE status='pending' 
      ORDER BY id DESC";

$pending = mysqli_query($conn, $q);

include 'includes/header.php';
?>

<div class="main-content">
  <div class="card shadow-sm">
    <div class="card-body">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h5 class="mb-0 fw-semibold">Pendaftaran Baru</h5>
          <small class="text-muted">Daftar akun yang menunggu persetujuan admin.</small>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Username</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($pending && mysqli_num_rows($pending) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($pending)): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['role']); ?></td>
                <td>
                  <a href="pendaftaran_baru.php?aksi=approve&id=<?= $row['id']; ?>"
                     onclick="return confirm('Setujui akun ini?')"
                     class="btn btn-success btn-sm">
                    <i class="bi bi-check-circle"></i> Setujui
                  </a>

                  <a href="pendaftaran_baru.php?aksi=reject&id=<?= $row['id']; ?>"
                     onclick="return confirm('Tolak akun ini?')"
                     class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-x-circle"></i> Tolak
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">
                Tidak ada pendaftaran baru.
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
