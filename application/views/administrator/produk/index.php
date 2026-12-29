<h3>Produk</h3>
<a class="btn btn-primary mb-2" href="<?= site_url('administrator/produk/tambah') ?>">Tambah</a>
<table class="table table-bordered bg-white">
  <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
  <?php foreach ($list as $p): ?>
  <tr><td><?= html_escape($p['nama']) ?></td><td><?= html_escape($p['nama_kategori']) ?></td>
    <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td><td><?= (int) $p['stok'] ?></td>
    <td class="d-flex">
      <a class="btn btn-sm btn-warning mr-1" href="<?= site_url('administrator/produk/ubah/'.$p['id_produk']) ?>">Ubah</a>
      <?= form_open('administrator/produk/hapus/'.$p['id_produk'], array('onsubmit' => "return confirm('Hapus?')")) ?>
        <button class="btn btn-sm btn-danger">Hapus</button><?= form_close() ?>
    </td></tr>
  <?php endforeach; ?>
</table>