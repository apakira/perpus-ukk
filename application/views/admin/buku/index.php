<div class="container-fluid py-4 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold text-dark mb-1"><i class="fas fa-book-open mr-2 text-primary"></i>Katalog Buku</h4>
        </div>
        <a href="<?= base_url('index.php/buku/tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm font-weight-bold">
            <i class="fas fa-plus mr-2"></i> Tambah Buku
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4 rounded-lg">
        <div class="card-body p-3">
            <form method="get" class="row no-gutters">
                <div class="col-md-3 px-1">
                    <input type="text" name="search" class="form-control form-control-sm border-0 bg-light rounded-pill px-3" 
                           placeholder="Cari judul..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="col-md-2 px-1">
                    <input type="text" name="penulis" class="form-control form-control-sm border-0 bg-light rounded-pill px-3" 
                           placeholder="Penulis" value="<?= $this->input->get('penulis') ?>">
                </div>
                <div class="col-md-2 px-1">
                    <select name="stok" class="form-control form-control-sm border-0 bg-light rounded-pill px-3">
                        <option value="">Semua Stok</option>
                        <option value="ada" <?= $this->input->get('stok')=='ada'?'selected':'' ?>>Tersedia</option>
                        <option value="habis" <?= $this->input->get('stok')=='habis'?'selected':'' ?>>Habis</option>
                    </select>
                </div>
                <div class="col-md-2 px-1">
                    <input type="number" name="tahun" class="form-control form-control-sm border-0 bg-light rounded-pill px-3 text-center" 
                           placeholder="Tahun" value="<?= $this->input->get('tahun') ?>">
                </div>
                <div class="col-md-3 px-1 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill flex-fill mr-1 font-weight-bold shadow-sm">Cari</button>
                    <a href="<?= base_url('index.php/buku') ?>" class="btn btn-light btn-sm rounded-pill flex-fill border text-muted small shadow-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th class="py-3 border-0" style="width:50px;">No</th>
                        <th class="py-3 border-0" style="width:100px;">Sampul</th>
                        <th class="py-3 border-0 text-left">Detail Buku</th>
                        <th class="py-3 border-0">Penerbit</th>
                        <th class="py-3 border-0" style="width:100px;">Tahun</th>
                        <th class="py-3 border-0" style="width:120px;">Stok</th>
                        <th class="py-3 border-0" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($buku)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-book fa-3x text-muted mb-3 opacity-25"></i>
                                <p class="text-muted small">Data buku tidak ditemukan</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($buku as $b): ?>
                        <tr>
                            <td class="text-center align-middle font-weight-bold text-muted small"><?= $no++ ?></td>
                            <td class="text-center align-middle py-3">
                                <?php 
                                    $file_path = FCPATH . 'assets/uploads/bukubuku/' . $b->gambar;
                                    $src = (!empty($b->gambar) && file_exists($file_path)) ? base_url('assets/uploads/bukubuku/'.$b->gambar) : base_url('assets/uploads/bukubuku/default.jpg');
                                ?>
                                <img src="<?= $src ?>" width="65" height="90" class="rounded shadow-sm" style="object-fit: cover; border: 1px solid #eee;">
                            </td>
                            <td class="align-middle">
                                <div class="text-dark font-weight-bold mb-0" style="font-size: 1rem;"><?= $b->nama_buku ?></div>
                                <div class="text-muted small"><i class="fas fa-user-edit mr-1"></i> <?= $b->penulis ?></div>
                            </td>
                            <td class="text-center align-middle py-3 small text-dark"><?= $b->penerbit ?></td>
                            <td class="text-center align-middle py-3 font-weight-bold small"><?= $b->tahun ?></td>
                            <td class="text-center align-middle py-3 px-3">
                                <?php if($b->stok > 0): ?>
                                    <span class="badge badge-success-soft rounded-pill px-3 py-2 w-100">
                                        <?= $b->stok ?> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger-soft rounded-pill px-3 py-2 w-100">
                                        Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle px-3">
                                <div class="btn-group">
                                    <a href="<?= base_url('index.php/buku/edit/'.$b->id_buku) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 mr-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('index.php/buku/hapus/'.$b->id_buku) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus buku ini?')">
                                        <i class="fas fa-trash"></i>Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Sinkronisasi Style dengan Halaman User */
    .rounded-lg { border-radius: 12px !important; }
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: 0.2s; }
    .table thead th { font-size: 11px; text-uppercase; letter-spacing: 1px; border: 0; vertical-align: middle; }
    .table tbody td { border-top: 1px solid #f8f9fa; vertical-align: middle; }

    /* Soft Badge Style */
    .badge-success-soft { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; font-size: 11px; font-weight: 700; }
    .badge-danger-soft { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; font-size: 11px; font-weight: 700; }

    /* Form Styling */
    .form-control-sm { font-size: 13px; }
    .form-control:focus { box-shadow: none !important; background: #fff !important; border: 1px solid #4e73df !important; }

    /* Button Action Styling */
    .btn-group .btn { font-size: 12px; font-weight: bold; }
    
    @media (max-width: 768px) {
        .px-1 { padding-bottom: 8px !important; }
        .btn-group { display: flex; flex-direction: column; }
        .btn-group .btn { margin-bottom: 4px; margin-right: 0 !important; }
    }
</style>