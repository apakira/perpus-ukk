<div class="container-fluid py-4 px-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h4 class="font-weight-bold text-dark"><?= $title ?></h4>
            </div>

            <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
                <div class="card-body p-4">
                    <form action="<?= site_url('anggota/simpan') ?>" method="post">
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-dark">NIS</label>
                            <input type="text" name="nis" class="form-control border bg-light rounded-pill px-3" 
                                   style="border-color: #ced4da !important;" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-dark">Nama Lengkap</label>
                            <input type="text" name="nama_anggota" class="form-control border bg-light rounded-pill px-3" 
                                   style="border-color: #ced4da !important;" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Kelas</label>
                                    <input type="text" name="kelas" class="form-control border bg-light rounded-pill px-3"
                                           style="border-color: #ced4da !important;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Jurusan</label>
                                    <input type="text" name="jurusan" class="form-control border bg-light rounded-pill px-3"
                                           style="border-color: #ced4da !important;">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold small text-dark">No. Telepon</label>
                            <input type="text" name="no_telp" class="form-control border bg-light rounded-pill px-3"
                                   style="border-color: #ced4da !important;">
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #dee2e6;">
                        <h6 class="font-weight-bold text-primary mb-3">Akun Login</h6>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Username</label>
                                    <input type="text" name="username" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Password</label>
                                    <input type="password" name="password" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center mt-4">
                            <a href="<?= site_url('anggota') ?>" class="btn btn-light rounded-pill px-4 mr-2 font-weight-bold text-muted border shadow-sm">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow">Simpan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-lg { border-radius: 15px !important; }
    .form-control { height: 45px; font-size: 14px; transition: all 0.3s; }
    
    /* Fokus tetap kontras */
    .form-control:focus { 
        background-color: #fff !important; 
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1) !important; 
        border: 1px solid #4e73df !important; 
    }
    
    label { margin-left: 10px; color: #333 !important; }
</style>