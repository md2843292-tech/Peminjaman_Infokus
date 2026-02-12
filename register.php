<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $passRaw  = $_POST['password'];
    $confRaw  = $_POST['confirm'];

    // role fix: semua pendaftar lewat form ini = user (peminjam)
    $role = 'user';

    // masih pakai md5 supaya cocok dengan sistem login kamu yang lama
    $password = md5($passRaw);
    $confirm  = md5($confRaw);

    if ($password !== $confirm) {
        setFlash('error', 'Gagal', 'Konfirmasi password tidak sama!');
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        if ($cek && mysqli_num_rows($cek) > 0) {
            setFlash('error', 'Gagal', 'Username sudah digunakan!');
        } else {
            // akun baru selalu status = pending
            // kolom status harus sudah ada di tabel users (ENUM: pending, approved, rejected)
            mysqli_query(
                $conn,
                "INSERT INTO users (nama, username, password, role, status)
                 VALUES ('$nama', '$username', '$password', '$role', 'pending')"
            );

            setFlash(
                'success',
                'Berhasil',
                'Registrasi berhasil. Akun Anda menunggu persetujuan admin sebelum bisa digunakan.'
            );
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <title>Registrasi - Sistem Peminjaman Infokus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
      body,html{
        margin:0;
        height:100%;
        font-family:system-ui,-apple-system,"Segoe UI",sans-serif;
      }
      .register-bg{
        height:100vh;
        width:100%;
        background-image:url("assets/img/campus-login.jpg");
        background-size:cover;
        background-position:center;
        position:relative;
        display:flex;
        align-items:center;
        justify-content:center;
      }
      .overlay{
        position:absolute;
        inset:0;
        background:rgba(0,0,0,.55);
        backdrop-filter:blur(2px);
      }
      .card-register{
        position:relative;
        z-index:2;
        width:100%;
        max-width:520px;
        padding:1.4rem;
        border-radius:1.5rem;
        border:none;
        background:#fff;
        box-shadow:0 22px 50px rgba(0,0,0,.35);
      }
      .brand{
        padding:.4rem 1.1rem;
        background:#fff5f5;
        border-radius:999px;
        font-weight:600;
        color:#b71c1c;
        font-size:.85rem;
        display:flex;
        align-items:center;
        gap:.4rem;
      }
      .brand i{font-size:1rem;}
      .form-label{
        font-size:.8rem;
        font-weight:600;
        color:#555;
      }
      .input-group-text{
        border-radius:.9rem 0 0 .9rem!important;
        background:#f5f5f5;
        border-right:0;
      }
      .input-reg{
        border-radius:0 .9rem .9rem 0!important;
        border-left:0;
      }
      .input-reg:focus,
      .form-select:focus{
        border-color:#e63946;
        box-shadow:0 0 0 .15rem rgba(230,57,70,.35);
      }
      #togglePassword{
        border-left:0;
        background:#f5f5f5;
        border-radius:0 .9rem .9rem 0!important;
      }
      .btn-register{
        background:#e63946;
        border-color:#e63946;
        font-weight:600;
      }
      .btn-register:hover{
        background:#b71c1c;
        border-color:#b71c1c;
      }
      .small-link{
        color:#e63946;
        font-weight:600;
      }
      .small-link:hover{color:#b71c1c;}
    </style>
  </head>
  <body>

  <div class="register-bg">
    <div class="overlay"></div>

    <div class="card-register">
      <div class="d-flex justify-content-center mb-3">
        <div class="brand">
          <i class="bi bi-person-badge-fill"></i> Registrasi Akun
        </div>
      </div>

      <h4 class="fw-bold text-center mb-1">Form Registrasi Akun</h4>
      <p class="text-muted text-center small mb-4">
        Daftarkan akun baru untuk mengakses sistem peminjaman infokus &amp; proyektor.<br>
        Akun akan aktif setelah disetujui oleh admin.
      </p>

      <form method="post" autocomplete="off">
        <!-- Nama -->
        <label class="form-label">Nama Lengkap</label>
        <div class="input-group input-group-lg mb-3">
          <span class="input-group-text">
            <i class="bi bi-person-fill"></i>
          </span>
          <input type="text" name="nama" class="form-control input-reg" required>
        </div>

        <!-- Username -->
        <label class="form-label">Username</label>
        <div class="input-group input-group-lg mb-3">
          <span class="input-group-text">
            <i class="bi bi-at"></i>
          </span>
          <input type="text" name="username" class="form-control input-reg" required>
        </div>

        <!-- Password -->
        <label class="form-label">Password</label>
        <div class="input-group input-group-lg mb-3">
          <span class="input-group-text">
            <i class="bi bi-shield-lock-fill"></i>
          </span>
          <input type="password" name="password" id="passwordField"
                 class="form-control input-reg" required>
          <button type="button" id="togglePassword" class="input-group-text">
            <i class="bi bi-eye-fill"></i>
          </button>
        </div>

        <!-- Konfirmasi -->
        <label class="form-label">Konfirmasi Password</label>
        <div class="input-group input-group-lg mb-3">
          <span class="input-group-text">
            <i class="bi bi-shield-check"></i>
          </span>
          <input type="password" name="confirm" class="form-control input-reg" required>
        </div>

        <!-- Role (fix ke user, admin dibuat lewat DB) -->
        <label class="form-label">Daftar sebagai</label>
        <div class="input-group input-group-lg mb-4">
          <span class="input-group-text">
            <i class="bi bi-people-fill"></i>
          </span>
          <select class="form-select input-reg" disabled>
            <option value="user" selected>User (Peminjam)</option>
          </select>
          <!-- nilai role sebenarnya dikirim lewat input hidden -->
          <input type="hidden" name="role" value="user">
        </div>

        <button type="submit" class="btn btn-register w-100 btn-lg rounded-pill">
          <i class="bi bi-person-plus-fill me-1"></i> Daftar
        </button>

        <div class="text-center mt-3">
          <small class="text-muted">
            Sudah punya akun?
            <a href="index.php" class="small-link">Login di sini</a>
          </small>
        </div>
      </form>
    </div>
  </div>

<?php
if (isset($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    echo "<script>
      Swal.fire({
        icon:'{$f['icon']}',
        title:'{$f['title']}',
        text:'{$f['text']}',
        timer:2300,
        showConfirmButton:false
      });
    </script>";
    unset($_SESSION['flash']);
}
?>

<script>
  // toggle show/hide password untuk field password utama
  const pwd = document.getElementById('passwordField');
  const toggle = document.getElementById('togglePassword');
  if (pwd && toggle) {
    toggle.addEventListener('click', () => {
      pwd.type = pwd.type === 'password' ? 'text' : 'password';
      toggle.innerHTML = pwd.type === 'password'
        ? '<i class="bi bi-eye-fill"></i>'
        : '<i class="bi bi-eye-slash-fill"></i>';
    });
  }
</script>

</body>
</html>
