<div class="container-fluid py-4 px-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold text-dark mb-1">
                <i class="fas fa-users mr-2 text-primary"></i>Data Anggota
            </h4>
        </div>
        <a href="<?= site_url('anggota/tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm font-weight-bold">
            <i class="fas fa-plus mr-2"></i> Tambah Anggota
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4 rounded-lg">
        <div class="card-body p-3">
            <form method="get" class="row no-gutters align-items-center">
                <div class="col-md-9 px-1">
                    <input type="text" name="search" class="form-control form-control-sm border-0 bg-light rounded-pill px-4" 
                           placeholder="Cari nama, NIS, atau kelas..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="col-md-3 px-1 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill flex-fill mr-1 font-weight-bold shadow-sm">Cari</button>
                    <a href="<?= site_url('anggota') ?>" class="btn btn-light btn-sm rounded-pill flex-fill border text-muted small shadow-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-dark text-white">
                    <tr class="text-center text-uppercase" style="font-size: 11px; letter-spacing: 1px;">
                        <th class="py-3 border-0">No</th>
                        <th class="py-3 border-0">NIS</th>
                        <th class="py-3 border-0 text-left">Nama Anggota</th>
                        <th class="py-3 border-0">Kelas / Jurusan</th>
                        <th class="py-3 border-0">No Telp</th>
                        <th class="py-3 border-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($anggota)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-user-slash fa-3x text-muted mb-3 opacity-25"></i>
                                <p class="text-muted small">Data anggota tidak ditemukan</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($anggota as $a): ?>
                        <tr>
                            <td class="text-center align-middle font-weight-bold text-muted small"><?= $no++ ?></td>
                            <td class="text-center align-middle py-3 small font-weight-bold text-primary"><?= $a->nis ?></td>
                            <td class="align-middle py-3">
                                <div class="text-dark font-weight-bold mb-0"><?= $a->nama_anggota ?></div>
                            </td>
                            <td class="text-center align-middle py-3 small">
                                <span class="badge badge-light border rounded-pill px-3 py-2 text-primary">
                                    <?= $a->kelas ?> / <?= $a->jurusan ?>
                                </span>
                            </td>
                            <td class="text-center align-middle py-3 small text-muted font-weight-bold"><?= $a->no_telp ?></td>
                            <td class="text-center align-middle px-3">
                                <div class="d-flex justify-content-center" style="gap: 6px;">
                                    <a href="<?= site_url('anggota/edit/'.$a->id_anggota) ?>" class="btn-modern btn-modern-edit">
                                        <i class="fas fa-edit"></i> <span>Edit</span>
                                    </a>
                                    <a href="<?= site_url('anggota/hapus/'.$a->id_anggota) ?>" class="btn-modern btn-modern-delete" 
                                       onclick="return confirm('Hapus anggota ini?')">
                                        <i class="fas fa-trash"></i> <span>Hapus</span>
                                    </a>
                                    <a href="<?= site_url('anggota/kartu/'.$a->id_anggota) ?>" class="btn-modern btn-modern-card" target="_blank">
                                        <i class="fas fa-id-card"></i> <span>Kartu</span>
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
    /* Global Styles */
    .rounded-lg { border-radius: 12px !important; }
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: 0.2s; }
    .table tbody td { vertical-align: middle; border-top: 1px solid #f8f9fa; }
    
    /* Modern Action Buttons with Text */
    .btn-modern {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 8px;
        color: white !important;
        text-decoration: none !important;
        font-size: 11px;
        font-weight: 700;
        transition: all 0.2s;
        border: none;
        min-width: 70px;
        justify-content: center;
    }
    .btn-modern i { margin-right: 5px; font-size: 12px; }
    .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.15); }

    .btn-modern-edit { background-color: #4e73df; }
    .btn-modern-delete { background-color: #e74a3b; }
    .btn-modern-card { background-color: #36b9cc; }

    /* UI Elements */
    .form-control-sm { height: 40px; font-size: 13px; }
    .badge-light { background: #f8f9fc; border: 1px solid #e3e6f0 !important; font-weight: 600; }

    /* Responsif untuk HP */
    @media (max-width: 768px) {
        .btn-modern span { display: none; } /* Sembunyikan teks di layar kecil */
        .btn-modern { min-width: 35px; padding: 8px; }
        .btn-modern i { margin-right: 0; }
    }
</style>