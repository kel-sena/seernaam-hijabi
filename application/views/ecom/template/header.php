<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($judul) ?> | Seernaam Hijabi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#fdf7f8; }
    .nav-toko { background:#8E4F59; }
    .btn-toko { background:#8E4F59; color:#fff; }
    .btn-toko:hover { background:#733f48; color:#fff; }
    .hero { background:#C98A93; color:#2b1418; }
    .harga { color:#8E4F59; font-weight:700; }
   .foto { width:100%; height:auto; aspect-ratio:1/1; object-fit:contain; background:#f1dde0; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark nav-toko">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= site_url() ?>">Seernaam Hijabi</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
        <?php foreach ($daftar_kategori as $k): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('kategori/'.$k['id_kategori']) ?>"><?= html_escape($k['nama']) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <form class="d-flex me-3" action="<?= site_url() ?>" method="get">
        <input class="form-control me-2" name="q" placeholder="Cari produk">
        <button class="btn btn-light">Cari</button>
      </form>
      <?php if ($this->session->userdata('id_pelanggan')): ?>
        <a class="nav-link text-white me-3" href="<?= site_url('keranjang') ?>">Keranjang</a>
<a class="nav-link text-white me-3" href="<?= site_url('pesanan') ?>">Pesanan</a>
        <span class="navbar-text me-3">Hai, <?= html_escape($this->session->userdata('nama_pelanggan')) ?></span>
        <a class="btn btn-outline-light" href="<?= site_url('logout') ?>">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light me-2" href="<?= site_url('login') ?>">Login</a>
        <a class="btn btn-light" href="<?= site_url('register') ?>">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container py-4">
<?= $this->session->flashdata('pesan') ?>