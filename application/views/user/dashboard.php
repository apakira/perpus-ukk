<div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100 card-custom border-left-primary-thick">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small font-weight-bold text-uppercase mb-2">Total Pinjaman</p>
                            <h2 class="font-weight-bold text-dark mb-0"><?= $total_pinjaman ?></h2>
                            <small class="text-primary font-weight-bold">Semua riwayat buku</small>
                        </div>
                        <div class="stats-icon-box text-primary">
                            <i class="fas fa-book-medical"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100 card-custom border-left-warning-thick">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small font-weight-bold text-uppercase mb-2">Sedang Dipinjam</p>
                            <h2 class="font-weight-bold text-dark mb-0"><?= $dipinjam ?></h2>
                            <small class="text-warning font-weight-bold text-dark">Buku aktif di tangan</small>
                        </div>
                        <div class="stats-icon-box text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100 card-custom border-left-danger-thick">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small font-weight-bold text-uppercase mb-2">Tunggakan Denda</p>
                            <h2 class="font-weight-bold text-danger mb-0">Rp <?= number_format($total_denda, 0, ',', '.') ?></h2>
                            <small class="text-danger font-weight-bold">Segera lunasi</small>
                        </div>
                        <div class="stats-icon-box text-danger">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <h5 class="font-weight-bold text-dark mb-3">Akses Navigasi</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="<?= site_url('user/buku') ?>" class="btn btn-white shadow-sm btn-block py-3 rounded-lg border action-card text-decoration-none">
                        <div class="h4 text-primary mb-2"><i class="fas fa-search"></i></div>
                        <span class="font-weight-bold text-dark small">Katalog Buku</span>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="<?= site_url('user/transaksi') ?>" class="btn btn-white shadow-sm btn-block py-3 rounded-lg border action-card text-decoration-none">
                        <div class="h4 text-success mb-2"><i class="fas fa-history"></i></div>
                        <span class="font-weight-bold text-dark small">Riwayat Pinjam</span>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="<?= site_url('user/profile') ?>" class="btn btn-white shadow-sm btn-block py-3 rounded-lg border action-card text-decoration-none">
                        <div class="h4 text-info mb-2"><i class="fas fa-user-edit"></i></div>
                        <span class="font-weight-bold text-dark small">Edit Profil</span>
                    </a>
                </div>
            </div>
        </div>
    </div>