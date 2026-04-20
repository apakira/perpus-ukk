<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Siswa | Perpustakaan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center align-items-center" style="min-height:100vh;">
    <div class="col-md-6">

      <div class="mb-3 text-center">
        <a href="<?= base_url() ?>" class="text-secondary small">
          <i class="fas fa-arrow-left"></i> Kembali ke Katalog
        </a>
      </div>

      <div class="card shadow border-0">
        <div class="card-header text-center bg-dark text-white p-4">
          <h5 class="mb-0">Daftar Akun Siswa</h5>
        </div>

        <div class="card-body p-4">
          <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger small"><?= $this->session->flashdata('error') ?></div>
          <?php endif; ?>

          <form method="post" action="<?= base_url('index.php/auth/proses_register') ?>">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label>NIS</label>
                <input type="text" name="nis" class="form-control" required>
              </div>
              <div class="form-group col-md-6">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" required>
              </div>
              <div class="form-group col-md-6">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control" required>
              </div>
            </div>

            <div class="form-group">
              <label>No Telp</label>
              <input type="text" name="no_telp" class="form-control" required>
            </div>

            <hr>

            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-4">Daftar</button>
          </form>

          <hr>
          <div class="text-center">
            <a href="<?= base_url('index.php/auth') ?>" class="small font-weight-bold">Kembali ke Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>