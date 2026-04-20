<div class="container-fluid py-4 px-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h4 class="font-weight-bold text-dark">
                    <i class="fas fa-book-reader mr-2 text-primary"></i>Peminjaman Buku Baru
                </h4>
            </div>

            <div class="card border rounded-lg shadow-sm" style="border-color: #dee2e6 !important;">
                <div class="card-body p-4">
                    <form action="<?= base_url('index.php/transaksi/simpan') ?>" method="post">
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-dark">Pilih Anggota</label>
                            <select name="id_anggota" class="form-control border bg-light rounded-pill px-3" 
                                    style="border-color: #ced4da !important;" required>
                                <option value="">-- Cari Nama Anggota --</option>
                                <?php foreach($anggota as $a): ?>
                                    <option value="<?= $a->id_anggota ?>"><?= $a->nama_anggota ?> (<?= $a->nis ?>)</option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-dark">Pilih Buku</label>
                            <select name="id_buku" id="buku" class="form-control border bg-light rounded-pill px-3" 
                                    style="border-color: #ced4da !important;" required>
                                <option value="">-- Cari Judul Buku --</option>
                                <?php foreach($buku as $b): ?>
                                    <option value="<?= $b->id_buku ?>" data-stok="<?= $b->stok ?>">
                                        <?= $b->nama_buku ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <div class="mt-2 ml-2" id="info-stok"></div>
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #eee;">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-dark">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" 
                                           class="form-control border bg-light rounded-pill px-3"
                                           style="border-color: #ced4da !important;"
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-muted">Batas Kembali (7 Hari)</label>
                                    <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                                           class="form-control border bg-white rounded-pill px-3 text-primary font-weight-bold"
                                           style="border-color: #ced4da !important;" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center mt-4">
                            <a href="<?= base_url('index.php/transaksi') ?>" class="btn btn-light rounded-pill px-4 mr-2 font-weight-bold text-muted border shadow-sm">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow">Simpan Transaksi</button>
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
    
    /* Style untuk select biar gak gepeng di pill mode */
    select.form-control { appearance: none; -webkit-appearance: none; }
</style>

<script>
    // Logika Stok
    const bukuSelect = document.getElementById('buku');
    const infoStok   = document.getElementById('info-stok');

    bukuSelect.addEventListener('change', function () {
        const stok = this.options[this.selectedIndex].dataset.stok;
        if (stok) {
            infoStok.innerHTML = `<span class="badge badge-info px-3 py-2 rounded-pill shadow-sm">
                                    <i class="fas fa-layer-group mr-1"></i> Stok tersedia: <strong>${stok}</strong>
                                  </span>`;
        } else {
            infoStok.innerHTML = '';
        }
    });

    // Logika Tanggal Otomatis
    const tglPinjam  = document.getElementById('tanggal_pinjam');
    const tglKembali = document.getElementById('tanggal_kembali');

    function hitungKembali() {
        if (!tglPinjam.value) return;
        const d = new Date(tglPinjam.value);
        d.setDate(d.getDate() + 7);
        const yyyy = d.getFullYear();
        const mm   = String(d.getMonth() + 1).padStart(2, '0');
        const dd   = String(d.getDate()).padStart(2, '0');
        tglKembali.value = `${yyyy}-${mm}-${dd}`;
    }

    tglPinjam.addEventListener('change', hitungKembali);
    hitungKembali();
</script>