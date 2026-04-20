<div class="container-fluid py-4 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold text-dark mb-1"><i class="fas fa-book mr-2 text-primary"></i>Katalog Buku</h4>
        </div>
        <nav aria-label="breadcrumb"></nav>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm small py-2 rounded-pill px-3 mb-4">
            <i class="fas fa-check-circle mr-1"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4 rounded-lg">
        <div class="card-body p-3">
            <form method="get" class="row no-gutters">
                <div class="col-md-5 px-1">
                    <input type="text" name="search" class="form-control form-control-sm border-0 bg-light rounded-pill px-3" 
                           placeholder="Cari judul atau penulis..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="col-md-3 px-1">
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
                <div class="col-md-2 px-1 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill flex-fill mr-1 font-weight-bold shadow-sm">Cari</button>
                    <a href="<?= site_url('user/buku') ?>" class="btn btn-light btn-sm rounded-pill flex-fill border text-muted small shadow-sm">Reset</a>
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
                        <th class="py-3 border-0" style="width:120px;">Sampul</th>
                        <th class="py-3 border-0 text-left">Informasi Buku</th>
                        <th class="py-3 border-0" style="width:100px;">Tahun</th>
                        <th class="py-3 border-0" style="width:150px;">Status</th>
                        <th class="py-3 border-0" style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($buku)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-5"></i>
                                <p class="text-muted small">Data buku tidak ditemukan</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($buku as $b): ?>
                        <tr>
                            <td class="text-center align-middle font-weight-bold text-muted small"><?= $no++ ?></td>
                            <td class="text-center align-middle py-3">
                                <?php 
                                    $file_gambar = 'assets/uploads/bukubuku/' . $b->gambar;
                                    $src = (!empty($b->gambar) && file_exists(FCPATH . $file_gambar)) ? base_url($file_gambar) : base_url('assets/uploads/bukubuku/default.jpg');
                                ?>
                                <img src="<?= $src ?>" width="80" height="110" class="rounded shadow-sm" style="object-fit: cover; border: 1px solid #eee;">
                            </td>
                            <td class="align-middle">
                                <h6 class="text-primary font-weight-bold mb-1"><?= $b->nama_buku ?></h6>
                                <div class="small text-dark mb-1">
                                    <i class="fas fa-user-edit mr-1 text-muted small"></i> <strong>Penulis:</strong> <?= $b->penulis ?: '-' ?>
                                </div>
                                <div class="small text-dark">
                                    <i class="fas fa-building mr-1 text-muted small"></i> <strong>Penerbit:</strong> <?= $b->penerbit ?>
                                </div>
                            </td>
                            <td class="text-center align-middle font-weight-bold small py-3"><?= $b->tahun ?></td>
                            <td class="text-center align-middle py-3 px-3">
                                <?php if($b->stok > 0): ?>
                                    <span class="badge badge-success-soft rounded-pill px-3 py-2 w-100">
                                        <i class="fas fa-check-circle mr-1"></i> Tersedia (<?= $b->stok ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger-soft rounded-pill px-3 py-2 w-100">
                                        <i class="fas fa-times-circle mr-1"></i> Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle px-4">
                                <?php if($b->stok > 0): ?>
                                    <a href="<?= $this->session->userdata('login') ? site_url('user/pinjam/'.$b->id_buku) : site_url('auth') ?>" 
                                       class="btn btn-primary btn-sm btn-block shadow-sm rounded-pill py-2 font-weight-bold"
                                       <?= !$this->session->userdata('login') ? 'onclick="alert(\'Silahkan login terlebih dahulu untuk meminjam buku!\')"' : 'onclick="return confirm(\'Pinjam buku ini?\')"' ?>>
                                       <i class="fas fa-book-reader mr-1"></i> Pinjam
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-light btn-sm btn-block disabled rounded-pill py-2 border text-muted small" disabled>
                                        <i class="fas fa-ban mr-1"></i> Kosong
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Utility & General Style */
    .rounded-lg { border-radius: 12px !important; }
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: 0.2s; }
    .table thead th { font-size: 11px; text-uppercase; letter-spacing: 1px; vertical-align: middle; }
    .table tbody td { vertical-align: middle; border-top: 1px solid #f8f9fa; }

    /* Soft Badges */
    .badge-success-soft { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; font-size: 11px; }
    .badge-danger-soft { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; font-size: 11px; }

    /* Input & Form */
    .form-control-sm { font-size: 13px; }
    .form-control:focus { box-shadow: none; background: #fff !important; border: 1px solid #4e73df !important; }

    @media (max-width: 768px) {
        .col-md-2, .col-md-3, .col-md-5 { margin-bottom: 8px; }
        .px-1 { padding-left: 5px !important; padding-right: 5px !important; }
    }
</style>