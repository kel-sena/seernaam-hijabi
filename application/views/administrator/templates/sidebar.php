<?php
$menu = array(
  'Katalog'             => array('administrator/kategori' => 'Kategori',
                                 'administrator/produk'   => 'Produk'),
  'Penjualan'           => array('administrator/pesanan'    => 'Pesanan',
                                 'administrator/data-kirim' => 'Data Kirim',
                                 'administrator/ongkir'     => 'Ongkir'),
  'Pelanggan & laporan' => array('administrator/pelanggan' => 'Pelanggan',
                                 'administrator/laporan'   => 'Laporan'),
);
$halaman = uri_string();
?>
<aside class="main-sidebar sidebar-dark-primary">
  <span class="brand-link">Seernaam Hijabi</span>
  <div class="sidebar">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" data-accordion="false">
      <li class="nav-item">
        <a class="nav-link <?= $halaman === 'administrator' ? 'active' : '' ?>" href="<?= site_url('administrator') ?>"><p>Dashboard</p></a>
      </li>

      <?php foreach ($menu as $grup => $isi):
        $buka = false;
        foreach ($isi as $url => $nama) {
          if ($halaman === $url || strpos($halaman, $url.'/') === 0) $buka = true;
        } ?>
        <li class="nav-item has-treeview <?= $buka ? 'menu-open' : '' ?>">
          <a class="nav-link induk" href="#"><p><?= html_escape($grup) ?></p></a>
          <ul class="nav nav-treeview">
            <?php foreach ($isi as $url => $nama):
              $aktif = $halaman === $url || strpos($halaman, $url.'/') === 0; ?>
              <li class="nav-item">
                <a class="nav-link <?= $aktif ? 'active' : '' ?>" href="<?= site_url($url) ?>"><p><?= $nama ?></p></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
<div class="content-wrapper p-3">
<?= $this->session->flashdata('pesan') ?>