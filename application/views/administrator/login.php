<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Nunito+Sans:wght@400;700&display=swap">
<link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>"></head>
<body class="hold-transition login-page">
<div class="login-box"><div class="card"><div class="card-body">
  <h4>Admin Seernaam</h4>
  <?= $this->session->flashdata('pesan') ?><?= validation_errors() ?>
  <?= form_open('administrator/login') ?>
    <input class="form-control mb-2" name="username" placeholder="Username">
    <input class="form-control mb-3" type="password" name="password" placeholder="Password">
    <button class="btn btn-primary btn-block">Masuk</button>
  <?= form_close() ?>
</div></div></div>
</body></html>