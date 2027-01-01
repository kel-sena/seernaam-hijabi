<h3>Tambah Kategori</h3>
<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?= form_open('administrator/kategori/tambah') ?>
  <input class="form-control mb-2" name="nama" placeholder="Nama" value="<?= set_value('nama') ?>">
  <input class="form-control mb-3" name="deskripsi" placeholder="Deskripsi" value="<?= set_value('deskripsi') ?>">
  <button class="btn btn-primary">Simpan</button>
<?= form_close() ?>