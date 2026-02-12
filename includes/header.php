<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <title>Peminjaman Infokus & Proyektor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>

<?php if ($user): ?>
<body class="bg-light">
  <div class="app-layout d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-brand d-flex align-items-center mb-3">
        <div class="sidebar-logo me-2 d-flex align-items-center justify-content-center">
          <i class="bi bi-projector-fill"></i>
        </div>
        <div>
          <div class="sidebar-title">INFOKUS APP</div>
          <div class="sidebar-subtitle">Sistem Peminjaman</div>
        </div>
      </div>

      <nav class="sidebar-nav flex-grow-1">

        <!-- Dashboard -->
        <a href="dashboard.php"
           class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
          <i class="bi bi-speedometer2"></i>
          <span>Dashboard</span>
        </a>

        <!-- Peminjaman Saya -->
        <a href="peminjaman_saya.php"
           class="sidebar-link <?= $currentPage === 'peminjaman_saya.php' ? 'active' : ''; ?>">
          <i class="bi bi-clock-history"></i>
          <span>Peminjaman Saya</span>
        </a>

        <!-- ADMIN AREA -->
        <?php if (($user['role'] ?? '') === 'admin'): ?>

        <div class="sidebar-section-label mt-3 mb-1">Admin</div>

        <!-- Data Barang -->
        <a href="barang.php"
           class="sidebar-link <?= $currentPage === 'barang.php' ? 'active' : ''; ?>">
          <i class="bi bi-box-seam"></i>
          <span>Data Barang</span>
        </a>

        <!-- Kelola Peminjaman -->
        <a href="peminjaman_kelola.php"
           class="sidebar-link <?= $currentPage === 'peminjaman_kelola.php' ? 'active' : ''; ?>">
          <i class="bi bi-people"></i>
          <span>Kelola Peminjaman</span>
        </a>

        <!-- Laporan -->
        <a href="laporan.php"
           class="sidebar-link <?= $currentPage === 'laporan.php' ? 'active' : ''; ?>">
          <i class="bi bi-graph-up-arrow"></i>
          <span>Laporan Bulanan</span>
        </a>

        <!-- FITUR BARU: PENDAFTARAN BARU -->
        <a href="pendaftaran_baru.php"
           class="sidebar-link <?= $currentPage === 'pendaftaran_baru.php' ? 'active' : ''; ?>">
          <i class="bi bi-person-lines-fill"></i>
          <span>Pendaftaran Baru</span>
        </a>

        <?php endif; ?>
      </nav>

      <!-- FOOTER SIDEBAR -->
      <div class="sidebar-footer">
        <div class="sidebar-user small mb-2">
          <i class="bi bi-person-badge me-1"></i>
          <?= htmlspecialchars($user['nama'] ?? ''); ?> (<?= htmlspecialchars($user['role'] ?? ''); ?>)
        </div>
        <a href="logout.php" class="btn btn-sm logout-btn">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- AREA KANAN -->
    <div class="app-main d-flex flex-column flex-grow-1">
      <header class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-layout-sidebar-inset fs-5 text-primary"></i>
          <span class="fw-semibold">
            Sistem Peminjaman Infokus &amp; Proyektor
          </span>
        </div>
        <div class="small text-muted d-none d-md-block">
          <?= date('d M Y'); ?>
        </div>
      </header>

      <div class="app-main-content flex-grow-1">
        <div class="container-fluid py-4">

<?php else: ?>

<!-- LOGIN / REGISTER MODE -->
<body class="bg-light">
  <div class="container py-4">

<?php endif; ?>
