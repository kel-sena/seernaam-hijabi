<div class="col-md-6 mx-auto">
  <h1 class="h3">Daftar Akun</h1>
  <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
  <?= form_open('register') ?>
    <?php foreach (array('nama_pelanggan'=>'Nama lengkap', 'email'=>'Email', 'telp_pelanggan'=>'Telepon', 'alamat'=>'Alamat', 'kota'=>'Kota', 'kode_pos'=>'Kode pos') as $f => $label): ?>
      <input class="form-control mb-2" name="<?= $f ?>" placeholder="<?= $label ?>" value="<?= set_value($f) ?>">
    <?php endforeach; ?>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password (min. 6 karakter)">
    <button class="btn btn-toko w-100">Daftar</button>
  <?= form_close() ?>
</div>