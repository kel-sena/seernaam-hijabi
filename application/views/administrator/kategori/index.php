<h3>Kategori</h3>
<a class="btn btn-primary mb-2" href="<?= site_url('administrator/kategori/tambah') ?>">Tambah</a>
<table class="table table-bordered bg-white">
  <tr><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
  <?php foreach ($list as $k): ?>
  <tr><td><?= html_escape($k['nama']) ?></td><td><?= html_escape($k['deskripsi']) ?></td>
    <td class="d-flex">
      <a class="btn btn-sm btn-warning mr-1" href="<?= site_url('administrator/kategori/ubah/'.$k['id_kategori']) ?>">Ubah</a>
      <?= form_open('administrator/kategori/hapus/'.$k['id_kategori'], array('onsubmit' => "return confirm('Hapus?')")) ?>
        <button class="btn btn-sm btn-danger">Hapus</button><?= form_close() ?>
    </td></tr>
  <?php endforeach; ?>
</table>