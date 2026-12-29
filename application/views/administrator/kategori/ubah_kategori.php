<h3>Ubah Kategori</h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?= form_open('administrator/kategori/ubah/'.$row['id_kategori']) ?>
  <input class="form-control mb-2" name="nama" value="<?= set_value('nama', $row['nama']) ?>">
  <input class="form-control mb-3" name="deskripsi" value="<?= set_value('deskripsi', $row['deskripsi']) ?>">
  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>