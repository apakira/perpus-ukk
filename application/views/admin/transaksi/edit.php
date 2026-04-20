<div class="container-fluid py-4 px-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h4 class="font-weight-bold text-dark">
                    <i class="fas fa-exchange-alt mr-2 text-primary"></i><?= $title ?>
                </h4>
            </div>

            <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
                <div class="card-body p-4">
                    <form action="<?= site_url('transaksi/update/'.$transaksi->id_transaksi) ?>" method="post">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" 
                                           class="form-control border bg-light rounded-pill px-3"
                                           style="border-color: #ced4da !important;"
                                           value="<?= $transaksi->tanggal_pinjam ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Tanggal Kembali</label>
                                    <input type="date" name="tanggal_kembali" 
                                           class="form-control border bg-light rounded-pill px-3"
                                           style="border-color: #ced4da !important;"
                                           value="<?= $transaksi->tanggal_kembali ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold small text-dark">Status Transaksi</label>
                            <select name="status" class="form-control border bg-light rounded-pill px-3" 
                                    style="border-color: #ced4da !important; height: 45px;">
                                <option value="dipinjam" <?= $transaksi->status=='dipinjam'?'selected':'' ?>>
                                    🔴 Dipinjam
                                </option>
                                <option value="dikembalikan" <?= $transaksi->status=='dikembalikan'?'selected':'' ?>>
                                    🟢 Dikembalikan
                                </option>
                            </select>
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #eee;">

                        <div class="d-flex justify-content-end align-items-center">
                            <a href="<?= site_url('transaksi') ?>" class="btn btn-light rounded-pill px-4 mr-2 font-weight-bold text-muted border shadow-sm">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow">Simpan Perubahan</button>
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
    
    /* Pertegas fokus saat diklik */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1) !important;
        border: 1px solid #4e73df !important;
    }
    
    label { margin-left: 10px; color: #333 !important; }
    
    /* Agar tampilan select rounded-pill rapi di beberapa browser */
    select.form-control {
        appearance: none;
        -webkit-appearance: none;
    }
</style>