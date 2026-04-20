<div class="container-fluid py-4 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold text-dark mb-1"><i class="fas fa-history mr-2 text-primary"></i>Riwayat Transaksi</h4>
        </div>
        <nav aria-label="breadcrumb"></nav>
    </div>

    <div class="card border-0 shadow-sm mb-4 rounded-lg">
        <div class="card-body p-3">
            <form method="get" class="row no-gutters">
                <div class="col-md-6 px-1">
                    <input type="text" name="search" class="form-control form-control-sm border-0 bg-light rounded-pill px-3" 
                           placeholder="Cari judul buku yang dipinjam..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="col-md-3 px-1">
                    <select name="status" class="form-control form-control-sm border-0 bg-light rounded-pill px-3">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" <?= $this->input->get('status')=='dipinjam'?'selected':'' ?>>Dipinjam</option>
                        <option value="dikembalikan" <?= $this->input->get('status')=='dikembalikan'?'selected':'' ?>>Dikembalikan</option>
                        <option value="telat" <?= $this->input->get('status')=='telat'?'selected':'' ?>>Terlambat</option>
                    </select>
                </div>
                <div class="col-md-3 px-1 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill flex-fill mr-1 font-weight-bold shadow-sm">Cari</button>
                    <a href="<?= base_url('index.php/user/transaksi') ?>" class="btn btn-light btn-sm rounded-pill flex-fill border text-muted small shadow-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th class="py-3 border-0" style="width:60px;">No</th>
                        <th class="py-3 border-0 text-left">Judul Buku</th>
                        <th class="py-3 border-0">Tgl Pinjam</th>
                        <th class="py-3 border-0">Tgl Kembali</th>
                        <th class="py-3 border-0" style="width:150px;">Status</th>
                        <th class="py-3 border-0" style="width:150px;">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($transaksi)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3 opacity-5"></i>
                                <p class="text-muted small">Belum ada riwayat transaksi</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $no=1; 
                        $today = date('Y-m-d');
                        foreach($transaksi as $t): 
                            $status = $t->status;
                            if($t->status == 'dipinjam' && $today > $t->tanggal_kembali){
                                $status = 'telat';
                            }
                        ?>
                        <tr>
                            <td class="text-center align-middle font-weight-bold text-muted small"><?= $no++ ?></td>
                            <td class="align-middle py-3">
                                <div class="text-primary font-weight-bold mb-0" style="font-size: 1rem;"><?= $t->nama_buku ?></div>
                                <div class="text-muted small">ID Transaksi: #TRX-<?= str_pad($t->id_pinjam ?? $no, 4, '0', STR_PAD_LEFT) ?></div>
                            </td>
                            <td class="text-center align-middle py-3">
                                <div class="small font-weight-bold text-dark"><?= date('d M Y', strtotime($t->tanggal_pinjam)) ?></div>
                            </td>
                            <td class="text-center align-middle py-3">
                                <div class="small font-weight-bold text-dark"><?= date('d M Y', strtotime($t->tanggal_kembali)) ?></div>
                            </td>
                            <td class="text-center align-middle py-3 px-3">
                                <?php if($status == 'dipinjam'): ?>
                                    <span class="badge badge-warning-soft rounded-pill px-3 py-2 w-100 shadow-sm">
                                        <i class="fas fa-clock mr-1"></i> Dipinjam
                                    </span>
                                <?php elseif($status == 'dikembalikan'): ?>
                                    <span class="badge badge-success-soft rounded-pill px-3 py-2 w-100 shadow-sm">
                                        <i class="fas fa-check-circle mr-1"></i> Kembali
                                    </span>
                                <?php elseif($status == 'telat'): ?>
                                    <span class="badge badge-danger-soft rounded-pill px-3 py-2 w-100 shadow-sm">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Terlambat
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle py-3 font-weight-bold">
                                <?php if($t->denda > 0): ?>
                                    <span class="text-danger">Rp <?= number_format($t->denda, 0, ',', '.') ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">Rp 0</span>
                                <?php endif; ?>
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
    /* Global Style agar serasi dengan Katalog */
    .rounded-lg { border-radius: 12px !important; }
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: 0.2s; }
    .table thead th { font-size: 11px; text-uppercase; letter-spacing: 1px; vertical-align: middle; border: 0; }
    .table tbody td { vertical-align: middle; border-top: 1px solid #f8f9fa; }

    /* Badge Status Soft Style */
    .badge-success-soft { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; font-size: 11px; font-weight: 700; }
    .badge-warning-soft { background: #fff8e1; color: #f57f17; border: 1px solid #ffecb3; font-size: 11px; font-weight: 700; }
    .badge-danger-soft { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; font-size: 11px; font-weight: 700; }

    /* Form & Input Style */
    .form-control-sm { font-size: 13px; }
    .form-control:focus { box-shadow: none !important; background: #fff !important; border: 1px solid #4e73df !important; }

    @media (max-width: 768px) {
        .px-1 { padding-bottom: 8px !important; }
    }
</style>