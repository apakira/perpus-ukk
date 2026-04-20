<div class="container-fluid py-4 px-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h4 class="font-weight-bold text-dark"><?= $title ?></h4>
            </div>

            <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
                <div class="card-body p-4">
                    <form action="<?= base_url('index.php/buku/tambah') ?>" method="post" enctype="multipart/form-data">
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-dark">Judul Buku</label>
                            <input type="text" name="nama_buku" class="form-control border bg-light rounded-pill px-3" 
                                   style="border-color: #ced4da !important;" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Penulis</label>
                                    <input type="text" name="penulis" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Tahun Terbit</label>
                                    <input type="number" name="tahun" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Stok Awal</label>
                                    <input type="number" name="stok" class="form-control border bg-light rounded-pill px-3" 
                                           style="border-color: #ced4da !important;" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold small text-dark">Upload Sampul Buku</label>
                            <div class="p-3 border rounded-lg bg-light" style="border: 2px dashed #adb5bd !important;">
                                <input type="file" name="gambar" class="form-control-file text-secondary small font-weight-bold">
                                <div class="mt-2 text-muted" style="font-size: 11px;">Format: <b>JPG/PNG/JPEG</b>. Maks: <b>2MB</b>.</div>
                            </div>
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #eee;">

                        <div class="d-flex justify-content-end align-items-center">
                            <a href="<?= base_url('index.php/buku') ?>" class="btn btn-light rounded-pill px-4 mr-2 font-weight-bold text-muted border shadow-sm">Batal</a>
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
    .form-control:focus { 
        background-color: #fff !important; 
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1) !important; 
        border: 1px solid #4e73df !important; 
    }
    label { margin-left: 10px; color: #333 !important; }
</style>