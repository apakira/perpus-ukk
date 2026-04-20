<h3 style="text-align:center;">LAPORAN TRANSAKSI PERPUSTAKAAN</h3>
<hr>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
  <thead>
    <tr>
      <th>No</th>
      <th>Anggota</th>
      <th>Buku</th>
      <th>Tanggal Pinjam</th>
      <th>Status</th>
      <th>Denda</th>
    </tr>
  </thead>

  <tbody>
    <?php $no=1; foreach($laporan as $l): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $l->nama_anggota ?></td>
      <td><?= $l->nama_buku ?></td>
      <td><?= date('d-m-Y', strtotime($l->tanggal_pinjam)) ?></td>
      <td><?= strtoupper($l->status_label) ?></td>
      <td>Rp <?= number_format($l->denda) ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>