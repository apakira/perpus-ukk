<div class="container-fluid py-4 px-lg-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark">
            <i class="fas fa-exchange-alt mr-2 text-primary"></i>Data Transaksi
        </h4>
        <a href="<?= site_url('transaksi/pinjam') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm font-weight-bold">
            <i class="fas fa-plus mr-2"></i>Pinjam Buku
        </a>
    </div>

    <div class="card border rounded-lg shadow-sm mb-4" style="border-color: #dee2e6 !important;">
        <div class="card-body p-3">
            <form method="get">
                <div class="row align-items-center">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0 rounded-left-pill px-3" style="border-color: #ced4da !important;">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                            <input type="text" name="search" class="form-control border-left-0 rounded-right-pill bg-light" 
                                   style="border-color: #ced4da !important;"
                                   placeholder="Cari nama anggota atau judul buku..."
                                   value="<?= $this->input->get('search') ?>">
                        </div>
                    </div>

                    <div class="col-md-3 mb-2 mb-md-0">
                        <select name="status" class="form-control rounded-pill bg-light" style="border-color: #ced4da !important;">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" <?= $this->input->get('status')=='dipinjam'?'selected':'' ?>>Dipinjam</option>
                            <option value="dikembalikan" <?= $this->input->get('status')=='dikembalikan'?'selected':'' ?>>Dikembalikan</option>
                            <option value="telat" <?= $this->input->get('status')=='telat'?'selected':'' ?>>Terlambat</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex">
                        <button type="submit" class="btn btn-success rounded-pill px-4 mr-2 flex-grow-1 font-weight-bold shadow-sm">
                            Terapkan
                        </button>
                        <a href="<?= site_url('transaksi') ?>" class="btn btn-light border rounded-pill px-4 flex-grow-1 font-weight-bold shadow-sm" style="border-color: #ced4da !important;">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
        <div class="card-body p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light text-dark shadow-none">
                        <tr>
                            <th class="border-0 px-4 py-3 text-center" width="5%">No</th>
                            <th class="border-0 py-3">Nama Anggota</th>
                            <th class="border-0 py-3">Judul Buku</th>
                            <th class="border-0 py-3 text-center">Status</th>
                            <th class="border-0 py-3 text-center" width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-dark">
                        <?php $no=1; foreach($transaksi as $t): ?>
                        <tr>
                            <td class="px-4 text-center align-middle font-weight-bold text-muted"><?= $no++ ?></td>
                            <td class="align-middle font-weight-bold"><?= $t->nama_anggota ?></td>
                            <td class="align-middle"><?= $t->nama_buku ?></td>
                            <td class="align-middle text-center">
                                <?php if($t->status_label == 'telat'): ?>
                                    <span class="badge badge-danger rounded-pill px-3 py-2">Terlambat</span>
                                <?php elseif($t->status == 'dipinjam'): ?>
                                    <span class="badge badge-warning rounded-pill px-3 py-2 text-dark">Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge badge-success rounded-pill px-3 py-2">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center px-4">
                                <div class="d-flex justify-content-center">
                                    
                                    <a href="<?= site_url('transaksi/detail/'.$t->id_transaksi) ?>"
                                       class="btn btn-outline-info btn-sm rounded-pill px-3 mx-1 font-weight-bold border-2">
                                        Detail
                                    </a>

                                    <?php if($t->status == 'dipinjam'): ?>
                                        <a href="<?= site_url('transaksi/kembali/'.$t->id_transaksi) ?>"
                                           class="btn btn-outline-success btn-sm rounded-pill px-3 mx-1 font-weight-bold border-2"
                                           onclick="return confirm('Yakin buku dikembalikan?')">
                                            Kembalikan
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= site_url('transaksi/hapus/'.$t->id_transaksi) ?>"
                                       class="btn btn-outline-danger btn-sm rounded-pill px-3 mx-1 font-weight-bold border-2"
                                       onclick="return confirm('Hapus transaksi ini?')">
                                        Hapus
                                    </a>

                                </div>
                            </td>
                        </tr>
                        <?php endforeach ?>
                        <?php if(empty($transaksi)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted font-italic">Tidak ada data transaksi ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-lg { border-radius: 15px !important; }
    .table thead th { 
        text-transform: uppercase; 
        font-size: 0.75rem; 
        letter-spacing: 0.5px;
        border-bottom: 2px solid #eee !important;
    }
    .table td { border-top: 1px solid #eee !important; vertical-align: middle !important; }
    .btn-sm { font-size: 0.7rem; }
    .border-2 { border-width: 2px !important; }
    .badge { font-size: 0.7rem; letter-spacing: 0.3px; font-weight: 600; }
    .rounded-left-pill { border-top-left-radius: 50px !important; border-bottom-left-radius: 50px !important; }
    .rounded-right-pill { border-top-right-radius: 50px !important; border-bottom-right-radius: 50px !important; }
    /* Memperhalus efek hover tombol outline */
    .btn-outline-success:hover, .btn-outline-info:hover, .btn-outline-danger:hover { color: white !important; }
</style>