  <?php if (isset($_SESSION['user'])): ?>
          </div><!-- container-fluid -->
        </div><!-- app-main-content -->
      </div><!-- app-main -->
    </div><!-- app-layout -->
  <?php else: ?>
    </div><!-- container login -->
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  // Konfirmasi delete (tombol dengan class .btn-delete)
  document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.btn-delete').forEach(function (btn) {
          btn.addEventListener('click', function (e) {
              e.preventDefault();
              const href = this.getAttribute('href');
              Swal.fire({
                  title: 'Yakin ingin menghapus?',
                  text: 'Data yang dihapus tidak dapat dikembalikan.',
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#d33',
                  cancelButtonColor: '#6c757d',
                  confirmButtonText: 'Ya, hapus!',
                  cancelButtonText: 'Batal'
              }).then((result) => {
                  if (result.isConfirmed) {
                      window.location.href = href;
                  }
              });
          });
      });

      // Detail peminjaman via SweetAlert (tombol .btn-detail)
      document.querySelectorAll('.btn-detail').forEach(function (btn) {
          btn.addEventListener('click', function (e) {
              e.preventDefault();
              const detail = this.dataset.detail || '';
              Swal.fire({
                  title: 'Detail Peminjaman',
                  html: detail,
                  width: 600,
                  icon: 'info'
              });
          });
      });
  });
  </script>

  <?php
  // SweetAlert flash
  if (isset($_SESSION['flash'])) {
      $f = $_SESSION['flash'];
      echo "<script>
        Swal.fire({
          icon: '{$f['icon']}',
          title: '{$f['title']}',
          text: '{$f['text']}',
          timer: 2200,
          showConfirmButton: false
        });
      </script>";
      unset($_SESSION['flash']);
  }
  ?>

  </body>
</html>
