<div class="container-fluid">

  <h3 class="mb-4">Dashboard Admin</h3>

  <div class="alert alert-info py-2 shadow-sm">
    Selamat datang, <strong><?= $this->session->userdata('nama') ?></strong> 👋
  </div>

  <div class="row mb-2">
    <div class="col-md-4 mb-3">
      <div class="card border-primary shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="text-primary mb-1">📚 Data Buku</h5>
              <p class="small text-muted mb-2">Kelola data Buku</p>
              <a href="<?= base_url('index.php/buku') ?>" class="btn btn-primary btn-sm px-3">Lihat</a>
            </div>
            <div class="text-right">
              <span class="small text-muted">Total</span>
              <h2 class="font-weight-bold mb-0"><?= $total_buku ?></h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card border-success shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="text-success mb-1">👥 Data Anggota</h5>
              <p class="small text-muted mb-2">Kelola data siswa</p>
              <a href="<?= base_url('index.php/anggota') ?>" class="btn btn-success btn-sm px-3">Lihat</a>
            </div>
            <div class="text-right">
              <span class="small text-muted">Total</span>
              <h2 class="font-weight-bold mb-0"><?= $total_anggota ?></h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card border-warning shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="text-warning mb-1">🔄 Transaksi</h5>
              <p class="small text-muted mb-2">Peminjaman buku</p>
              <a href="<?= base_url('index.php/transaksi') ?>" class="btn btn-warning btn-sm px-3 text-white">Lihat</a>
            </div>
            <div class="text-right">
              <span class="small text-muted">Total</span>
              <h2 class="font-weight-bold mb-0"><?= $total_transaksi ?></h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white font-weight-bold">Data Perpustakaan</div>
        <div class="card-body">
          <div style="position: relative; height: 250px;">
            <canvas id="chartDashboard"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white font-weight-bold">Transaksi Bulanan</div>
        <div class="card-body">
          <div style="position: relative; height: 250px;">
            <canvas id="chartGelombang"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// SCRIPT GRAFIK BATANG (Milik lo)
const ctx = document.getElementById('chartDashboard');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Buku', 'Anggota', 'Transaksi'],
    datasets: [{
      label: 'Jumlah',
      data: [<?= $total_buku ?>, <?= $total_anggota ?>, <?= $total_transaksi ?>],
      backgroundColor: ['#007bff', '#28a745', '#ffc107'],
      borderRadius: 5
    }]
  },
  options: {
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});

// SCRIPT GRAFIK GELOMBANG (Baru)
const ctxWave = document.getElementById('chartGelombang').getContext('2d');
const gradient = ctxWave.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(104, 3, 89, 0.4)');
gradient.addColorStop(1, 'rgba(104, 3, 89, 0)');

new Chart(ctxWave, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Transaksi',
            data: <?= $grafik_bulanan ?>,
            borderColor: '#680359',
            backgroundColor: gradient,
            fill: true,
            tension: 0.4,
            borderWidth: 3
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>