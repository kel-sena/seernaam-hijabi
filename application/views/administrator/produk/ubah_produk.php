<h3>Ubah Produk</h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
<?= form_open_multipart('administrator/produk/ubah/'.$row['id_produk']) ?>
  <input class="form-control mb-2" name="nama" value="<?= set_value('nama', $row['nama']) ?>">
  <textarea class="form-control mb-2" name="deskripsi"><?= set_value('deskripsi', $row['deskripsi']) ?></textarea>
  <select class="form-control mb-2" name="categori_id">
    <?php foreach ($kategori as $k): ?>
      <option value="<?= $k['id_kategori'] ?>" <?= set_select('categori_id', $k['id_kategori'], $row['categori_id'] == $k['id_kategori']) ?>><?= html_escape($k['nama']) ?></option>
    <?php endforeach; ?>
  </select>
  <input class="form-control mb-2" type="number" name="harga" value="<?= set_value('harga', $row['harga']) ?>">
  <input class="form-control mb-2" type="number" name="stok" value="<?= set_value('stok', $row['stok']) ?>">
  <input class="form-control mb-2" name="warna" placeholder="Warna, pisahkan dengan koma" value="<?= set_value('warna', $row['warna'] ?? '') ?>">
  <label>Ganti gambar (opsional, jpg/png maks. 2 MB)</label>
  <input type="file" name="gambar" class="form-control mb-3">
  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>