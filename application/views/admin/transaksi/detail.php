<div class="container-fluid py-4 px-lg-5">
    <div class="mb-4">
        <h4 class="font-weight-bold text-dark"><i class="fas fa-file-invoice mr-2 text-primary"></i>Detail Transaksi</h4>
    </div>

    <?php
      $today = date('Y-m-d');
      $status = $transaksi->status;
      $denda = $transaksi->denda;
      $selisih = 0;

      if($transaksi->status == 'dipinjam' && $today > $transaksi->tanggal_kembali){
          $status = 'telat';
          $tgl_kembali = strtotime($transaksi->tanggal_kembali);
          $tgl_sekarang = strtotime($today);
          $selisih = floor(($tgl_sekarang - $tgl_kembali) / 86400);
          $denda = $selisih * 10000; 
      }
    ?>

    <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
        <div class="card-body p-4">
            <div class="row">
                
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-4 h-100 bg-light shadow-none" style="border-color: #ced4da !important;">
                        <h6 class="mb-4 text-primary font-weight-bold uppercase"><i class="fas fa-user mr-2"></i>Anggota</h6>
                        
                        <div class="mb-3">
                            <small class="text-muted font-weight-bold d-block mb-1">Nama Lengkap</small>
                            <div class="text-dark font-weight-bold h6"><?= $transaksi->nama_anggota ?></div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted font-weight-bold d-block mb-1">Kelas</small>
                            <div class="text-dark"><?= $transaksi->kelas ?></div>
                        </div>

                        <div class="mb-0">
                            <small class="text-muted font-weight-bold d-block mb-1">Jurusan</small>
                            <div class="text-dark"><?= strtoupper($transaksi->jurusan) ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-4 h-100 bg-light shadow-none" style="border-color: #ced4da !important;">
                        <h6 class="mb-4 text-success font-weight-bold uppercase"><i class="fas fa-book mr-2"></i>Data Buku</h6>
                        
                        <div class="mb-3">
                            <small class="text-muted font-weight-bold d-block mb-1">Judul Buku</small>
                            <div class="text-dark font-weight-bold h6"><?= $transaksi->nama_buku ?></div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted font-weight-bold d-block mb-1">Penulis</small>
                            <div class="text-dark"><?= $transaksi->penulis ?></div>
                        </div>

                        <div class="mb-0">
                            <small class="text-muted font-weight-bold d-block mb-1">Penerbit</small>
                            <div class="text-dark"><?= $transaksi->penerbit ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100 bg-dark shadow-none text-white">
                        <h6 class="mb-3 text-warning font-weight-bold uppercase"><i class="fas fa-calendar-check mr-2"></i>Status Pinjam</h6>
                        
                        <div class="mb-3">
                            <small class="text-light opacity-75 d-block mb-1">Masa Pinjam</small>
                            <span class="small font-weight-bold">
                                <?= date('d M Y', strtotime($transaksi->tanggal_pinjam)) ?> - <?= date('d M Y', strtotime($transaksi->tanggal_kembali)) ?>
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-light opacity-75 d-block mb-1">Kondisi Saat Ini</small>
                            <?php if($status == 'dipinjam'): ?>
                                <span class="badge badge-warning rounded-pill px-3 py-2 font-weight-bold shadow-sm text-dark">Di Pinjam</span>
                            <?php elseif($status == 'telat'): ?>
                                <span class="badge badge-danger rounded-pill px-3 py-2 font-weight-bold shadow-sm">Terlambat</span>
                            <?php else: ?>
                                <span class="badge badge-success rounded-pill px-3 py-2 font-weight-bold shadow-sm">Sudah Kembali</span>
                            <?php endif; ?>
                        </div>

                        <div class="p-2 rounded bg-white-50" style="background: rgba(255,255,255,0.1);">
                            <small class="text-light opacity-75 d-block">Total Tagihan Denda</small>
                            <h5 class="mb-0 font-weight-bold <?= $denda > 0 ? 'text-warning' : 'text-success' ?>">
                                Rp <?= number_format($denda, 0, ',', '.') ?>
                            </h5>
                            <?php if($selisih > 0): ?>
                                <small class="text-warning font-italic">Terlambat <?= $selisih ?> Hari</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-top: 2px solid #eee;">

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= site_url('transaksi') ?>" class="btn btn-light rounded-pill px-4 font-weight-bold text-muted border shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>

                <?php if($transaksi->status == 'dipinjam'): ?>
                    <a href="<?= site_url('transaksi/kembali/'.$transaksi->id_transaksi) ?>" 
                       class="btn btn-success rounded-pill px-5 font-weight-bold shadow-sm"
                       onclick="return confirm('Konfirmasi pengembalian buku?')">
                        <i class="fas fa-check-circle mr-2"></i>Kembalikan Buku
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-lg { border-radius: 15px !important; }
    .uppercase { text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem; }
    .bg-white-50 { background-color: rgba(255, 255, 255, 0.05); }
    .shadow-none { box-shadow: none !important; }
    /* Menghindari teks pecah jika nama terlalu panjang */
    .text-dark { word-break: break-word; }
</style>