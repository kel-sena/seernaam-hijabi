<h3>Data Pelanggan</h3>
<table class="table table-bordered bg-white">
  <tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th></tr>
  <?php foreach ($list as $p): ?>
  <tr><td><?= html_escape($p['nama_pelanggan']) ?></td><td><?= html_escape($p['email']) ?></td>
    <td><?= html_escape($p['telp_pelanggan']) ?></td><td><?= html_escape($p['alamat'].', '.$p['kota']) ?></td></tr>
  <?php endforeach; ?>
</table>