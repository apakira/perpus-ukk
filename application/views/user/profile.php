<div class="container-fluid py-4 px-lg-4">
    <div class="row">
        <div class="col-12">
            <div class="mb-4">
                <h4 class="font-weight-bold text-dark mb-1">Profil Saya</h4>
            </div>

            <div class="row">
                <div class="col-12 col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 text-center py-4 rounded-lg">
                        <div class="card-body">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm border border-white" 
                                 style="width: 110px; height: 110px; font-size: 45px; font-weight: bold; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                                <?= strtoupper(substr($user->nama_anggota, 0, 1)) ?>
                            </div>
                            
                            <h5 class="font-weight-bold mb-1 text-capitalize text-dark"><?= $user->nama_anggota ?></h5>
                            <p class="text-muted small mb-0">ID Anggota</p>
                            <span class="badge badge-light border px-3 py-1 mt-1 text-primary" style="border-radius: 50px;">
                                #<?= str_pad($user->id_anggota, 5, '0', STR_PAD_LEFT) ?>
                            </span>
                            
                            <hr class="my-4 mx-4" style="opacity: 0.5;">
                            
                            <div class="px-3">
                                <a href="<?= site_url('user/cetak_kartu') ?>" class="btn btn-dark btn-block btn-sm shadow-sm rounded-pill py-2 font-weight-bold" target="_blank">
                                    <i class="fas fa-id-card mr-2"></i> Kartu Perpus Digital
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                        <div class="card-header bg-white font-weight-bold py-3 border-0">
                            <i class="fas fa-info-circle text-primary mr-2"></i> Informasi Akun
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">Username</span>
                                    <span class="text-dark font-weight-bold"><?= $user->username ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">NIS / NIM</span>
                                    <span class="text-dark font-weight-bold"><?= $user->nis ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">Nama Lengkap</span>
                                    <span class="text-dark font-weight-bold text-capitalize"><?= $user->nama_anggota ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">Kelas / Jurusan</span>
                                    <span class="text-dark font-weight-bold"><?= $user->kelas ?> - <?= strtoupper($user->jurusan) ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">No. Telepon</span>
                                    <span class="text-dark font-weight-bold"><?= $user->no_telp ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light">
                                    <span class="text-muted small text-uppercase font-weight-bold">Status</span>
                                    <span class="badge badge-success-soft rounded-pill px-3 py-2">
                                        <i class="fas fa-check-circle mr-1"></i> Anggota Aktif
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-light border-0 py-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle text-warning mr-3"></i>
                                <small class="text-muted" style="line-height: 1.4;">
                                    Ingin mengubah data profil? Silakan hubungi <b>Petugas Perpustakaan</b> untuk verifikasi data terbaru.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global Styling Matching Previous Pages */
    .rounded-lg { border-radius: 12px !important; }
    
    /* List Group Customization */
    .list-group-item {
        border-left: 0;
        border-right: 0;
        transition: 0.2s;
    }
    .list-group-item:hover {
        background-color: #fcfdfe;
    }

    /* Soft Green Badge for Status */
    .badge-success-soft {
        background: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
        font-size: 11px;
        font-weight: 700;
    }

    /* Button Dark Custom */
    .btn-dark {
        background-color: #2c3e50;
        border: none;
        transition: 0.3s;
    }
    .btn-dark:hover {
        background-color: #1a252f;
        transform: translateY(-1px);
    }

    /* Text Utility */
    .text-uppercase { letter-spacing: 0.5px; }

    @media (max-width: 768px) {
        .card-header { text-align: center; }
        .list-group-item { flex-direction: column; text-align: center; }
        .list-group-item span:first-child { margin-bottom: 4px; }
    }
</style>