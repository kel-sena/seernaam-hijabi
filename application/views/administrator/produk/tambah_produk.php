<h3>Tambah Produk</h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
<?= form_open_multipart('administrator/produk/tambah') ?>
  <input class="form-control mb-2" name="nama" placeholder="Nama" value="<?= set_value('nama') ?>">
  <textarea class="form-control mb-2" name="deskripsi" placeholder="Deskripsi"><?= set_value('deskripsi') ?></textarea>
  <select class="form-control mb-2" name="categori_id">
    <?php foreach ($kategori as $k): ?>
      <option value="<?= $k['id_kategori'] ?>" <?= set_select('categori_id', $k['id_kategori']) ?>><?= html_escape($k['nama']) ?></option>
    <?php endforeach; ?>
  </select>
  <input class="form-control mb-2" type="number" name="harga" placeholder="Harga" value="<?= set_value('harga') ?>">
  <input class="form-control mb-2" type="number" name="stok" placeholder="Stok" value="<?= set_value('stok') ?>">
  <input class="form-control mb-2" name="warna" placeholder="Warna, pisahkan dengan koma" value="<?= set_value('warna') ?>">
  <input type="file" name="gambar" class="form-control mb-3">
  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>