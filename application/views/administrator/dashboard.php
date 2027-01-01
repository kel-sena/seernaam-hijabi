<div class="sambutan">
  <h2>Halo, Admin Seernaam</h2>
  <p class="mb-0">Kelola jilbab dan aksesori untuk pelanggan di Pangkalpinang.</p>
</div>
<div class="row">
  <?php foreach (array('produk'=>array('Produk', $produk), 'pelanggan'=>array('Pelanggan', $pelanggan),
    'pesanan'=>array('Pesanan', $pesanan)) as $url => $k): ?>
    <div class="col-md-4"><a class="angka" href="<?= site_url('administrator/'.$url) ?>">
      <b><?= (int) $k[1] ?></b><?= $k[0] ?>
    </a></div>
  <?php endforeach; ?>
</div>
<a class="btn btn-primary mr-2 mb-2" href="<?= site_url('administrator/produk/tambah') ?>">Tambah produk</a>
<a class="btn btn-outline-secondary mb-2" href="<?= site_url('administrator/laporan') ?>">Lihat laporan</a>