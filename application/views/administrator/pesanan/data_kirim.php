<h3>Data Pengiriman</h3>
<table class="table table-bordered bg-white">
  <tr><th>No</th><th>Pelanggan</th><th>Tanggal</th><th>Ekspedisi</th><th>Resi</th><th>Aksi</th></tr>
  <?php foreach ($list as $o): ?>
  <tr><td>#<?= $o['id_pesanan'] ?></td><td><?= html_escape($o['nama_pelanggan']) ?></td>
    <td><?= $o['tanggal_kirim'] ?></td><td><?= html_escape($o['ekspedisi']) ?></td><td><?= html_escape($o['no_resi']) ?></td>
    <td><a class="btn btn-sm btn-default" href="<?= site_url('administrator/surat/'.$o['id_pesanan']) ?>">Surat Jalan</a></td></tr>
  <?php endforeach; ?>
</table>