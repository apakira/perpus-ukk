<div class="container-fluid py-4 px-lg-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark">
            <i class="fas fa-chart-line mr-2 text-primary"></i>Laporan Transaksi
        </h4>
    </div>

    <div class="card border rounded-lg shadow-sm mb-4" style="border-color: #dee2e6 !important;">
        <div class="card-body p-4">
            <form method="get" action="<?= site_url('laporan') ?>">
                <div class="row align-items-end">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted uppercase ml-2">Dari Tanggal</label>
                        <input type="date" name="tanggal_awal" class="form-control rounded-pill bg-light border-0 px-3 shadow-none"
                               value="<?= $this->input->get('tanggal_awal') ?>">
                    </div>

                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted uppercase ml-2">Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" class="form-control rounded-pill bg-light border-0 px-3 shadow-none"
                               value="<?= $this->input->get('tanggal_akhir') ?>">
                    </div>

                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted uppercase ml-2">Status</label>
                        <select name="status" class="form-control rounded-pill bg-light border-0 px-3 shadow-none">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" <?= $this->input->get('status')=='dipinjam'?'selected':'' ?>>Dipinjam</option>
                            <option value="dikembalikan" <?= $this->input->get('status')=='dikembalikan'?'selected':'' ?>>Dikembalikan</option>
                            <option value="telat" <?= $this->input->get('status')=='telat'?'selected':'' ?>>Terlambat</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex">
                        <button type="submit" class="btn btn-success rounded-pill flex-grow-1 font-weight-bold shadow-sm mr-2">
                            <i class="fas fa-search mr-1"></i> Cari
                        </button>
                        <a href="<?= site_url('laporan') ?>" class="btn btn-light border rounded-pill flex-grow-1 font-weight-bold shadow-sm">
                            Reset
                        </a>
                    </div>
                </div>

                <hr class="my-4" style="border-top: 1px dashed #ced4da;">

                <div class="d-flex justify-content-start align-items-center">
                    <span class="small text-muted mr-3 font-weight-bold uppercase">Opsi Cetak:</span>
                    <button type="submit" formaction="<?= site_url('laporan/pdf') ?>" class="btn btn-danger rounded-pill px-4 shadow-sm font-weight-bold">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
        <div class="card-body p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th class="border-0 px-4 py-3 text-center" width="50">No</th>
                            <th class="border-0 py-3">Nama Anggota</th>
                            <th class="border-0 py-3">Judul Buku</th>
                            <th class="border-0 py-3">Tgl Pinjam</th>
                            <th class="border-0 py-3 text-center">Status</th>
                            <th class="border-0 px-4 py-3 text-right">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="text-dark">
                        <?php if(empty($laporan)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-0 font-italic">Data tidak ditemukan dalam periode ini.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php $no=1; foreach($laporan as $l): ?>
                        <tr>
                            <td class="px-4 text-center align-middle font-weight-bold text-muted"><?= $no++ ?></td>
                            <td class="align-middle font-weight-bold"><?= $l->nama_anggota ?></td>
                            <td class="align-middle"><?= $l->nama_buku ?></td>
                            <td class="align-middle text-muted small"><?= date('d M Y', strtotime($l->tanggal_pinjam)) ?></td>
                            <td class="align-middle text-center">
                                <?php if($l->status_label == 'telat'): ?>
                                    <span class="badge badge-danger rounded-pill px-3 py-2 shadow-none">Terlambat</span>
                                <?php elseif($l->status == 'dipinjam'): ?>
                                    <span class="badge badge-warning rounded-pill px-3 py-2 shadow-none text-dark">Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge badge-success rounded-pill px-3 py-2 shadow-none">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 align-middle text-right font-weight-bold <?= $l->denda > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= $l->denda > 0 ? 'Rp '.number_format($l->denda, 0, ',', '.') : 'Rp 0' ?>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-lg { border-radius: 15px !important; }
    .uppercase { text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px; }
    .table thead th { 
        font-weight: 800;
        font-size: 0.75rem; 
        border-bottom: 2px solid #eee !important;
    }
    .table td { border-top: 1px solid #eee !important; vertical-align: middle !important; }
    .shadow-none { box-shadow: none !important; }
    .badge { font-size: 0.7rem; font-weight: 600; }
</style>