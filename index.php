<?php
session_start();
require_once 'config/db.php';
require_once 'includes/flash_helper.php';

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($q) === 1) {

        $user = mysqli_fetch_assoc($q);

        // CEK STATUS REGISTER
        if ($user['status'] === 'pending') {
            setFlash('error', 'Akun Pending', 'Akun Anda menunggu persetujuan admin.');
        }
        elseif ($user['status'] === 'rejected') {
            setFlash('error', 'Akun Ditolak', 'Akun Anda ditolak admin dan tidak dapat digunakan.');
        }
        else {
            // LOGIN BERHASIL
            $_SESSION['user'] = $user;
            setFlash('success', 'Berhasil', 'Login berhasil.');
            header("Location: dashboard.php");
            exit;
        }

    } else {
        setFlash('error', 'Gagal', 'Username atau password salah.');
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <title>Login - Sistem Peminjaman Infokus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
      body,html {
        margin:0;
        height:100%;
        font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
      }
      .login-bg {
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
      .overlay {
        position:absolute;
        inset:0;
        background:rgba(0,0,0,.55);
        backdrop-filter:blur(2px);
      }
      .card-login {
        position:relative;
        z-index:2;
        width:100%;
        max-width:460px;
        padding:1.3rem;
        border-radius:1.5rem;
        border:none;
        background:white;
        box-shadow:0 22px 50px rgba(0,0,0,.35);
      }
      .brand {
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
      .brand i {
        font-size:1rem;
      }
      .form-label {
        font-size:.8rem;
        font-weight:600;
        color:#555;
      }
      .input-group-text {
        border-radius:.9rem 0 0 .9rem !important;
        background:#f5f5f5;
        border-right:0;
      }
      .input-login {
        border-radius:0 .9rem .9rem 0 !important;
        border-left:0;
      }
      .input-login:focus {
        border-color:#e63946;
        box-shadow:0 0 0 .15rem rgba(230,57,70,.35);
      }
      #togglePassword {
        border-left:0;
        background:#f5f5f5;
        border-radius:0 .9rem .9rem 0 !important;
      }
      .btn-login {
        background:#e63946;
        border-color:#e63946;
        font-weight:600;
      }
      .btn-login:hover {
        background:#b71c1c;
        border-color:#b71c1c;
      }
      .small-link {
        color:#e63946;
        font-weight:600;
      }
      .small-link:hover {
        color:#b71c1c;
      }
    </style>
  </head>

  <body>

  <div class="login-bg">
    <div class="overlay"></div>

    <div class="card-login">
      <div class="d-flex justify-content-center mb-3">
        <div class="brand">
          <i class="bi bi-display"></i> Peminjaman Infokus
        </div>
      </div>

      <h4 class="fw-bold text-center mb-1">Masuk ke Sistem</h4>
      <p class="text-muted text-center small mb-4">
        Sistem Peminjaman Infokus, Proyektor & Layar Monitor
      </p>

      <form method="post" autocomplete="off">

        <label class="form-label">Username</label>
        <div class="input-group input-group-lg mb-3">
          <span class="input-group-text">
            <i class="bi bi-person-fill"></i>
          </span>
          <input type="text" name="username" class="form-control input-login" placeholder="Masukkan username" autofocus required>
        </div>

        <label class="form-label">Password</label>
        <div class="input-group input-group-lg mb-4">
          <span class="input-group-text">
            <i class="bi bi-shield-lock-fill"></i>
          </span>
          <input type="password" name="password" id="passwordField" class="form-control input-login" placeholder="Masukkan password" required>
          <button type="button" id="togglePassword" class="input-group-text">
            <i class="bi bi-eye-fill"></i>
          </button>
        </div>

        <button class="btn btn-login w-100 btn-lg rounded-pill">
          <i class="bi bi-box-arrow-in-right me-1"></i>
          Masuk
        </button>
      </form>

      <div class="text-center mt-3">
        <small class="text-muted">
          Belum punya akun?
          <a href="register.php" class="small-link">Daftar akun baru</a>
        </small>
      </div>
    </div>
  </div>

<script>
  const pwd = document.getElementById('passwordField');
  const toggle = document.getElementById('togglePassword');

  toggle.addEventListener('click', () => {
    pwd.type = pwd.type === "password" ? "text" : "password";
    toggle.innerHTML = pwd.type === "password"
      ? '<i class="bi bi-eye-fill"></i>'
      : '<i class="bi bi-eye-slash-fill"></i>';
  });
</script>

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

</body>
</html>
