<div class="col-md-5 mx-auto">
  <h1 class="h3">Login</h1>
  <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
  <?= form_open('login') ?>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?= set_value('email') ?>">
    <input class="form-control mb-3" type="password" name="password" placeholder="Password">
    <button class="btn btn-toko w-100">Masuk</button>
  <?= form_close() ?>
</div>