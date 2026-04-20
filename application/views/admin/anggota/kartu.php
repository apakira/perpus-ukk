<!DOCTYPE html>
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; }
    .card {
      width: 500px;
      height: 200px;
      border-radius: 15px;
      background: #2b0125; 
      color: white;
      padding: 20px;
      position: relative;
      overflow: hidden;
      border: 1px solid #444;
    }
    @media print {
      .card { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
    .header { font-size: 16px; font-weight: bold; color: gold; }
    .sub { font-size: 12px; margin-bottom: 20px; color: #ddd; }
    .info { font-size: 14px; line-height: 1.6; }
    .name { font-size: 18px; font-weight: bold; margin-top: 10px; text-transform: uppercase; }
    .logo {
      position: absolute;
      top: 15px;
      right: 20px;
      width: 60px;
      height: 60px;
      object-fit: contain;
      background: white; 
      padding: 2px;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<?php 
  /**
   * LOGIKA PERBAIKAN:
   * Kita gunakan variabel $is_pdf untuk menentukan jalur path.
   * Variabel ini dikirim dari controller masing-masing.
   */
  if (isset($is_pdf) && $is_pdf == true) {
      // Jalur untuk Admin (Download PDF)
      $path_logo = FCPATH . 'assets/logo.png';
  } else {
      // Jalur untuk User (Tampilan Browser/Digital)
      $path_logo = base_url('assets/logo.png');
  }
?>

<div class="card">
  <img src="<?= $path_logo ?>" class="logo">

  <div class="header">KARTU PERPUSTAKAAN</div>
  <div class="sub">SMK YAJ DEPOK</div>

  <div class="info">
    <div class="name"><?= strtoupper($anggota->nama_anggota) ?></div>
    <table style="color: white; font-size: 14px;">
      <tr><td width="70">NIS</td><td>: <?= $anggota->nis ?></td></tr>
      <tr><td>Kelas</td><td>: <?= $anggota->kelas ?></td></tr>
      <tr><td>Jurusan</td><td>: <?= strtoupper($anggota->jurusan) ?></td></tr>
      <tr><td>No Telp</td><td>: <?= $anggota->no_telp ?></td></tr>
    </table>
  </div>
</div>

</body>
</html>