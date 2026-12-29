<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Seernaam</title>
<link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">
<style>@media print { .no-print { display:none !important; } }</style></head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <a class="nav-link" data-widget="pushmenu" href="#">&#9776;</a>
  <a class="nav-link ml-auto" href="<?= site_url('admin/logout') ?>">Logout</a>
</nav>
<aside class="main-sidebar sidebar-dark-primary">
  <span class="brand-link">Seernaam Admin</span>
  <div class="sidebar"><ul class="nav nav-pills nav-sidebar flex-column">
    <?php foreach (array('admin'=>'Dashboard', 'admin/pesanan'=>'Pesanan', 'admin/laporan'=>'Laporan') as $url => $nama): ?>
      <li class="nav-item"><a class="nav-link" href="<?= site_url($url) ?>"><p><?= $nama ?></p></a></li>
    <?php endforeach; ?>
  </ul></div>
</aside>
<div class="content-wrapper p-3">
<?= $this->session->flashdata('pesan') ?>