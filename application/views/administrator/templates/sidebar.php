<aside class="main-sidebar sidebar-dark-primary">
  <span class="brand-link">Seernaam Admin</span>
  <div class="sidebar"><ul class="nav nav-pills nav-sidebar flex-column">
    <?php foreach (array('administrator'=>'Dashboard', 'administrator/kategori'=>'Kategori',
      'administrator/produk'=>'Produk', 'administrator/pelanggan'=>'Pelanggan',
      'administrator/pesanan'=>'Pesanan', 'administrator/data-kirim'=>'Data Kirim',
      'administrator/ongkir'=>'Ongkir',
      'administrator/laporan'=>'Laporan') as $url => $nama): ?>
      <li class="nav-item"><a class="nav-link" href="<?= site_url($url) ?>"><p><?= $nama ?></p></a></li>
    <?php endforeach; ?>
  </ul></div>
</aside>
<div class="content-wrapper p-3">
<?= $this->session->flashdata('pesan') ?>