<div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
    <h3 class="font-weight-bold text-dark"><i class="fas fa-book mr-2 text-primary"></i>Katalog Buku</h3>
    <nav aria-label="breadcrumb">
    </nav>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white font-weight-bold py-3">
        <i class="fas fa-search mr-1 text-primary"></i> Filter Pencarian
    </div>
    <div class="card-body bg-light" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
        <form method="get" action="<?= site_url('katalog') ?>">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted text-uppercase">Cari Buku</label>
                    <input type="text" name="search" class="form-control border-0 shadow-sm" 
                           placeholder="Judul atau penulis..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <label class="small font-weight-bold text-muted text-uppercase">Status Stok</label>
                    <select name="stok" class="form-control border-0 shadow-sm">
                        <option value="">Semua Stok</option>
                        <option value="ada" <?= $this->input->get('stok')=='ada'?'selected':'' ?>>Tersedia</option>
                        <option value="habis" <?= $this->input->get('stok')=='habis'?'selected':'' ?>>Habis</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mb-3">
                    <label class="small font-weight-bold text-muted text-uppercase">Tahun</label>
                    <input type="number" name="tahun" class="form-control border-0 shadow-sm" 
                           placeholder="YYYY" value="<?= $this->input->get('tahun') ?>">
                </div>
                <div class="col-lg-3 col-md-12 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm mr-2 py-2">
                        <i class="fas fa-search mr-1"></i> CARI
                    </button>
                    <a href="<?= site_url('katalog') ?>" class="btn btn-white btn-block shadow-sm mt-0 py-2 border">
                        RESET
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-dark"> 
                    <tr class="text-center">
                        <th class="py-3" style="width:50px; border-top-left-radius: 12px;">No</th>
                        <th class="py-3" style="width:120px;">Sampul</th>
                        <th class="py-3 text-left">Informasi Buku</th>
                        <th class="py-3" style="width:100px;">Tahun</th>
                        <th class="py-3" style="width:150px;">Stok</th>
                        <th class="py-3" style="width:160px; border-top-right-radius: 12px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($buku)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Data buku tidak ditemukan</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($buku as $b): ?>
                        <tr>
                            <td class="text-center align-middle font-weight-bold text-muted"><?= $no++ ?></td>
                            <td class="text-center align-middle">
                                <?php 
                                $file_gambar = 'assets/uploads/bukubuku/' . $b->gambar;
                                $src = (!empty($b->gambar) && file_exists(FCPATH . $file_gambar)) ? base_url($file_gambar) : base_url('assets/uploads/bukubuku/default.jpg');
                                ?>
                                <img src="<?= $src ?>" width="80" height="110" class="rounded shadow-sm" style="object-fit: cover;">
                            </td>
                            <td class="align-middle">
                                <h6 class="text-primary font-weight-bold mb-1"><?= $b->nama_buku ?></h6>
                                <div class="small text-dark mb-1">
                                    <i class="fas fa-user-edit mr-1 text-muted"></i> <strong>Penulis:</strong> <?= $b->penulis ?: '-' ?>
                                </div>
                                <div class="small text-dark">
                                    <i class="fas fa-building mr-1 text-muted"></i> <strong>Penerbit:</strong> <?= $b->penerbit ?>
                                </div>
                            </td>
                            <td class="text-center align-middle font-weight-bold"><?= $b->tahun ?></td>
                            <td class="text-center align-middle">
                                <?php if($b->stok > 0): ?>
                                    <span class="badge badge-pill badge-success px-3 py-2 w-100 shadow-sm">
                                        <i class="fas fa-check-circle mr-1"></i> Tersedia (<?= $b->stok ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-pill badge-danger px-3 py-2 w-100 shadow-sm">
                                        <i class="fas fa-times-circle mr-1"></i> Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle px-3">
                                <?php if($b->stok > 0): ?>
                                    <a href="<?= $this->session->userdata('login') ? site_url('user/pinjam/'.$b->id_buku) : site_url('auth') ?>" 
                                       class="btn btn-primary btn-sm btn-block shadow-sm rounded-pill py-2"
                                       <?= !$this->session->userdata('login') ? 'onclick="alert(\'Silahkan login terlebih dahulu untuk meminjam buku!\')"' : 'onclick="return confirm(\'Pinjam buku ini?\')"' ?>>
                                       <i class="fas fa-book-reader mr-1"></i> Pinjam
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-light btn-sm btn-block disabled rounded-pill py-2 border" disabled>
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
    /* Tambahan agar saat di HP, spasi antar kolom lebih rapi */
    @media (max-width: 768px) {
        .breadcrumb { display: none; }
        .card-body { padding: 1.25rem; }
    }
    .btn-white { background: #fff; color: #333; }
    .btn-white:hover { background: #f8f9fa; }
    .table thead th { border: none; font-size: 13px; text-uppercase; letter-spacing: 1px; }
</style>